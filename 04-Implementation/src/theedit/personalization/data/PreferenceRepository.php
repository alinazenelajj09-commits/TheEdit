<?php

declare(strict_types=1);

namespace theedit\personalization\data;

use DateTimeImmutable;
use theedit\content\domain\Category;
use theedit\personalization\domain\Preference;
use theedit\shared\data\Database;
use theedit\shared\domain\BudgetRange;
use theedit\shared\domain\SkinType;

class PreferenceRepository
{
    public function __construct(private readonly Database $database)
    {
    }

    /** @return list<Preference> */
    public function getPreferences(int $readerId): array
    {
        $rows = $this->database->fetchAll(
            'SELECT p.*, c.name, c.slug, c.description, c.cover_image
             FROM preferences p
             LEFT JOIN categories c ON c.category_id = p.category_id
             WHERE p.reader_id = :reader
             ORDER BY p.category_id',
            ['reader' => $readerId],
        );

        return array_map(static fn (array $row): Preference => new Preference(
            (int) $row['preference_id'],
            (int) $row['reader_id'],
            $row['category_id'] === null ? null : new Category(
                (int) $row['category_id'],
                $row['name'],
                $row['description'],
                $row['slug'],
                $row['cover_image'],
            ),
            $row['skin_type'] === null ? null : SkinType::from($row['skin_type']),
            $row['budget_range'] === null ? null : BudgetRange::from($row['budget_range']),
            new DateTimeImmutable($row['updated_at']),
        ), $rows);
    }

    /**
     * Replaces the stored preferences as one unit.
     *
     * @param list<Preference> $preferences
     */
    public function savePreferences(int $readerId, array $preferences): void
    {
        $this->database->transactional(function () use ($readerId, $preferences): void {
            $this->database->run('DELETE FROM preferences WHERE reader_id = :reader', ['reader' => $readerId]);
            foreach ($preferences as $preference) {
                $this->database->insert(
                    'INSERT INTO preferences (reader_id, category_id, skin_type, budget_range, updated_at)
                     VALUES (:reader, :category, :skin, :budget, :updated)',
                    [
                        'reader' => $readerId,
                        'category' => $preference->getInterest()?->getCategoryId(),
                        'skin' => $preference->getSkinType()?->value,
                        'budget' => $preference->getBudgetRange()?->value,
                        'updated' => $preference->getUpdatedAt()->format('Y-m-d H:i:s'),
                    ],
                );
            }
        });
    }
}
