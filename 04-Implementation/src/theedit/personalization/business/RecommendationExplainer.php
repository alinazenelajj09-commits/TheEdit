<?php

declare(strict_types=1);

namespace theedit\personalization\business;

use theedit\content\domain\Article;
use theedit\personalization\domain\Preference;

/** Puts the reasons behind a recommendation into words the reader understands. */
class RecommendationExplainer
{
    /** @param list<Preference> $preferences */
    public function explain(Article $article, array $preferences): string
    {
        $interest = false;
        $skinType = false;
        $budget = false;
        foreach ($preferences as $preference) {
            $interest = $interest
                || $preference->getInterest()?->getCategoryId() === $article->getCategory()?->getCategoryId();
            $skinType = $skinType || ($preference->getSkinType() !== null
                && $article->getTargetSkinType()?->suits($preference->getSkinType()) === true);
            $budget = $budget || ($preference->getBudgetRange() !== null
                && $article->getBudgetRange() === $preference->getBudgetRange());
        }
        $category = mb_strtolower((string) $article->getCategory()?->getName());

        return match (true) {
            $interest && $skinType && $budget => "Because you love $category, and it suits your skin type and budget.",
            $interest && $skinType => "Because you love $category, and it suits your skin type.",
            $interest && $budget => "Because you love $category, within your budget.",
            $interest => "Because you love $category.",
            $skinType && $budget => 'Selected for your skin type and budget.',
            $skinType => 'Selected for your skin type.',
            $budget => 'Selected for your budget.',
            default => 'Something new to explore.',
        };
    }
}
