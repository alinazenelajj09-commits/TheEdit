<?php

declare(strict_types=1);

namespace theedit\content\business;

use theedit\content\data\CategoryRepository;
use theedit\content\domain\Article;

/**
 * The editorial rules of FR03. A new rule is one more entry in check();
 * nothing outside this class has to change (scenario QS04).
 */
class ContentValidationService
{
    private const MINIMUM_CONTENT_LENGTH = 200;

    public function __construct(private readonly CategoryRepository $categoryRepository)
    {
    }

    public function validateArticle(Article $article): bool
    {
        return $this->findErrors($article) === [];
    }

    /** @return array<string, string> message of the first broken rule per field */
    public function findErrors(Article $article): array
    {
        $errors = [];
        foreach ($this->check($article) as $check) {
            if (!$check->passed) {
                $errors[$check->field] ??= $check->message;
            }
        }

        return $errors;
    }

    /** @return list<ValidationCheck> every rule with its result */
    public function check(Article $article): array
    {
        return [
            new ValidationCheck(
                'title',
                'Title has 5 to 160 characters',
                $this->validateTitle($article->getTitle()),
                'Give the article a title of 5 to 160 characters.',
            ),
            new ValidationCheck(
                'excerpt',
                'Introduction has 20 to 320 characters',
                $this->hasLength($article->getExcerpt(), 20, 320),
                'Write a short introduction of 20 to 320 characters.',
            ),
            new ValidationCheck(
                'content',
                'Main text has at least ' . self::MINIMUM_CONTENT_LENGTH . ' characters',
                $this->validateContent($article->getContent()),
                'The main text needs at least ' . self::MINIMUM_CONTENT_LENGTH . ' characters.',
            ),
            new ValidationCheck(
                'source',
                'Source is named, or is a valid web address',
                $this->validateSource($article->getSource()),
                'Name the source, or enter a complete web address that starts with https://.',
            ),
            new ValidationCheck(
                'category',
                'Category exists',
                $this->validateCategory($article->getCategory()?->getCategoryId()),
                'Choose one of the existing categories.',
            ),
            new ValidationCheck(
                'image_alt',
                'Cover image has a description',
                $article->getCoverImage() === null || $this->hasLength($article->getImageAlt(), 5, 200),
                'Describe the cover image in 5 to 200 characters.',
            ),
        ];
    }

    private function validateTitle(string $title): bool
    {
        return $this->hasLength($title, 5, 160);
    }

    private function validateContent(string $content): bool
    {
        return mb_strlen(trim($content)) >= self::MINIMUM_CONTENT_LENGTH;
    }

    private function validateSource(string $source): bool
    {
        if (!$this->hasLength($source, 3, 200)) {
            return false;
        }
        if (preg_match('/^[a-z][a-z0-9+.-]*:/i', trim($source)) === 1) {
            return preg_match('#^https?://#i', trim($source)) === 1
                && filter_var(trim($source), FILTER_VALIDATE_URL) !== false;
        }

        return true;
    }

    private function validateCategory(?int $categoryId): bool
    {
        return $categoryId !== null && $this->categoryRepository->exists($categoryId);
    }

    private function hasLength(string $value, int $minimum, int $maximum): bool
    {
        $length = mb_strlen(trim($value));

        return $length >= $minimum && $length <= $maximum;
    }
}
