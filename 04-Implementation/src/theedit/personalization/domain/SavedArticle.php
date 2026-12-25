<?php

declare(strict_types=1);

namespace theedit\personalization\domain;

use DateTimeImmutable;
use theedit\content\domain\Article;

/** The link between a collection and an article. Removing it never touches the article. */
class SavedArticle
{
    public function __construct(
        private ?int $savedArticleId,
        private int $collectionId,
        private Article $article,
        private DateTimeImmutable $savedDate = new DateTimeImmutable(),
    ) {
    }

    public function getSavedArticleId(): ?int
    {
        return $this->savedArticleId;
    }

    public function getCollectionId(): int
    {
        return $this->collectionId;
    }

    public function getArticle(): Article
    {
        return $this->article;
    }

    public function getSavedDate(): DateTimeImmutable
    {
        return $this->savedDate;
    }
}
