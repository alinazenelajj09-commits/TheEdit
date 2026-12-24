<?php

declare(strict_types=1);

namespace theedit\content\domain;


/** One page of discovery results plus the real number of matches. */
final readonly class ArticlePage
{
    /** @param list<Article> $articles */
    public function __construct(
        public array $articles,
        public int $total,
        public int $page,
        public int $perPage,
    ) {
    }

    public function pageCount(): int
    {
        return max(1, (int) ceil($this->total / $this->perPage));
    }
}
