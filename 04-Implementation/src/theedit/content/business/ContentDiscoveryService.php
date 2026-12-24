<?php

declare(strict_types=1);

namespace theedit\content\business;

use theedit\content\data\ArticleRepository;
use theedit\content\data\CategoryRepository;
use theedit\content\domain\Article;
use theedit\content\domain\ArticleCriteria;
use theedit\content\domain\ArticlePage;
use theedit\content\domain\Category;
use theedit\shared\business\NotFoundException;

/** Reader-facing discovery. Every result is a published article. */
class ContentDiscoveryService
{
    public function __construct(
        private readonly ArticleRepository $articleRepository,
        private readonly CategoryRepository $categoryRepository,
    ) {
    }

    /** @return list<Article> */
    public function getPublishedArticles(): array
    {
        return $this->articleRepository->getPublishedArticles();
    }

    /** @return list<Article> */
    public function searchArticles(string $keyword): array
    {
        return trim($keyword) === '' ? [] : $this->articleRepository->findByKeyword($keyword);
    }

    /** @return list<Article> */
    public function filterByCategory(int $categoryId): array
    {
        if (!$this->categoryRepository->exists($categoryId)) {
            throw new NotFoundException('This category does not exist.');
        }

        return $this->articleRepository->findByCategory($categoryId);
    }

    public function getArticleDetails(int $articleId): Article
    {
        $article = $this->articleRepository->findById($articleId);
        if ($article === null || !$article->isPublished()) {
            throw new NotFoundException('This article is not available.');
        }

        return $article;
    }

    public function getArticleBySlug(string $slug): Article
    {
        return $this->articleRepository->findPublishedBySlug($slug)
            ?? throw new NotFoundException('This article is not available.');
    }

    /** @return list<Category> */
    public function getCategories(): array
    {
        return $this->categoryRepository->findAll();
    }

    public function getCategoryBySlug(string $slug): Category
    {
        return $this->categoryRepository->findBySlug($slug)
            ?? throw new NotFoundException('This category does not exist.');
    }

    /** Keyword and filters combined, one page at a time. */
    public function discover(ArticleCriteria $criteria): ArticlePage
    {
        return $this->articleRepository->findPublishedPage($criteria);
    }

    /** @return list<Article> other articles of the same category, newest first */
    public function getRelatedArticles(Article $article, int $limit = 3): array
    {
        $sameCategory = $this->articleRepository->findByCategory((int) $article->getCategory()?->getCategoryId());
        $others = array_filter(
            $sameCategory,
            static fn (Article $other): bool => $other->getArticleId() !== $article->getArticleId(),
        );

        return array_slice(array_values($others), 0, $limit);
    }

    /** @return array<int, int> category id => number of published articles */
    public function countByCategory(): array
    {
        return $this->articleRepository->countPublishedByCategory();
    }
}
