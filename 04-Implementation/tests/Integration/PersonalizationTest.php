<?php

declare(strict_types=1);

namespace theedit\tests\Integration;

use theedit\personalization\business\InterestBasedStrategy;
use theedit\personalization\business\PreferencesRequiredException;
use theedit\personalization\domain\Preference;
use theedit\personalization\domain\Recommendation;
use theedit\personalization\domain\SavedArticle;
use theedit\shared\business\AccessDeniedException;
use theedit\shared\business\NotFoundException;
use theedit\shared\business\OperationRejectedException;
use theedit\shared\business\ValidationException;
use theedit\shared\domain\BudgetRange;
use theedit\shared\domain\SkinType;
use theedit\tests\Support\DatabaseTestCase;
use theedit\tests\Support\Make;

/** Module 2 (Meneta): preferences, recommendations and collections on a real database. */
final class PersonalizationTest extends DatabaseTestCase
{
    /**
     * @param list<Recommendation> $recommendations
     * @return array<int, float>
     */
    private static function scores(array $recommendations): array
    {
        $scores = [];
        foreach ($recommendations as $recommendation) {
            $scores[(int) $recommendation->getArticle()->getArticleId()] = $recommendation->getRelevanceScore();
        }

        return $scores;
    }

    public function testPreferencesAreStoredAndReplacedAsOneSet(): void
    {
        $reader = $this->createReader();
        $readerId = (int) $reader->getUserId();
        $service = $this->visitor($reader)->preferenceManagementService();

        $service->updatePreferences($readerId, Make::preferences($readerId, [Make::BEAUTY, Make::FASHION], SkinType::Dry));
        $service->updatePreferences(
            $readerId,
            Make::preferences($readerId, [Make::SKINCARE], SkinType::Oily, BudgetRange::Premium),
        );

        $stored = $this->visitor($reader)->preferenceManagementService()->getPreferences($readerId);
        self::assertCount(1, $stored);
        self::assertSame(Make::SKINCARE, $stored[0]->getInterest()?->getCategoryId());
        self::assertSame(SkinType::Oily, $stored[0]->getSkinType());
        self::assertSame(BudgetRange::Premium, $stored[0]->getBudgetRange());
    }

    public function testAnEmptyPreferenceSetIsRejected(): void
    {
        $reader = $this->createReader();
        $service = $this->visitor($reader)->preferenceManagementService();

        $this->expectException(ValidationException::class);

        $service->updatePreferences((int) $reader->getUserId(), [new Preference(null, (int) $reader->getUserId(), null)]);
    }

    public function testPreferencesOfAnotherReaderCannotBeReadOrChanged(): void
    {
        $owner = (int) $this->createReader()->getUserId();
        $stranger = $this->visitor($this->createReader())->preferenceManagementService();

        foreach ([
            static fn () => $stranger->getPreferences($owner),
            static fn () => $stranger->updatePreferences($owner, Make::preferences($owner, [Make::BEAUTY])),
        ] as $attempt) {
            try {
                $attempt();
                self::fail('An exception was expected.');
            } catch (AccessDeniedException) {
            }
        }
        self::assertSame([], $this->database()->fetchAll('SELECT * FROM preferences'));
    }

    public function testRecommendationsAreScoredRankedAndStored(): void
    {
        $editor = $this->createEditor();
        $perfect = $this->publish($editor, Make::article(
            category: Make::SKINCARE,
            skinType: SkinType::Dry,
            budget: BudgetRange::Mid,
        ));
        $eighty = $this->publish($editor, Make::article(
            category: Make::SKINCARE,
            skinType: SkinType::Dry,
            budget: BudgetRange::Luxury,
        ));
        $nothing = $this->publish($editor, Make::article(category: Make::FASHION, budget: BudgetRange::Luxury));
        $reader = $this->createReader();
        $readerId = (int) $reader->getUserId();
        $visitor = $this->visitor($reader);
        $visitor->preferenceManagementService()->updatePreferences(
            $readerId,
            Make::preferences($readerId, [Make::SKINCARE], SkinType::Dry, BudgetRange::Mid),
        );

        $result = self::scores($visitor->recommendationEngine()->generateRecommendations($readerId));

        self::assertSame([$perfect => 100.0, $eighty => 80.0, $nothing => 0.0], $result);
        $rows = $this->database()->fetchAll(
            'SELECT article_id, relevance_score FROM recommendations WHERE reader_id = :id ORDER BY relevance_score DESC',
            ['id' => $readerId],
        );
        self::assertEquals($result, array_column($rows, 'relevance_score', 'article_id'));
    }

