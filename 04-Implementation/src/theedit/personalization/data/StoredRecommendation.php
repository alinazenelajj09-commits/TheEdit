<?php

declare(strict_types=1);

namespace theedit\personalization\data;

use DateTimeImmutable;

/** A recommendation row before its article was checked against IPublishedContent. */
final readonly class StoredRecommendation
{
    public function __construct(
        public int $recommendationId,
        public int $articleId,
        public float $relevanceScore,
        public DateTimeImmutable $generatedDate,
    ) {
    }
}
