<?php

declare(strict_types=1);

namespace theedit\tests\Support;

use DateTimeImmutable;
use theedit\content\domain\Article;
use theedit\content\domain\ArticleStatus;
use theedit\content\domain\Category;
use theedit\personalization\domain\Preference;
use theedit\shared\domain\BudgetRange;
use theedit\shared\domain\SkinType;

/** Valid domain objects; a test overrides only what it is about. */
final class Make
{
    public const BEAUTY = 1;
    public const SKINCARE = 2;
    public const FASHION = 3;

    public static function category(int $id = self::BEAUTY): Category
    {
        $name = [self::BEAUTY => 'Beauty', self::SKINCARE => 'Skincare', self::FASHION => 'Fashion'][$id] ?? 'Unknown';

        return new Category($id, $name, '', strtolower($name));
    }

    public static function article(
        ?int $id = null,
        string $title = 'A Calm Morning Routine',
        ?string $content = null,
        string $source = 'THE EDIT Editorial Team',
        int $category = self::BEAUTY,
        ?SkinType $skinType = null,
        ?BudgetRange $budget = null,
        ArticleStatus $status = ArticleStatus::Draft,
        ?DateTimeImmutable $published = null,
        string $excerpt = 'A short introduction for the reader.',
        ?string $cover = null,
        string $imageAlt = '',
    ): Article {
        return new Article(
            $id,
            $title,
            $content ?? str_repeat('Slow light, warm water and a little patience. ', 6),
            $source,
            self::category($category),
            null,
            $status,
            $skinType,
            $budget,
            $published,
            excerpt: $excerpt,
            coverImage: $cover,
            imageAlt: $imageAlt,
        );
    }

    /**
     * @param list<int> $interests category ids
     * @return list<Preference> one per interest, like the preference form stores them
     */
    public static function preferences(
        int $readerId,
        array $interests,
        ?SkinType $skinType = null,
        ?BudgetRange $budget = null,
    ): array {
        return array_map(
            static fn (int $id): Preference => new Preference(null, $readerId, self::category($id), $skinType, $budget),
            $interests,
        );
    }
}
