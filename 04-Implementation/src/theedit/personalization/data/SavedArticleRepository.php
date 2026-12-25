<?php

declare(strict_types=1);

namespace theedit\personalization\data;

use DateTimeImmutable;
use theedit\personalization\domain\SavedArticle;
use theedit\shared\data\Database;

class SavedArticleRepository
{
    public function __construct(private readonly Database $database)
    {
    }

    public function save(SavedArticle $savedArticle): void
    {
        $this->database->insert(
            'INSERT INTO saved_articles (collection_id, article_id, saved_date) VALUES (:collection, :article, :saved)',
            [
                'collection' => $savedArticle->getCollectionId(),
                'article' => $savedArticle->getArticle()->getArticleId(),
                'saved' => $savedArticle->getSavedDate()->format('Y-m-d H:i:s'),
            ],
        );
    }

    /** Removes the link only; the original article is never touched. */
    public function delete(int $collectionId, int $articleId): void
    {
        $this->database->run(
            'DELETE FROM saved_articles WHERE collection_id = :collection AND article_id = :article',
            ['collection' => $collectionId, 'article' => $articleId],
        );
    }

    public function exists(int $collectionId, int $articleId): bool
    {
        return $this->database->fetchOne(
            'SELECT 1 FROM saved_articles WHERE collection_id = :collection AND article_id = :article',
            ['collection' => $collectionId, 'article' => $articleId],
        ) !== null;
    }

    /**
     * Links of one collection as article id => saved date, last saved first.
     * The caller resolves the ids through IPublishedContent.
     *
     * @return array<int, array{id: int, savedDate: DateTimeImmutable}>
     */
    public function findByCollection(int $collectionId): array
    {
        $links = [];
        $rows = $this->database->fetchAll(
            'SELECT saved_article_id, article_id, saved_date FROM saved_articles
             WHERE collection_id = :collection ORDER BY saved_date DESC, saved_article_id DESC',
            ['collection' => $collectionId],
        );
        foreach ($rows as $row) {
            $links[(int) $row['article_id']] = [
                'id' => (int) $row['saved_article_id'],
                'savedDate' => new DateTimeImmutable($row['saved_date']),
            ];
        }

        return $links;
    }
}
