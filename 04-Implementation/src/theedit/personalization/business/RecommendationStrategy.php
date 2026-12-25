<?php

declare(strict_types=1);

namespace theedit\personalization\business;

use theedit\content\domain\Article;
use theedit\personalization\domain\Preference;

/**
 * STRATEGY PATTERN – the common contract of all scoring algorithms.
 */
interface RecommendationStrategy
{
    /**
     * @param list<Preference> $preferences the preferences of one reader
     * @return float relevance between 0 and 100
     */
    public function calculateScore(Article $article, array $preferences): float;
}
