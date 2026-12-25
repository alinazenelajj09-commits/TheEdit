<?php

declare(strict_types=1);

namespace theedit\personalization\business;

use DateTimeImmutable;
use theedit\content\data\IPublishedContent;
use theedit\content\domain\Article;
use theedit\personalization\data\PreferenceRepository;
use theedit\personalization\data\RecommendationRepository;
use theedit\personalization\domain\Preference;
use theedit\personalization\domain\Recommendation;
use theedit\shared\business\ApplicationException;
use theedit\shared\business\AuthorizationService;
use Throwable;

/**
 * STRATEGY PATTERN – the context.
 *
 * Coordinates loading, ranking and storing. How an article is scored is left
 * entirely to the configured RecommendationStrategy.
 */
class RecommendationEngine
{
    /** @var list<RecommendationState> */
    private array $stateHistory = [RecommendationState::Idle];

    public function __construct(
        private readonly PreferenceRepository $preferenceRepository,
        private readonly IPublishedContent $publishedContent,
        private readonly RecommendationRepository $recommendationRepository,
        private RecommendationStrategy $strategy,
        private readonly AuthorizationService $authorizationService,
    ) {
    }

    /** Used by the application configuration; the type guarantees a valid strategy. */
    public function setStrategy(RecommendationStrategy $strategy): void
    {
        $this->strategy = $strategy;
    }

    /** @return list<Recommendation> highest score first */
    public function generateRecommendations(int $readerId): array
    {
        $this->authorizationService->requireReader($readerId);
        $this->stateHistory = [RecommendationState::Idle];

        try {
            $this->enter(RecommendationState::LoadingPreferences);
            $preferences = $this->loadPreferences($readerId);

            $this->enter(RecommendationState::LoadingContent);
            $articles = $this->publishedContent->getPublishedArticles();

            $this->enter(RecommendationState::Processing);
            $recommendations = $this->matchAndRankArticles($articles, $preferences);

            $this->enter(RecommendationState::SavingRecommendations);
            $this->recommendationRepository->saveRecommendations($readerId, $recommendations);

            $this->enter(RecommendationState::Completed);

            return $recommendations;
        } catch (Throwable $exception) {
            $this->enter(RecommendationState::Failed);
            throw $exception instanceof ApplicationException
                ? $exception
                : new RecommendationFailedException('Your edit could not be prepared. Please try again.', 0, $exception);
        } finally {
            $this->enter(RecommendationState::Idle);
        }
    }

    /**
     * The stored result while it is still current; otherwise a new one.
     * Stored rows are matched against IPublishedContent again, so an article
     * that was unpublished in the meantime is never shown.
     *
     * @return list<Recommendation>
     */
    public function getCurrentRecommendations(int $readerId): array
    {
        $this->authorizationService->requireReader($readerId);
        $preferences = $this->loadPreferences($readerId);
        $stored = $this->recommendationRepository->findByReader($readerId);
        $articles = $this->publishedContent->getPublishedArticles();

        if ($stored === [] || $stored[0]->generatedDate <= $this->latestChange($articles, $preferences)) {
            return $this->generateRecommendations($readerId);
        }

        $published = [];
        foreach ($articles as $article) {
            $published[$article->getArticleId()] = $article;
        }
        $recommendations = [];
        foreach ($stored as $row) {
            if (isset($published[$row->articleId])) {
                $recommendations[] = new Recommendation(
                    $row->recommendationId,
                    $readerId,
                    $published[$row->articleId],
                    $row->relevanceScore,
                    $row->generatedDate,
                );
            }
        }

        return $recommendations;
    }

    /** @return list<RecommendationState> the states of the last request, in order */
    public function getStateHistory(): array
    {
        return $this->stateHistory;
    }

    /**
     * @param list<Article> $articles
     * @param list<Preference> $preferences
     * @return list<Recommendation>
     */
    private function matchAndRankArticles(array $articles, array $preferences): array
    {
        $generatedDate = new DateTimeImmutable();
        $recommendations = [];
        foreach ($articles as $article) {
            $recommendations[] = new Recommendation(
                null,
                $preferences[0]->getReaderId(),
                $article,
                $this->strategy->calculateScore($article, $preferences),
                $generatedDate,
            );
        }

        // Equal scores: the newer article first, then the higher id, so the order never varies.
        usort($recommendations, static fn (Recommendation $a, Recommendation $b): int => [
            $b->getRelevanceScore(),
            $b->getArticle()->getPublicationDate(),
            $b->getArticle()->getArticleId(),
        ] <=> [
            $a->getRelevanceScore(),
            $a->getArticle()->getPublicationDate(),
            $a->getArticle()->getArticleId(),
        ]);

        return $recommendations;
    }

    /** @return non-empty-list<Preference> */
    private function loadPreferences(int $readerId): array
    {
        $preferences = $this->preferenceRepository->getPreferences($readerId);
        if ($preferences === []) {
            throw new PreferencesRequiredException('Tell us what you love first, and your edit will follow.');
        }

        return $preferences;
    }

    /**
     * @param list<Article> $articles
     * @param non-empty-list<Preference> $preferences
     */
    private function latestChange(array $articles, array $preferences): DateTimeImmutable
    {
        $dates = [$preferences[0]->getUpdatedAt()];
        foreach ($articles as $article) {
            $dates[] = $article->getUpdatedAt();
        }

        return max($dates);
    }

    private function enter(RecommendationState $state): void
    {
        $this->stateHistory[] = $state;
    }
}
