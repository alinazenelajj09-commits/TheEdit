<?php

declare(strict_types=1);

namespace theedit\content\domain;

class Category
{
    public function __construct(
        private int $categoryId,
        private string $name,
        private string $description = '',
        private string $slug = '',
        private ?string $coverImage = null,
    ) {
    }

    public function getCategoryId(): int
    {
        return $this->categoryId;
    }

    public function getName(): string
    {
        return $this->name;
    }

    public function getDescription(): string
    {
        return $this->description;
    }

    public function getSlug(): string
    {
        return $this->slug;
    }

    public function getCoverImage(): ?string
    {
        return $this->coverImage;
    }
}
