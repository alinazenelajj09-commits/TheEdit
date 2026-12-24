<?php

declare(strict_types=1);

namespace theedit\content\domain;

/** The article lifecycle of SAD 2.9 / DDD 3.3, including its allowed transitions. */
enum ArticleStatus: string
{
    case Draft = 'draft';
    case UnderValidation = 'under_validation';
    case Validated = 'validated';
    case Published = 'published';
    case Unpublished = 'unpublished';
    case Deleted = 'deleted';

    public function label(): string
    {
        return ucwords(str_replace('_', ' ', $this->value));
    }

    /** @return list<self> */
    public function nextStates(): array
    {
        return match ($this) {
            self::Draft, self::Unpublished => [self::UnderValidation, self::Deleted],
            // Failed validation or publication restores the previous stable state.
            self::UnderValidation => [self::Validated, self::Draft, self::Unpublished],
            self::Validated => [self::Published, self::Draft, self::Unpublished],
            self::Published => [self::Unpublished],
            self::Deleted => [],
        };
    }

    public function canBecome(self $next): bool
    {
        return in_array($next, $this->nextStates(), true);
    }

    public function isPublishable(): bool
    {
        return $this->canBecome(self::UnderValidation);
    }

    public function isDeletable(): bool
    {
        return $this->canBecome(self::Deleted);
    }
}