    public function testChangedPreferencesAndStrategyGiveNewResults(): void
    {
        $editor = $this->createEditor();
        $beauty = $this->publish($editor, Make::article(budget: BudgetRange::Luxury));
        $fashion = $this->publish($editor, Make::article(category: Make::FASHION, budget: BudgetRange::Mid));
        $reader = $this->createReader();
        $readerId = (int) $reader->getUserId();
        $visitor = $this->visitor($reader);
        $preferences = $visitor->preferenceManagementService();
        $engine = $visitor->recommendationEngine();

        $preferences->updatePreferences($readerId, Make::preferences($readerId, [Make::FASHION], null, BudgetRange::Mid));
        self::assertSame([$fashion => 100.0, $beauty => 0.0], self::scores($engine->getCurrentRecommendations($readerId)));

        $preferences->updatePreferences($readerId, Make::preferences($readerId, [Make::BEAUTY], null, BudgetRange::Mid));
        self::assertSame([$beauty => 71.43, $fashion => 28.57], self::scores($engine->getCurrentRecommendations($readerId)));

        $engine->setStrategy(new InterestBasedStrategy());
        self::assertSame([$beauty => 100.0, $fashion => 0.0], self::scores($engine->generateRecommendations($readerId)));
    }

    public function testAReaderWithoutPreferencesIsAskedForThem(): void
    {
        $reader = $this->createReader();

        $this->expectException(PreferencesRequiredException::class);

        $this->visitor($reader)->recommendationEngine()->generateRecommendations((int) $reader->getUserId());
    }

    public function testDraftsAndUnpublishedArticlesAreNeverRecommended(): void
    {
        $editor = $this->createEditor();
        $facade = $this->visitor($editor)->contentManagementFacade();
        $facade->createArticle(Make::article(title: 'Still a draft'));
        $articleId = $this->publish($editor);
        $reader = $this->createReader();
        $readerId = (int) $reader->getUserId();
        $visitor = $this->visitor($reader);
        $visitor->preferenceManagementService()->updatePreferences($readerId, Make::preferences($readerId, [Make::BEAUTY]));
        $engine = $visitor->recommendationEngine();
        self::assertSame([$articleId], array_keys(self::scores($engine->getCurrentRecommendations($readerId))));

        $facade->unpublishArticle($articleId);

        self::assertSame([], $engine->getCurrentRecommendations($readerId));
        self::assertSame([], $engine->generateRecommendations($readerId));
    }

    public function testAnArticleIsSavedOncePerCollection(): void
    {
        $articleId = $this->publish($this->createEditor());
        $reader = $this->createReader();
        $readerId = (int) $reader->getUserId();
        $service = $this->visitor($reader)->collectionManagementService();
        $collectionId = (int) $service->createCollection($readerId, 'Favourites')->getCollectionId();
        $service->saveArticle($readerId, $collectionId, $articleId);

        try {
            $service->saveArticle($readerId, $collectionId, $articleId);
            self::fail('An exception was expected.');
        } catch (OperationRejectedException) {
            self::assertCount(1, $service->getCollection($readerId, $collectionId)->getSavedArticles());
        }

        $second = (int) $service->createCollection($readerId, 'For later')->getCollectionId();
        $service->saveArticle($readerId, $second, $articleId);
        self::assertCount(1, $service->getSavedArticles($readerId));
    }

