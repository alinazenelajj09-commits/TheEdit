<?php

declare(strict_types=1);

namespace theedit\content\data;

use theedit\content\domain\Category;
use theedit\shared\data\Database;

class CategoryRepository
{
    public function __construct(private readonly Database $database)
    {
    }

    public function findById(int $categoryId): ?Category
    {
        $row = $this->database->fetchOne('SELECT * FROM categories WHERE category_id = :id', ['id' => $categoryId]);

        return $row === null ? null : self::hydrate($row);
    }

    public function findBySlug(string $slug): ?Category
    {
        $row = $this->database->fetchOne('SELECT * FROM categories WHERE slug = :slug', ['slug' => $slug]);

        return $row === null ? null : self::hydrate($row);
    }

    /** @return list<Category> */
    public function findAll(): array
    {
        return array_map(
            self::hydrate(...),
            $this->database->fetchAll('SELECT * FROM categories ORDER BY category_id'),
        );
    }

    public function exists(int $categoryId): bool
    {
        return $this->findById($categoryId) !== null;
    }

    /** @param array<string, mixed> $row */
    public static function hydrate(array $row): Category
    {
        return new Category(
            (int) $row['category_id'],
            $row['name'],
            $row['description'],
            $row['slug'],
            $row['cover_image'],
        );
    }
}
