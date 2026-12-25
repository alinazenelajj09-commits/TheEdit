<?php

declare(strict_types=1);

namespace theedit\tests\Unit\Personalization;

use DateTimeImmutable;
use PHPUnit\Framework\TestCase;
use RuntimeException;
use theedit\content\data\IPublishedContent;
use theedit\content\domain\Article;
use theedit\personalization\business\InterestBasedStrategy;
use theedit\personalization\business\PreferenceBasedStrategy;
use theedit\personalization\business\PreferencesRequiredException;
use theedit\personalization\business\RecommendationEngine;
use theedit\personalization\business\RecommendationFailedException;
use theedit\personalization\business\RecommendationState as State;
use theedit\personalization\data\PreferenceRepository;
use theedit\personalization\data\RecommendationRepository;
use theedit\personalization\domain\Preference;
use theedit\personalization\domain\Recommendation;
use theedit\shared\business\AuthorizationService;
use theedit\shared\domain\BudgetRange;
use theedit\tests\Support\Make;

/** The Strategy context, isolated: every collaborator is a stub, so no database is involved. */
final class RecommendationEngineTest extends TestCase
{
    /**
     * @param list<Article> $articles
     * @param list<Preference>|null $preferences
     */
    private function engine(
        array $articles,
        ?array $preferences = null,
        ?RecommendationRepository $repository = null,
    ): RecommendationEngine {
        $stored = $this->createStub(PreferenceRepository::class);
        $stored->method('getPreferences')->willReturn(
            $preferences ?? Make::preferences(7, [Make::BEAUTY], budget: BudgetRange::Mid),
        );
        $content = $this->createStub(IPublishedContent::class);
        $content->method('getPublishedArticles')->willReturn($articles);

        return new RecommendationEngine(
            $stored,
            $content,
            $repository ?? $this->createStub(RecommendationRepository::class),
            new PreferenceBasedStrategy(),
            $this->createStub(AuthorizationService::class),
        );
    }

    /**
     * @param list<Recommendation> $recommendations
     * @return array<int, float> article id => score
     */
    private static function scores(array $recommendations): array
    {
        $scores = [];
        foreach ($recommendations as $recommendation) {
            $scores[(int) $recommendation->getArticle()->getArticleId()] = $recommendation->getRelevanceScore();
        }

        return $scores;
    }

    public function testResultsAreRankedFromHighestToLowest(): void
    {
        $engine = $this->engine([
            Make::article(1, category: Make::FASHION, budget: BudgetRange::Mid),
            Make::article(2, category: Make::BEAUTY, budget: BudgetRange::Mid),
            Make::article(3, category: Make::FASHION),
            Make::article(4, category: Make::BEAUTY, budget: BudgetRange::Luxury),
        ]);

        self::assertSame([2 => 100.0, 4 => 71.43, 1 => 28.57, 3 => 0.0], self::scores($engine->generateRecommendations(7)));
    }

    public function testEqualScoresAreOrderedByDateAndThenById(): void
    {
        $old = new DateTimeImmutable('2026-01-01');
        $new = new DateTimeImmutable('2026-05-01');
        $articles = [
            Make::article(1, published: $old),
            Make::article(2, published: $new),
            Make::article(3, published: $old),
        ];

        self::assertSame([2, 3, 1], array_keys(self::scores($this->engine($articles)->generateRecommendations(7))));
        self::assertSame(
            [2, 3, 1],
            array_keys(self::scores($this->engine(array_reverse($articles))->generateRecommendations(7))),
        );
    }

    public function testAnotherStrategyChangesTheScoresAndNothingElse(): void
    {
        $engine = $this->engine([Make::article(1, budget: BudgetRange::Luxury), Make::article(2, category: Make::FASHION)]);
        self::assertSame([1 => 71.43, 2 => 0.0], self::scores($engine->generateRecommendations(7)));

        $engine->setStrategy(new InterestBasedStrategy());

        self::assertSame([1 => 100.0, 2 => 0.0], self::scores($engine->generateRecommendations(7)));
    }

    public function testAnEmptyMagazineGivesAnEmptyResult(): void
    {
        self::assertSame([], $this->engine([])->generateRecommendations(7));
    }

    public function testTheResultIsStoredAndTheStatesFollowTheDocumentedOrder(): void
    {
        $repository = $this->createMock(RecommendationRepository::class);
        $repository->expects(self::once())->method('saveRecommendations')->with(7, self::countOf(1));
        $engine = $this->engine([Make::article(1)], repository: $repository);

        $engine->generateRecommendations(7);

        self::assertSame(
            [State::Idle, State::LoadingPreferences, State::LoadingContent, State::Processing,
                State::SavingRecommendations, State::Completed, State::Idle],
            $engine->getStateHistory(),
        );
    }

    public function testWithoutPreferencesTheReaderIsAskedForThem(): void
    {
        $engine = $this->engine([Make::article(1)], preferences: []);

        try {
            $engine->generateRecommendations(7);
            self::fail('An exception was expected.');
        } catch (PreferencesRequiredException) {
            self::assertSame(
                [State::Idle, State::LoadingPreferences, State::Failed, State::Idle],
                $engine->getStateHistory(),
            );
        }
    }

    public function testATechnicalFailureIsReportedWithoutItsDetails(): void
    {
        $repository = $this->createStub(RecommendationRepository::class);
        $repository->method('saveRecommendations')->willThrowException(new RuntimeException('SQLSTATE secret'));
        $engine = $this->engine([Make::article(1)], repository: $repository);

        try {
            $engine->generateRecommendations(7);
            self::fail('An exception was expected.');
        } catch (RecommendationFailedException $exception) {
            self::assertStringNotContainsString('SQLSTATE', $exception->getMessage());
            self::assertContains(State::Failed, $engine->getStateHistory());
        }
    }
}
