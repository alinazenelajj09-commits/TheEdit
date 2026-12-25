<?php

declare(strict_types=1);

namespace theedit\tests\Integration;

use theedit\personalization\domain\Reader;
use theedit\shared\business\NotFoundException;
use theedit\shared\domain\BudgetRange;
use theedit\shared\domain\SkinType;
use theedit\tests\Support\DatabaseTestCase;
use theedit\tests\Support\Make;

/** Both modules together, connected only through IPublishedContent. */
final class PublishingToReadingJourneyTest extends DatabaseTestCase
{
    public function testAnArticleTravelsFromTheEditorToTheReaderAndBack(): void
    {
        // An editor publishes an article, and it becomes discoverable.
        $editor = $this->createEditor();
        $articleId = $this->publish($editor, Make::article(
            title: 'Winter Skin, Kindly',
            category: Make::SKINCARE,
            skinType: SkinType::Dry,
            budget: BudgetRange::Mid,
        ));
        $public = $this->visitor()->contentDiscoveryService();
        self::assertSame($articleId, $public->searchArticles('winter')[0]->getArticleId());

        // A matching reader receives it as a recommendation.
        $reader = $this->visitor()->authenticationService()
            ->register('Mira', 'Reader', 'Mira', 'mira@example.test', self::PASSWORD, self::PASSWORD);
        $readerId = (int) $reader->getUserId();
        $visit = $this->visitor();
        $visit->authenticationService()->login('mira@example.test', self::PASSWORD);
        $visit->preferenceManagementService()->updatePreferences(
            $readerId,
            Make::preferences($readerId, [Make::SKINCARE], SkinType::Dry, BudgetRange::Mid),
        );
        $recommendation = $visit->recommendationEngine()->getCurrentRecommendations($readerId)[0];
        self::assertSame($articleId, $recommendation->getArticle()->getArticleId());
        self::assertSame(100.0, $recommendation->getRelevanceScore());

        // The reader saves it, signs out, and finds everything again after the next sign-in (NFR06).
        $collections = $visit->collectionManagementService();
        $collectionId = (int) $collections->createCollection($readerId, 'Winter')->getCollectionId();
        $collections->saveArticle($readerId, $collectionId, $articleId);
        $visit->authenticationService()->logout();

        $nextVisit = $this->visitor();
        self::assertInstanceOf(Reader::class, $nextVisit->authenticationService()->login('mira@example.test', self::PASSWORD));
        self::assertTrue($nextVisit->collectionManagementService()->getCollection($readerId, $collectionId)->contains($articleId));
        self::assertSame(
            SkinType::Dry,
            $nextVisit->preferenceManagementService()->getPreferences($readerId)[0]->getSkinType(),
        );

        // The editor unpublishes it: no public page and no recommendation is left.
        $this->visitor($editor)->contentManagementFacade()->unpublishArticle($articleId);
        self::assertSame([], $public->searchArticles('winter'));
        self::assertSame([], $nextVisit->recommendationEngine()->getCurrentRecommendations($readerId));
        $this->expectException(NotFoundException::class);
        $public->getArticleDetails($articleId);
    }
}
