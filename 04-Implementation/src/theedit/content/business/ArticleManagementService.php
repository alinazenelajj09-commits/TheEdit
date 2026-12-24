<?php

declare(strict_types=1);

namespace theedit\content\business;

use theedit\content\data\ArticleRepository;
use theedit\content\data\CategoryRepository;
use theedit\content\domain\Article;
use theedit\content\domain\Category;
use theedit\shared\business\NotFoundException;
use theedit\shared\business\OperationRejectedException;

/** Creation, modification, deletion and retrieval of articles. */
class ArticleManagementService
{
    public function __construct(
        private readonly ArticleRepository $articleRepository,
        private readonly CategoryRepository $categoryRepository,
    ) {
    }

    public function createArticle(Article $article): Article
    {
        $article->assignSlug($this->createSlug($article->getTitle()));

        return $this->articleRepository->save($article);
    }

    public function updateArticle(Article $article): Article
    {
        $stored = $this->getArticle((int) $article->getArticleId());
        $stored->applyChangesFrom($article);

        return $this->articleRepository->update($stored);
    }

    public function deleteArticle(int $articleId): void
    {
        $article = $this->getArticle($articleId);
        if (!$article->getStatus()->isDeletable()) {
            throw new OperationRejectedException('Unpublish the article before deleting it.');
        }
        $this->articleRepository->delete($articleId);
    }

    public function getArticle(int $articleId): Article
    {
        return $this->articleRepository->findById($articleId)
            ?? throw new NotFoundException('The article was not found.');
    }

    /** @return list<Article> */
    public function getAllArticles(): array
    {
        return $this->articleRepository->findAll();
    }

    /** @return list<Article> the articles one editor is responsible for */
    public function getArticlesOf(int $editorId): array
    {
        return $this->articleRepository->findByEditor($editorId);
    }

    /** @return list<Category> */
    public function getCategories(): array
    {
        return $this->categoryRepository->findAll();
    }

    /**
     * Runs several steps as one unit: they are all stored, or none is.
     *
     * @template T
     * @param callable(): T $work
     * @return T
     */
    public function atomically(callable $work): mixed
    {
        return $this->articleRepository->transactional($work);
    }

    private function createSlug(string $title): string
    {
        $ascii = strtr(mb_strtolower($title), ['ë' => 'e', 'ç' => 'c', 'é' => 'e', 'è' => 'e', 'á' => 'a', 'ü' => 'u', 'ö' => 'o', "'" => '', '’' => '']);
        $base = trim((string) preg_replace('/[^a-z0-9]+/', '-', $ascii), '-');
        $base = $base === '' ? 'article' : substr($base, 0, 160);

        $slug = $base;
        for ($number = 2; $this->articleRepository->slugExists($slug); $number++) {
            $slug = $base . '-' . $number;
        }

        return $slug;
    }
}
