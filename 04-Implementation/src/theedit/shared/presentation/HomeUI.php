<?php

declare(strict_types=1);

namespace theedit\shared\presentation;

use theedit\content\business\ContentDiscoveryService;
use theedit\content\domain\Article;
use theedit\personalization\business\PreferencesRequiredException;
use theedit\personalization\business\RecommendationEngine;
use theedit\personalization\business\RecommendationExplainer;
use theedit\personalization\business\RecommendationFailedException;
use theedit\personalization\business\PreferenceManagementService;
use theedit\personalization\domain\Reader;
use theedit\shared\business\AuthenticationService;

/** The magazine front page. It brings both modules together through their services. */
class HomeUI
{
    public function __construct(
        private readonly ContentDiscoveryService $contentDiscoveryService,
        private readonly RecommendationEngine $recommendationEngine,
        private readonly PreferenceManagementService $preferenceManagementService,
        private readonly RecommendationExplainer $explainer,
        private readonly AuthenticationService $authenticationService,
        private readonly View $view,
    ) {
    }

    public function displayHome(Request $request): Response
    {
        $user = $this->authenticationService->currentUser();
        $personal = $user instanceof Reader ? $this->personalEdit($user) : [];

        // Each article appears once on the page, so sections take from what is left.
        $remaining = $this->contentDiscoveryService->getPublishedArticles();
        $take = static function (int $limit, ?\Closure $filter = null) use (&$remaining): array {
            $chosen = array_slice(array_values(array_filter($remaining, $filter ?? static fn (): bool => true)), 0, $limit);
            $remaining = array_filter($remaining, static fn (Article $article): bool => !in_array($article, $chosen, true));

            return $chosen;
        };
        $inCategory = static fn (string $slug): \Closure
            => static fn (Article $article): bool => $article->getCategory()?->getSlug() === $slug;
        $isFeatured = static fn (Article $article): bool => $article->isFeatured();

        $hero = $take(3, static fn (Article $a): bool => $a->isFeatured() && str_starts_with((string) $a->getCoverImage(), 'hero/'));
        if ($hero === []) {
            $hero = $take(3);
        }

        return $this->view->page('content/home', [
            'title' => 'THE EDIT – Beauty, fashion and everything in between',
            'hero' => $hero,
            'spotlight' => $take(1, $inCategory('skincare'))[0] ?? null,
            'fashion' => $take(4, $inCategory('fashion')),
            'radar' => $take(6, $isFeatured),
            'latest' => $take(5),
            'personal' => $personal,
            'greeting' => self::greeting((int) date('G')),
        ]);
    }

    /** @return list<array{article: Article, reason: string}> */
    private function personalEdit(Reader $reader): array
    {
        $readerId = (int) $reader->getUserId();
        try {
            $recommendations = $this->recommendationEngine->getCurrentRecommendations($readerId);
        } catch (PreferencesRequiredException | RecommendationFailedException) {
            return [];
        }
        $preferences = $this->preferenceManagementService->getPreferences($readerId);

        $personal = [];
        foreach (array_slice($recommendations, 0, 4) as $recommendation) {
            if ($recommendation->getRelevanceScore() > 0.0) {
                $personal[] = [
                    'article' => $recommendation->getArticle(),
                    'reason' => $this->explainer->explain($recommendation->getArticle(), $preferences),
                ];
            }
        }

        return $personal;
    }

    private static function greeting(int $hour): string
    {
        return match (true) {
            $hour >= 5 && $hour < 12 => 'Good morning',
            $hour >= 12 && $hour < 18 => 'Good afternoon',
            default => 'Good evening',
        };
    }
}
