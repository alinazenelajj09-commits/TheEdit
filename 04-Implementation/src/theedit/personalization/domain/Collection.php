<?php

declare(strict_types=1);

namespace theedit\personalization\domain;

use DateTimeImmutable;

/** A personal collection; it aggregates SavedArticle records. */
class Collection
{
    /** @param list<SavedArticle> $savedArticles */
    public function __construct(
        private ?int $collectionId,
        private int $readerId,
        private string $name,
        private string $description = '',
        private DateTimeImmutable $createdDate = new DateTimeImmutable(),
        private array $savedArticles = [],
    ) {
    }

    public function assignId(int $collectionId): void
    {
        if ($this->collectionId !== null) {
            throw new \LogicException('The collection already has an identifier.');
        }
        $this->collectionId = $collectionId;
    }

    public function rename(string $name, string $description): void
    {
        $this->name = $name;
        $this->description = $description;
    }

    /** @param list<SavedArticle> $savedArticles */
    public function withSavedArticles(array $savedArticles): self
    {
        $copy = clone $this;
        $copy->savedArticles = $savedArticles;

        return $copy;
    }

    public function contains(int $articleId): bool
    {
        foreach ($this->savedArticles as $saved) {
            if ($saved->getArticle()->getArticleId() === $articleId) {
                return true;
            }
        }

        return false;
    }

    public function isOwnedBy(int $readerId): bool
    {
        return $this->readerId === $readerId;
    }

    public function getCollectionId(): ?int
    {
        return $this->collectionId;
    }

    public function getReaderId(): int
    {
        return $this->readerId;
    }

    public function getName(): string
    {
        return $this->name;
    }

    public function getDescription(): string
    {
        return $this->description;
    }

    public function getCreatedDate(): DateTimeImmutable
    {
        return $this->createdDate;
    }

    /** @return list<SavedArticle> */
    public function getSavedArticles(): array
    {
        return $this->savedArticles;
    }

    public function count(): int
    {
        return count($this->savedArticles);
    }
}
