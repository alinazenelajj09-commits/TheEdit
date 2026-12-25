<?php

declare(strict_types=1);

namespace theedit\personalization\presentation;

use theedit\personalization\business\PreferenceManagementService;
use theedit\personalization\business\PreferencesRequiredException;
use theedit\personalization\business\RecommendationEngine;
use theedit\personalization\business\RecommendationExplainer;
use theedit\personalization\domain\Recommendation;
use theedit\shared\business\AuthorizationService;
use theedit\shared\presentation\Request;
use theedit\shared\presentation\Response;
use theedit\shared\presentation\View;

/** Requests the reader's recommendations and shows them in rank order. */
class RecommendationsUI
{
    private const SHOWN = 12;

    public function __construct(
        private readonly RecommendationEngine $recommendationEngine,
        private readonly PreferenceManagementService $preferenceManagementService,
        private readonly RecommendationExplainer $explainer,
        private readonly AuthorizationService $authorizationService,
        private readonly View $view,
    ) {
    }

    public function requestRecommendations(Request $request): Response
    {
        $readerId = (int) $this->authorizationService->requireReader()->getUserId();
        try {
            $recommendations = $this->recommendationEngine->generateRecommendations($readerId);
        } catch (PreferencesRequiredException $exception) {
            $this->view->flash($exception->getMessage());

            return Response::redirect($this->view->url('/onboarding'));
        }

        return $this->displayRecommendations($recommendations, $readerId);
    }

    /** @param list<Recommendation> $recommendations */
    private function displayRecommendations(array $recommendations, int $readerId): Response
    {
        $preferences = $this->preferenceManagementService->getPreferences($readerId);
        $relevant = array_filter(
            $recommendations,
            static fn (Recommendation $recommendation): bool => $recommendation->getRelevanceScore() > 0.0,
        );

        return $this->view->page('personalization/for-you', [
            'title' => 'Your personal edit',
            'preferences' => $preferences,
            'items' => array_map(fn (Recommendation $recommendation): array => [
                'article' => $recommendation->getArticle(),
                'score' => $recommendation->getRelevanceScore(),
                'reason' => $this->explainer->explain($recommendation->getArticle(), $preferences),
            ], array_slice($relevant, 0, self::SHOWN)),
        ]);
    }
}
