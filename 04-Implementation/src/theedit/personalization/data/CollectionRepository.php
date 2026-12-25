<?php

declare(strict_types=1);

namespace theedit\personalization\data;

use DateTimeImmutable;
use theedit\personalization\domain\Collection;
use theedit\shared\data\Database;

class CollectionRepository
{
    public function __construct(private readonly Database $database)
    {
    }

    /** Inserts a new collection or updates the name and description of an existing one. */
    public function save(Collection $collection): Collection
    {
        if ($collection->getCollectionId() !== null) {
            $this->database->run(
                'UPDATE collections SET name = :name, description = :description WHERE collection_id = :id',
                [
                    'name' => $collection->getName(),
                    'description' => $collection->getDescription(),
                    'id' => $collection->getCollectionId(),
                ],
            );

            return $collection;
        }

        $collection->assignId($this->database->insert(
            'INSERT INTO collections (reader_id, name, description, created_date)
             VALUES (:reader, :name, :description, :created)',
            [
                'reader' => $collection->getReaderId(),
                'name' => $collection->getName(),
                'description' => $collection->getDescription(),
                'created' => $collection->getCreatedDate()->format('Y-m-d H:i:s'),
            ],
        ));

        return $collection;
    }

    public function findById(int $collectionId): ?Collection
    {
        $row = $this->database->fetchOne(
            'SELECT * FROM collections WHERE collection_id = :id',
            ['id' => $collectionId],
        );

        return $row === null ? null : $this->hydrate($row);
    }

    /** @return list<Collection> newest first */
    public function findByReader(int $readerId): array
    {
        return array_map($this->hydrate(...), $this->database->fetchAll(
            'SELECT * FROM collections WHERE reader_id = :reader ORDER BY created_date DESC, collection_id DESC',
            ['reader' => $readerId],
        ));
    }

    /** The saved article links are removed by the foreign key; the articles stay. */
    public function delete(int $collectionId): void
    {
        $this->database->run('DELETE FROM collections WHERE collection_id = :id', ['id' => $collectionId]);
    }

    /** @param array<string, mixed> $row */
    private function hydrate(array $row): Collection
    {
        return new Collection(
            (int) $row['collection_id'],
            (int) $row['reader_id'],
            $row['name'],
            $row['description'],
            new DateTimeImmutable($row['created_date']),
        );
    }
}
