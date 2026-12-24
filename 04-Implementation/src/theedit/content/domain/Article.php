<?php

declare(strict_types=1);

namespace theedit\content\domain;

use DateTimeImmutable;
use theedit\shared\domain\BudgetRange;
use theedit\shared\domain\SkinType;

/**
 * A curated lifestyle article.
 *
 * The status can only change through transitionTo(), so no caller is able to
 * skip a step of the lifecycle. Attributes from slug onward are additions to
 * the conceptual model that the web interface needs.
 */
class Article
{
    private const WORDS_PER_MINUTE = 200;

    public function __construct(
        private ?int $articleId,
        private string $title,
        private string $content,
        private string $source,
        private ?Category $category,
        private ?Editor $editor = null,
        private ArticleStatus $status = ArticleStatus::Draft,
        private ?SkinType $targetSkinType = null,
        private ?BudgetRange $budgetRange = null,
        private ?DateTimeImmutable $publicationDate = null,
        private string $slug = '',
        private string $excerpt = '',
        private ?string $coverImage = null,
        private string $imageAlt = '',
        private bool $featured = false,
        private DateTimeImmutable $createdAt = new DateTimeImmutable(),
        private DateTimeImmutable $updatedAt = new DateTimeImmutable(),
    ) {
    }

    public function transitionTo(ArticleStatus $next): void
    {
        if (!$this->status->canBecome($next)) {
            throw InvalidStatusTransition::between($this->status, $next);
        }
        $this->status = $next;
    }

    public function markPublishedOn(DateTimeImmutable $date): void
    {
        $this->publicationDate = $date;
    }

    /** Copies the editable information; identity, owner, status and dates stay untouched. */
    public function applyChangesFrom(self $changes): void
    {
        $this->title = $changes->title;
        $this->excerpt = $changes->excerpt;
        $this->content = $changes->content;
        $this->source = $changes->source;
        $this->category = $changes->category;
        $this->targetSkinType = $changes->targetSkinType;
        $this->budgetRange = $changes->budgetRange;
        $this->coverImage = $changes->coverImage;
        $this->imageAlt = $changes->imageAlt;
        $this->updatedAt = new DateTimeImmutable();
    }

    public function assignId(int $articleId): void
    {
        if ($this->articleId !== null) {
            throw new \LogicException('The article already has an identifier.');
        }
        $this->articleId = $articleId;
    }

    public function assignEditor(Editor $editor): void
    {
        $this->editor = $editor;
    }

    public function assignSlug(string $slug): void
    {
        $this->slug = $slug;
    }

    public function isOwnedBy(int $editorId): bool
    {
        return $this->editor?->getUserId() === $editorId;
    }

    public function isPublished(): bool
    {
        return $this->status === ArticleStatus::Published;
    }

    public function getArticleId(): ?int
    {
        return $this->articleId;
    }

    public function getTitle(): string
    {
        return $this->title;
    }

    public function getContent(): string
    {
        return $this->content;
    }

    public function getSource(): string
    {
        return $this->source;
    }

    public function getCategory(): ?Category
    {
        return $this->category;
    }

    public function getEditor(): ?Editor
    {
        return $this->editor;
    }

    public function getStatus(): ArticleStatus
    {
        return $this->status;
    }

    public function getTargetSkinType(): ?SkinType
    {
        return $this->targetSkinType;
    }

    public function getBudgetRange(): ?BudgetRange
    {
        return $this->budgetRange;
    }

    public function getPublicationDate(): ?DateTimeImmutable
    {
        return $this->publicationDate;
    }

    public function getSlug(): string
    {
        return $this->slug;
    }

    public function getExcerpt(): string
    {
        return $this->excerpt;
    }

    public function getCoverImage(): ?string
    {
        return $this->coverImage;
    }

    public function getImageAlt(): string
    {
        return $this->imageAlt;
    }

    public function isFeatured(): bool
    {
        return $this->featured;
    }

    public function getCreatedAt(): DateTimeImmutable
    {
        return $this->createdAt;
    }

    public function getUpdatedAt(): DateTimeImmutable
    {
        return $this->updatedAt;
    }

    public function getReadingMinutes(): int
    {
        return max(1, (int) ceil(str_word_count(strip_tags($this->content)) / self::WORDS_PER_MINUTE));
    }
}
