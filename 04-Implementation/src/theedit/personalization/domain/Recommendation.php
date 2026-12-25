<?php

declare(strict_types=1);

namespace theedit\personalization\domain;

use DateTimeImmutable;
use theedit\content\domain\Article;

class Recommendation
{
    public function __construct(
        private ?int $recommendationId,
        private int $readerId,
        private Article $article,
        private float $relevanceScore,
        private DateTimeImmutable $generatedDate = new DateTimeImmutable(),
    ) {
        if ($relevanceScore < 0.0 || $relevanceScore > 100.0) {
            throw new \DomainException('A relevance score must be between 0 and 100.');
        }
    }

    public function getRecommendationId(): ?int
    {
        return $this->recommendationId;
    }

    public function getReaderId(): int
    {
        return $this->readerId;
    }

    public function getArticle(): Article
    {
        return $this->article;
    }

    public function getRelevanceScore(): float
    {
        return $this->relevanceScore;
    }

    public function getGeneratedDate(): DateTimeImmutable
    {
        return $this->generatedDate;
    }
}
