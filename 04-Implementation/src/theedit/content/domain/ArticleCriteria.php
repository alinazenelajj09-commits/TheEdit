<?php

declare(strict_types=1);

namespace theedit\content\domain;

use theedit\shared\domain\BudgetRange;
use theedit\shared\domain\SkinType;

/** The filters of one discovery request. */
final readonly class ArticleCriteria
{
    public function __construct(
        public string $keyword = '',
        public ?int $categoryId = null,
        public ?SkinType $skinType = null,
        public ?BudgetRange $budgetRange = null,
        public int $page = 1,
        public int $perPage = 12,
    ) {
    }
}
