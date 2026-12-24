<?php

declare(strict_types=1);

namespace theedit\content\business;

use theedit\content\domain\Article;
use theedit\content\domain\ArticleStatus;
use theedit\content\domain\Category;
use theedit\content\domain\Editor;
use theedit\shared\business\AccessDeniedException;
use theedit\shared\business\AuthorizationService;
use theedit\shared\business\OperationRejectedException;
use theedit\shared\business\ValidationException;

/**
 * FACADE PATTERN
 *
 * The single entry point for editorial work. ArticleManagementUI (the client)
 * asks for one operation; the facade decides which subsystem services take
 * part, in which order, and keeps the whole sequence atomic.
 */
class ContentManagementFacade
{
    public function __construct(
        private readonly ArticleManagementService $articleManagementService,
        private readonly ContentValidationService $contentValidationService,
        private readonly PublicationService $publicationService,
        private readonly AuthorizationService $authorizationService,
    ) {
    }

    public function createArticle(Article $article): Article
    {
        $editor = $this->authorizationService->requireEditor();
        if ($article->getStatus() !== ArticleStatus::Draft) {
            throw new OperationRejectedException('A new article always starts as a draft.');
        }
        $this->requireValid($article);
        $article->assignEditor($editor);

        return $this->articleManagementService->createArticle($article);
    }

    public function updateArticle(Article $article): Article
    {
        return $this->articleManagementService->atomically(function () use ($article): Article {
            $stored = $this->getArticle((int) $article->getArticleId());
            // The status has its own operations; an ordinary update may not carry a new one.
            if ($article->getStatus() !== $stored->getStatus()) {
                throw new OperationRejectedException('The publication status cannot be changed by editing the article.');
            }
            $this->requireValid($article);

            return $this->articleManagementService->updateArticle($article);
        });
    }

    /**
     * Authorization, retrieval, status check, validation, publication and
     * persistence as one transaction. If any step fails, the rollback restores
     * the previous stable status (Draft or Unpublished).
     */
    public function publishArticle(int $articleId): void
    {
        $this->articleManagementService->atomically(function () use ($articleId): void {
            $this->getArticle($articleId);
            $article = $this->publicationService->startValidation($articleId);
            $this->requireValid($article);
            $this->publicationService->confirmValidation($articleId);
            $this->publicationService->publishArticle($articleId);
        });
    }

    public function unpublishArticle(int $articleId): void
    {
        $this->getArticle($articleId);
        $this->publicationService->unpublishArticle($articleId);
    }

    public function deleteArticle(int $articleId): void
    {
        $this->articleManagementService->atomically(function () use ($articleId): void {
            $this->getArticle($articleId);
            $this->articleManagementService->deleteArticle($articleId);
        });
    }

    /** @return list<Article> the articles the signed-in editor may manage */
    public function getAllArticles(): array
    {
        return $this->articleManagementService->getArticlesOf($this->currentEditorId());
    }

    /** One article, only for the editor who owns it. */
    public function getArticle(int $articleId): Article
    {
        $editorId = $this->currentEditorId();
        $article = $this->articleManagementService->getArticle($articleId);
        if (!$article->isOwnedBy($editorId)) {
            throw new AccessDeniedException('This article belongs to another editor.');
        }

        return $article;
    }

    /** @return list<ValidationCheck> a preview of the publication rules; nothing is stored */
    public function reviewArticle(int $articleId): array
    {
        return $this->contentValidationService->check($this->getArticle($articleId));
    }

    public function getStatistics(): ArticleStatistics
    {
        return new ArticleStatistics($this->getAllArticles(), count($this->getCategories()));
    }

    /** @return list<Category> */
    public function getCategories(): array
    {
        $this->authorizationService->requireEditor();

        return $this->articleManagementService->getCategories();
    }

    public function getCurrentEditor(): Editor
    {
        return $this->authorizationService->requireEditor();
    }

    private function currentEditorId(): int
    {
        return (int) $this->authorizationService->requireEditor()->getUserId();
    }

    private function requireValid(Article $article): void
    {
        $errors = $this->contentValidationService->findErrors($article);
        if ($errors !== []) {
            throw new ValidationException($errors);
        }
    }
}
