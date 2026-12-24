<?php

declare(strict_types=1);

namespace theedit\content\data;

use theedit\content\domain\Article;

/**
 * The only contract through which the Personalization & Recommendations module
 * reads editorial content. It never exposes drafts or editorial operations.
 */
interface IPublishedContent
{
    /** @return list<Article> published articles only, newest first */
    public function getPublishedArticles(): array;
}
