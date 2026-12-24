<?php

declare(strict_types=1);

namespace theedit\content\business;

use DateTimeImmutable;
use theedit\content\data\ArticleRepository;
use theedit\content\domain\Article;
use theedit\content\domain\ArticleStatus;
use theedit\shared\business\NotFoundException;
use theedit\shared\business\OperationRejectedException;

/** Moves an article through the publication lifecycle, one checked step at a time. */
class PublicationService
{
    public function __construct(private readonly ArticleRepository $articleRepository)
    {
    }

    /** Draft or Unpublished -> Under Validation */
    public function startValidation(int $articleId): Article
    {
        return $this->move($articleId, ArticleStatus::UnderValidation);
    }

    /** Under Validation -> Validated */
    public function confirmValidation(int $articleId): Article
    {
        return $this->move($articleId, ArticleStatus::Validated);
    }

    /** Validated -> Published, with the publication date */
    public function publishArticle(int $articleId): void
    {
        $this->move($articleId, ArticleStatus::Published);
    }

    /** Published -> Unpublished */
    public function unpublishArticle(int $articleId): void
    {
        $this->move($articleId, ArticleStatus::Unpublished);
    }

    private function move(int $articleId, ArticleStatus $next): Article
    {
        return $this->articleRepository->transactional(function () use ($articleId, $next): Article {
            $article = $this->articleRepository->findForUpdate($articleId)
                ?? throw new NotFoundException('The article was not found.');
            if (!$this->validatePublicationStatus($article, $next)) {
                throw new OperationRejectedException($this->explainRejection($article, $next));
            }

            $article->transitionTo($next);
            if ($next === ArticleStatus::Published) {
                $article->markPublishedOn(new DateTimeImmutable());
            }

            return $this->articleRepository->update($article);
        });
    }

    private function validatePublicationStatus(Article $article, ArticleStatus $next): bool
    {
        return $article->getStatus()->canBecome($next);
    }

    private function explainRejection(Article $article, ArticleStatus $next): string
    {
        return match (true) {
            $article->isPublished() => 'This article is already published.',
            $next === ArticleStatus::Unpublished => 'Only a published article can be unpublished.',
            $next === ArticleStatus::Published => 'An article must pass validation before it is published.',
            default => 'The current status of the article does not allow this step.',
        };
    }
}
