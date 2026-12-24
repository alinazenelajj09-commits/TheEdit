<?php

declare(strict_types=1);

namespace theedit\content\business;

use theedit\content\domain\Article;
use theedit\content\domain\ArticleStatus;

/** The dashboard figures, counted from the articles the editor may manage. */
final readonly class ArticleStatistics
{
    public int $total;
    public int $published;
    public int $drafts;
    public int $unpublished;

    /** @param list<Article> $articles */
    public function __construct(array $articles, public int $categories)
    {
        $count = static fn (ArticleStatus $status): int => count(
            array_filter($articles, static fn (Article $article): bool => $article->getStatus() === $status),
        );
        $this->total = count($articles);
        $this->published = $count(ArticleStatus::Published);
        $this->drafts = $count(ArticleStatus::Draft);
        $this->unpublished = $count(ArticleStatus::Unpublished);
    }
}