    public function testACollectionNameIsUniquePerReader(): void
    {
        $first = $this->createReader();
        $second = $this->createReader();
        $service = $this->visitor($first)->collectionManagementService();
        $service->createCollection((int) $first->getUserId(), 'Favourites');
        $this->visitor($second)->collectionManagementService()->createCollection((int) $second->getUserId(), 'Favourites');

        $this->expectException(ValidationException::class);

        $service->createCollection((int) $first->getUserId(), 'Favourites');
    }

    public function testAnotherReadersCollectionIsClosedForEveryOperation(): void
    {
        $articleId = $this->publish($this->createEditor());
        $owner = $this->createReader();
        $ownerId = (int) $owner->getUserId();
        $own = $this->visitor($owner)->collectionManagementService();
        $collectionId = (int) $own->createCollection($ownerId, 'Private')->getCollectionId();
        $own->saveArticle($ownerId, $collectionId, $articleId);
        $stranger = $this->createReader();
        $strangerId = (int) $stranger->getUserId();
        $service = $this->visitor($stranger)->collectionManagementService();

        foreach ([
            static fn () => $service->getCollections($ownerId),
            static fn () => $service->getCollection($strangerId, $collectionId),
            static fn () => $service->saveArticle($strangerId, $collectionId, $articleId),
            static fn () => $service->removeSavedArticle($strangerId, $collectionId, $articleId),
            static fn () => $service->updateCollection($strangerId, $collectionId, 'Mine now', ''),
            static fn () => $service->deleteCollection($strangerId, $collectionId),
        ] as $attempt) {
            try {
                $attempt();
                self::fail('An exception was expected.');
            } catch (AccessDeniedException) {
            }
        }

        $collection = $this->visitor($owner)->collectionManagementService()->getCollection($ownerId, $collectionId);
        self::assertSame('Private', $collection->getName());
        self::assertTrue($collection->contains($articleId));
    }

    public function testRemovingASavedArticleKeepsTheArticle(): void
    {
        $articleId = $this->publish($this->createEditor());
        $reader = $this->createReader();
        $readerId = (int) $reader->getUserId();
        $service = $this->visitor($reader)->collectionManagementService();
        $collectionId = (int) $service->createCollection($readerId, 'Favourites')->getCollectionId();
        $service->saveArticle($readerId, $collectionId, $articleId);

        $service->removeSavedArticle($readerId, $collectionId, $articleId);

        self::assertSame(0, $service->getCollection($readerId, $collectionId)->count());
        self::assertSame($articleId, $this->visitor()->contentDiscoveryService()->getArticleDetails($articleId)->getArticleId());
    }

    public function testOnlyPublishedArticlesCanBeSaved(): void
    {
        $draftId = (int) $this->visitor($this->createEditor())->contentManagementFacade()
            ->createArticle(Make::article())->getArticleId();
        $reader = $this->createReader();
        $readerId = (int) $reader->getUserId();
        $service = $this->visitor($reader)->collectionManagementService();
        $collectionId = (int) $service->createCollection($readerId, 'Favourites')->getCollectionId();

        $this->expectException(NotFoundException::class);

        $service->saveArticle($readerId, $collectionId, $draftId);
    }

    public function testTheOriginalArticleKeepsItsSavedCopiesConsistent(): void
    {
        $editor = $this->createEditor();
        $articleId = $this->publish($editor);
        $reader = $this->createReader();
        $readerId = (int) $reader->getUserId();
        $visitor = $this->visitor($reader);
        $service = $visitor->collectionManagementService();
        $collectionId = (int) $service->createCollection($readerId, 'Favourites')->getCollectionId();
        $service->saveArticle($readerId, $collectionId, $articleId);

        $this->visitor($editor)->contentManagementFacade()->unpublishArticle($articleId);
        $whileUnpublished = $this->visitor($reader)->collectionManagementService()->getSavedArticles($readerId);
        $this->visitor($editor)->contentManagementFacade()->publishArticle($articleId);
        $afterwards = $this->visitor($reader)->collectionManagementService()->getSavedArticles($readerId);

        self::assertSame([], $whileUnpublished);
        self::assertContainsOnlyInstancesOf(SavedArticle::class, $afterwards);
        self::assertCount(1, $afterwards);
    }
}
