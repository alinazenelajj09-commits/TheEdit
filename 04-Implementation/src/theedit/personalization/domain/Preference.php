<?php

declare(strict_types=1);

namespace theedit\personalization\domain;

use DateTimeImmutable;
use theedit\content\domain\Category;
use theedit\shared\domain\BudgetRange;
use theedit\shared\domain\SkinType;

/**
 * One interest of a reader together with skin type and budget.
 * null in any criterion means that the reader did not specify it.
 */
class Preference
{
    public function __construct(
        private ?int $preferenceId,
        private int $readerId,
        private ?Category $interest,
        private ?SkinType $skinType = null,
        private ?BudgetRange $budgetRange = null,
        private DateTimeImmutable $updatedAt = new DateTimeImmutable(),
    ) {
    }

    public function getPreferenceId(): ?int
    {
        return $this->preferenceId;
    }

    public function getReaderId(): int
    {
        return $this->readerId;
    }

    public function getInterest(): ?Category
    {
        return $this->interest;
    }

    public function getSkinType(): ?SkinType
    {
        return $this->skinType;
    }

    public function getBudgetRange(): ?BudgetRange
    {
        return $this->budgetRange;
    }

    public function getUpdatedAt(): DateTimeImmutable
    {
        return $this->updatedAt;
    }

    public function isEmpty(): bool
    {
        return $this->interest === null && $this->skinType === null && $this->budgetRange === null;
    }
}
