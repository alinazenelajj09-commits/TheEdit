<?php

declare(strict_types=1);

namespace theedit\tests\Integration;

use theedit\content\domain\ArticleCriteria;
use theedit\content\domain\Article;
use theedit\content\domain\ArticleStatus;
use theedit\shared\business\AccessDeniedException;
use theedit\shared\business\NotFoundException;
use theedit\shared\business\OperationRejectedException;
use theedit\shared\business\ValidationException;
use theedit\shared\domain\BudgetRange;
use theedit\shared\domain\SkinType;
use theedit\tests\Support\DatabaseTestCase;
use theedit\tests\Support\Make;

/** Module 1 (Alina): the facade, its services and ArticleRepository on a real database. */
final class ContentManagementTest extends DatabaseTestCase
{
    /**
     * @param list<Article> $articles
     * @return list<int|null>
     */
    private static function ids(array $articles): array
    {
        return array_map(static fn (Article $article): ?int => $article->getArticleId(), $articles);
    }

    public function testCreatingAValidArticleStoresADraftOfTheSignedInEditor(): void
    {
        $editor = $this->createEditor();

        $created = $this->visitor($editor)->contentManagementFacade()->createArticle(
            Make::article(title: 'Çaj & Qetësi', skinType: SkinType::Dry, budget: BudgetRange::Mid),
        );

        $stored = $this->visitor()->articleRepository()->findById((int) $created->getArticleId());
        self::assertNotNull($stored);
        self::assertSame('Çaj & Qetësi', $stored->getTitle());
        self::assertSame('caj-qetesi', $stored->getSlug());
        self::assertSame(ArticleStatus::Draft, $stored->getStatus());
        self::assertSame(SkinType::Dry, $stored->getTargetSkinType());
        self::assertSame(BudgetRange::Mid, $stored->getBudgetRange());
        self::assertTrue($stored->isOwnedBy((int) $editor->getUserId()));
        self::assertNull($stored->getPublicationDate());
    }

    public function testAnInvalidArticleIsNotStored(): void
    {
        $facade = $this->visitor($this->createEditor())->contentManagementFacade();

        try {
            $facade->createArticle(Make::article(title: '', content: '', source: '', category: 99));
            self::fail('An exception was expected.');
        } catch (ValidationException $exception) {
            self::assertSame(['title', 'content', 'source', 'category'], array_keys($exception->getErrors()));
        }
        self::assertSame([], $facade->getAllArticles());
    }

    public function testEqualTitlesReceiveDifferentAddresses(): void
    {
        $facade = $this->visitor($this->createEditor())->contentManagementFacade();

        self::assertSame('a-calm-morning-routine', $facade->createArticle(Make::article())->getSlug());
        self::assertSame('a-calm-morning-routine-2', $facade->createArticle(Make::article())->getSlug());
    }

    public function testUpdatingChangesTheTextButNotOwnerAddressOrStatus(): void
    {
        $editor = $this->createEditor();
        $articleId = $this->publish($editor);

        $this->visitor($editor)->contentManagementFacade()->updateArticle(
            Make::article($articleId, title: 'A Better Title', status: ArticleStatus::Published),
        );

        $stored = $this->visitor()->articleRepository()->findById($articleId);
        self::assertSame('A Better Title', $stored?->getTitle());
        self::assertSame('a-calm-morning-routine', $stored->getSlug());
        self::assertSame(ArticleStatus::Published, $stored->getStatus());
        self::assertTrue($stored->isOwnedBy((int) $editor->getUserId()));
    }

    public function testAnUpdateCannotSmuggleInANewStatus(): void
    {
        $facade = $this->visitor($this->createEditor())->contentManagementFacade();
        $articleId = (int) $facade->createArticle(Make::article())->getArticleId();

        try {
            $facade->updateArticle(Make::article($articleId, status: ArticleStatus::Published));
            self::fail('An exception was expected.');
        } catch (OperationRejectedException) {
            self::assertSame('draft', $this->statusOf($articleId));
        }
    }

    public function testAnotherEditorCannotReadChangePublishOrDeleteTheArticle(): void
    {
        $owner = $this->createEditor();
        $articleId = (int) $this->visitor($owner)->contentManagementFacade()
            ->createArticle(Make::article())->getArticleId();
        $stranger = $this->visitor($this->createEditor())->contentManagementFacade();

        $attempts = [
            static fn () => $stranger->getArticle($articleId),
            static fn () => $stranger->updateArticle(Make::article($articleId, title: 'Taken Over')),
            static fn () => $stranger->publishArticle($articleId),
            static fn () => $stranger->deleteArticle($articleId),
        ];
        foreach ($attempts as $attempt) {
            try {
                $attempt();
                self::fail('An exception was expected.');
            } catch (AccessDeniedException) {
            }
        }

        $stored = $this->visitor($owner)->contentManagementFacade()->getArticle($articleId);
        self::assertSame('A Calm Morning Routine', $stored->getTitle());
        self::assertSame(ArticleStatus::Draft, $stored->getStatus());
        self::assertSame([], $stranger->getAllArticles());
    }

    public function testPublishingAValidArticleSetsStatusAndDate(): void
    {
        $articleId = $this->publish($this->createEditor());

        $article = $this->visitor()->contentDiscoveryService()->getArticleDetails($articleId);
        self::assertSame(ArticleStatus::Published, $article->getStatus());
        self::assertEqualsWithDelta(time(), $article->getPublicationDate()?->getTimestamp(), 5);
    }

