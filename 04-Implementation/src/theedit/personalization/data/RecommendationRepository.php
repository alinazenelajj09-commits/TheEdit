<?php

declare(strict_types=1);

namespace theedit\personalization\data;

use theedit\personalization\domain\Recommendation;
use theedit\shared\data\Database;

class RecommendationRepository
{
    private const ROWS_PER_INSERT = 200;

    public function __construct(private readonly Database $database)
    {
    }

    /**
     * Replaces the reader's previous result with the new one, atomically.
     *
     * @param list<Recommendation> $recommendations
     */
    public function saveRecommendations(int $readerId, array $recommendations): void
    {
        $this->database->transactional(function () use ($readerId, $recommendations): void {
            $this->database->run('DELETE FROM recommendations WHERE reader_id = :reader', ['reader' => $readerId]);

            foreach (array_chunk($recommendations, self::ROWS_PER_INSERT) as $chunk) {
                $values = [];
                $parameters = [];
                foreach ($chunk as $index => $recommendation) {
                    $values[] = "(:r$index, :a$index, :s$index, :g$index)";
                    $parameters += [
                        "r$index" => $readerId,
                        "a$index" => $recommendation->getArticle()->getArticleId(),
                        "s$index" => number_format($recommendation->getRelevanceScore(), 2, '.', ''),
                        "g$index" => $recommendation->getGeneratedDate()->format('Y-m-d H:i:s'),
                    ];
                }
                $this->database->run(
                    'INSERT INTO recommendations (reader_id, article_id, relevance_score, generated_date) VALUES '
                    . implode(', ', $values),
                    $parameters,
                );
            }
        });
    }

    /**
     * The stored result, in rank order. Articles are returned as ids: only
     * IPublishedContent may decide whether an article can still be shown.
     *
     * @return list<StoredRecommendation>
     */
    public function findByReader(int $readerId): array
    {
        $rows = $this->database->fetchAll(
            'SELECT recommendation_id, article_id, relevance_score, generated_date
             FROM recommendations WHERE reader_id = :reader
             ORDER BY relevance_score DESC, recommendation_id',
            ['reader' => $readerId],
        );

        return array_map(static fn (array $row): StoredRecommendation => new StoredRecommendation(
            (int) $row['recommendation_id'],
            (int) $row['article_id'],
            (float) $row['relevance_score'],
            new \DateTimeImmutable($row['generated_date']),
        ), $rows);
    }
}
