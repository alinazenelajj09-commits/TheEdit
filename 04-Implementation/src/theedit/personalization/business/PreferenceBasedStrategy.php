<?php

declare(strict_types=1);

namespace theedit\personalization\business;

use theedit\content\domain\Article;
use theedit\personalization\domain\Preference;

/**
 * STRATEGY PATTERN – the default algorithm.
 *
 *     score = 100 x (sum of matched weights) / (sum of applicable weights)
 *
 * A criterion applies only when the article has that attribute and the reader
 * specified it. Each criterion counts once, however many preferences match.
 */
class PreferenceBasedStrategy implements RecommendationStrategy
{
    private const INTEREST_WEIGHT = 50;
    private const SKIN_TYPE_WEIGHT = 30;
    private const BUDGET_WEIGHT = 20;

    public function calculateScore(Article $article, array $preferences): float
    {
        $criteria = [
            [self::INTEREST_WEIGHT, $this->matchInterest($article, $preferences)],
            [self::SKIN_TYPE_WEIGHT, $this->matchSkinType($article, $preferences)],
            [self::BUDGET_WEIGHT, $this->matchBudget($article, $preferences)],
        ];

        $matched = 0;
        $applicable = 0;
        foreach ($criteria as [$weight, $isMatch]) {
            if ($isMatch === null) {
                continue;
            }
            $applicable += $weight;
            $matched += $isMatch ? $weight : 0;
        }

        return $applicable === 0 ? 0.0 : round(100 * $matched / $applicable, 2);
    }

    /**
     * @param list<Preference> $preferences
     * @return bool|null null when the criterion does not apply
     */
    private function matchInterest(Article $article, array $preferences): ?bool
    {
        $categoryId = $article->getCategory()?->getCategoryId();
        $interests = array_filter(array_map(
            static fn (Preference $preference): ?int => $preference->getInterest()?->getCategoryId(),
            $preferences,
        ));

        return $categoryId === null || $interests === [] ? null : in_array($categoryId, $interests, true);
    }

    /** @param list<Preference> $preferences */
    private function matchSkinType(Article $article, array $preferences): ?bool
    {
        $target = $article->getTargetSkinType();
        $isApplicable = false;
        foreach ($preferences as $preference) {
            $skinType = $preference->getSkinType();
            if ($target === null || $skinType === null) {
                continue;
            }
            $isApplicable = true;
            if ($target->suits($skinType)) {
                return true;
            }
        }

        return $isApplicable ? false : null;
    }

    /** @param list<Preference> $preferences */
    private function matchBudget(Article $article, array $preferences): ?bool
    {
        $range = $article->getBudgetRange();
        $isApplicable = false;
        foreach ($preferences as $preference) {
            if ($range === null || $preference->getBudgetRange() === null) {
                continue;
            }
            $isApplicable = true;
            if ($range === $preference->getBudgetRange()) {
                return true;
            }
        }

        return $isApplicable ? false : null;
    }
}