    public function testAnArticleCannotBePublishedTwice(): void
    {
        $editor = $this->createEditor();
        $articleId = $this->publish($editor);

        $this->expectException(OperationRejectedException::class);
        $this->expectExceptionMessage('already published');

        $this->visitor($editor)->contentManagementFacade()->publishArticle($articleId);
    }

    public function testFailedValidationRestoresThePreviousStatus(): void
    {
        $editor = $this->createEditor();
        $facade = $this->visitor($editor)->contentManagementFacade();
        $draftId = (int) $facade->createArticle(Make::article())->getArticleId();
        $unpublishedId = $this->publish($editor);
        $facade->unpublishArticle($unpublishedId);
        // Simulates older content that no longer satisfies the editorial rules.
        $this->database()->run("UPDATE articles SET content = 'too short'");

        foreach ([$draftId => 'draft', $unpublishedId => 'unpublished'] as $articleId => $status) {
            try {
                $facade->publishArticle($articleId);
                self::fail('An exception was expected.');
            } catch (ValidationException $exception) {
                self::assertArrayHasKey('content', $exception->getErrors());
            }
            self::assertSame($status, $this->statusOf($articleId));
        }
    }

    public function testUnpublishingRemovesTheArticleFromPublicPagesButKeepsIt(): void
    {
        $editor = $this->createEditor();
        $articleId = $this->publish($editor);
        $facade = $this->visitor($editor)->contentManagementFacade();

        $facade->unpublishArticle($articleId);

        self::assertSame(ArticleStatus::Unpublished, $facade->getArticle($articleId)->getStatus());
        $this->expectException(NotFoundException::class);
        $this->visitor()->contentDiscoveryService()->getArticleDetails($articleId);
    }

    public function testADraftCannotBeUnpublished(): void
    {
        $facade = $this->visitor($this->createEditor())->contentManagementFacade();
        $articleId = (int) $facade->createArticle(Make::article())->getArticleId();

        $this->expectException(OperationRejectedException::class);

        $facade->unpublishArticle($articleId);
    }

    public function testAPublishedArticleMustBeUnpublishedBeforeItIsDeleted(): void
    {
        $editor = $this->createEditor();
        $articleId = $this->publish($editor);
        $facade = $this->visitor($editor)->contentManagementFacade();

        try {
            $facade->deleteArticle($articleId);
            self::fail('An exception was expected.');
        } catch (OperationRejectedException) {
            self::assertSame('published', $this->statusOf($articleId));
        }

        $facade->unpublishArticle($articleId);
        $facade->deleteArticle($articleId);

        self::assertSame('deleted', $this->statusOf($articleId));
        self::assertSame([], $facade->getAllArticles());
        $this->expectException(NotFoundException::class);
        $facade->getArticle($articleId);
    }

    public function testDiscoverySearchAndFiltersReturnOnlyPublishedArticles(): void
    {
        $editor = $this->createEditor();
        $gloss = $this->publish($editor, Make::article(title: 'The Glossy Lip', budget: BudgetRange::Budget));
        $serum = $this->publish($editor, Make::article(
            title: 'Serum Stories',
            category: Make::SKINCARE,
            skinType: SkinType::Dry,
            budget: BudgetRange::Mid,
        ));
        $everyone = $this->publish($editor, Make::article(
            title: 'Water First',
            category: Make::SKINCARE,
            skinType: SkinType::All,
        ));
        $this->visitor($editor)->contentManagementFacade()->createArticle(Make::article(title: 'Glossy Draft'));
        $discovery = $this->visitor()->contentDiscoveryService();

        self::assertEqualsCanonicalizing([$gloss, $serum, $everyone], self::ids($discovery->getPublishedArticles()));
        self::assertSame([$gloss], self::ids($discovery->searchArticles('GLOSSY')));
        self::assertSame([], $discovery->searchArticles('   '));
        self::assertSame([], $discovery->searchArticles('100%_'));
        self::assertSame([], $discovery->searchArticles("' OR 1=1 -- "));
        self::assertEqualsCanonicalizing([$serum, $everyone], self::ids($discovery->filterByCategory(Make::SKINCARE)));

        $forDrySkin = $discovery->discover(new ArticleCriteria(skinType: SkinType::Dry));
        self::assertEqualsCanonicalizing([$serum, $everyone], self::ids($forDrySkin->articles));
        $combined = $discovery->discover(new ArticleCriteria('serum', Make::SKINCARE, SkinType::Dry, BudgetRange::Mid));
        self::assertSame([$serum], self::ids($combined->articles));
    }

    public function testResultsAreDividedIntoPages(): void
    {
        $editor = $this->createEditor();
        for ($number = 1; $number <= 5; $number++) {
            $this->publish($editor, Make::article(title: "Story number $number"));
        }

        $page = $this->visitor()->contentDiscoveryService()->discover(new ArticleCriteria(page: 3, perPage: 2));

        self::assertSame([1, 5, 3], [count($page->articles), $page->total, $page->pageCount()]);
    }

    public function testAnUnknownCategoryIsReported(): void
    {
        $this->expectException(NotFoundException::class);

        $this->visitor()->contentDiscoveryService()->filterByCategory(99);
    }
}
