<?php

declare(strict_types=1);

namespace theedit\personalization\business;

use theedit\content\domain\Article;

/** STRATEGY PATTERN – the simple alternative: a matching interest is 100, anything else is 0. */
class InterestBasedStrategy implements RecommendationStrategy
{
    private const MATCH = 100.0;
    private const NO_MATCH = 0.0;

    public function calculateScore(Article $article, array $preferences): float
    {
        $categoryId = $article->getCategory()?->getCategoryId();
        foreach ($preferences as $preference) {
            if ($categoryId !== null && $preference->getInterest()?->getCategoryId() === $categoryId) {
                return self::MATCH;
            }
        }

        return self::NO_MATCH;
    }
}
