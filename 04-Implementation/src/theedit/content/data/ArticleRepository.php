<?php

declare(strict_types=1);

namespace theedit\content\data;

use DateTimeImmutable;
use theedit\content\domain\Article;
use theedit\content\domain\ArticleCriteria;
use theedit\content\domain\ArticlePage;
use theedit\content\domain\ArticleStatus;
use theedit\content\domain\Category;
use theedit\content\domain\Editor;
use theedit\shared\data\Database;
use theedit\shared\domain\BudgetRange;
use theedit\shared\domain\SkinType;

/** Article persistence and the provider of IPublishedContent. */
class ArticleRepository implements IPublishedContent
{
    private const SELECT = <<<'SQL'
        SELECT a.*,
               c.name AS category_name, c.slug AS category_slug, c.description AS category_description,
               c.cover_image AS category_cover,
               e.editor_name, e.specialization, e.biography,
               u.first_name, u.last_name, u.registration_date
        FROM articles a
        JOIN categories c ON c.category_id = a.category_id
        JOIN editors e ON e.user_id = a.editor_id
        JOIN users u ON u.user_id = a.editor_id
        SQL;

    private const NEWEST_FIRST = ' ORDER BY a.publication_date DESC, a.article_id DESC';

    /** @var array<int, Category> */
    private array $categories = [];

    /** @var array<int, Editor> */
    private array $editors = [];

    public function __construct(private readonly Database $database)
    {
    }

    public function save(Article $article): Article
    {
        $articleId = $this->database->insert(
            'INSERT INTO articles
                (editor_id, category_id, title, slug, excerpt, content, status, source, target_skin_type,
                 budget_range, cover_image, image_alt, is_featured, publication_date, created_at, updated_at)
             VALUES
                (:editor, :category, :title, :slug, :excerpt, :content, :status, :source, :skin,
                 :budget, :cover, :alt, :featured, :published, :created, :updated)',
            $this->editableColumns($article) + [
                'editor' => $article->getEditor()?->getUserId(),
                'slug' => $article->getSlug(),
                'featured' => (int) $article->isFeatured(),
                'created' => $article->getCreatedAt()->format('Y-m-d H:i:s'),
            ],
        );
        $article->assignId($articleId);

        return $article;
    }

    public function update(Article $article): Article
    {
        $this->database->run(
            'UPDATE articles SET
                category_id = :category, title = :title, excerpt = :excerpt, content = :content,
                status = :status, source = :source, target_skin_type = :skin, budget_range = :budget,
                cover_image = :cover, image_alt = :alt, publication_date = :published, updated_at = :updated
             WHERE article_id = :id',
            $this->editableColumns($article) + ['id' => $article->getArticleId()],
        );

        return $article;
    }

    /** Moves the article to the Deleted state; every read operation leaves such rows out. */
    public function delete(int $articleId): void
    {
        $this->database->run(
            'UPDATE articles SET status = :deleted, updated_at = :now WHERE article_id = :id',
            ['deleted' => ArticleStatus::Deleted->value, 'now' => date('Y-m-d H:i:s'), 'id' => $articleId],
        );
    }

    public function findById(int $articleId): ?Article
    {
        $row = $this->database->fetchOne(
            self::SELECT . " WHERE a.article_id = :id AND a.status <> 'deleted'",
            ['id' => $articleId],
        );

        return $row === null ? null : $this->hydrate($row);
    }

    /** Reads the article and locks its row, so two publication requests cannot overlap. */
    public function findForUpdate(int $articleId): ?Article
    {
        $this->database->run('SELECT article_id FROM articles WHERE article_id = :id FOR UPDATE', ['id' => $articleId]);

        return $this->findById($articleId);
    }

    public function findPublishedBySlug(string $slug): ?Article
    {
        $row = $this->database->fetchOne(
            self::SELECT . " WHERE a.slug = :slug AND a.status = 'published'",
            ['slug' => $slug],
        );

        return $row === null ? null : $this->hydrate($row);
    }

    public function slugExists(string $slug): bool
    {
        return $this->database->fetchOne('SELECT 1 FROM articles WHERE slug = :slug', ['slug' => $slug]) !== null;
    }

    /** @return list<Article> every article that is not deleted, last edited first */
    public function findAll(): array
    {
        return $this->hydrateAll($this->database->fetchAll(
            self::SELECT . " WHERE a.status <> 'deleted' ORDER BY a.updated_at DESC, a.article_id DESC",
        ));
    }

    /** @return list<Article> */
    public function findByEditor(int $editorId): array
    {
        return $this->hydrateAll($this->database->fetchAll(
            self::SELECT . " WHERE a.editor_id = :editor AND a.status <> 'deleted'
                ORDER BY a.updated_at DESC, a.article_id DESC",
            ['editor' => $editorId],
        ));
    }

    public function getPublishedArticles(): array
    {
        return $this->hydrateAll($this->database->fetchAll(
            self::SELECT . " WHERE a.status = 'published'" . self::NEWEST_FIRST,
        ));
    }

    /** @return list<Article> published articles that contain the keyword */
    public function findByKeyword(string $keyword): array
    {
        return $this->findPublishedPage(new ArticleCriteria(keyword: $keyword, perPage: 1000))->articles;
    }

    /** @return list<Article> published articles of the category */
    public function findByCategory(int $categoryId): array
    {
        return $this->findPublishedPage(new ArticleCriteria(categoryId: $categoryId, perPage: 1000))->articles;
    }

    public function findPublishedPage(ArticleCriteria $criteria): ArticlePage
    {
        $conditions = ["a.status = 'published'"];
        $parameters = [];

        // Every word must appear somewhere, in any order.
        $words = preg_split('/\s+/u', trim($criteria->keyword), -1, PREG_SPLIT_NO_EMPTY) ?: [];
        foreach (array_slice($words, 0, 8) as $index => $word) {
            $pattern = '%' . addcslashes($word, '%_\\') . '%';
            $conditions[] = "(a.title LIKE :t$index OR a.excerpt LIKE :e$index OR a.content LIKE :b$index)";
            $parameters += ["t$index" => $pattern, "e$index" => $pattern, "b$index" => $pattern];
        }
        if ($criteria->categoryId !== null) {
            $conditions[] = 'a.category_id = :category';
            $parameters['category'] = $criteria->categoryId;
        }
        if ($criteria->skinType !== null) {
            $conditions[] = "a.target_skin_type IN (:skin, 'all')";
            $parameters['skin'] = $criteria->skinType->value;
        }
        if ($criteria->budgetRange !== null) {
            $conditions[] = 'a.budget_range = :budget';
            $parameters['budget'] = $criteria->budgetRange->value;
        }
        $where = ' WHERE ' . implode(' AND ', $conditions);

        $total = (int) $this->database->fetchOne('SELECT COUNT(*) AS n FROM articles a' . $where, $parameters)['n'];
        $rows = $this->database->fetchAll(
            self::SELECT . $where . self::NEWEST_FIRST . ' LIMIT :limit OFFSET :offset',
            $parameters + [
                'limit' => $criteria->perPage,
                'offset' => ($criteria->page - 1) * $criteria->perPage,
            ],
        );

        return new ArticlePage($this->hydrateAll($rows), $total, $criteria->page, $criteria->perPage);
    }

    /** @return array<int, int> category id => number of published articles */
    public function countPublishedByCategory(): array
    {
        $counts = [];
        $rows = $this->database->fetchAll(
            "SELECT category_id, COUNT(*) AS n FROM articles WHERE status = 'published' GROUP BY category_id",
        );
        foreach ($rows as $row) {
            $counts[(int) $row['category_id']] = (int) $row['n'];
        }

        return $counts;
    }

    /**
     * @template T
     * @param callable(): T $work
     * @return T
     */
    public function transactional(callable $work): mixed
    {
        return $this->database->transactional($work);
    }

    /** @return array<string, scalar|null> */
    private function editableColumns(Article $article): array
    {
        return [
            'category' => $article->getCategory()?->getCategoryId(),
            'title' => $article->getTitle(),
            'excerpt' => $article->getExcerpt(),
            'content' => $article->getContent(),
            'status' => $article->getStatus()->value,
            'source' => $article->getSource(),
            'skin' => $article->getTargetSkinType()?->value,
            'budget' => $article->getBudgetRange()?->value,
            'cover' => $article->getCoverImage(),
            'alt' => $article->getImageAlt(),
            'published' => $article->getPublicationDate()?->format('Y-m-d H:i:s'),
            'updated' => $article->getUpdatedAt()->format('Y-m-d H:i:s'),
        ];
    }

    /**
     * @param list<array<string, mixed>> $rows
     * @return list<Article>
     */
    private function hydrateAll(array $rows): array
    {
        return array_map($this->hydrate(...), $rows);
    }

    /** @param array<string, mixed> $row */
    private function hydrate(array $row): Article
    {
        $categoryId = (int) $row['category_id'];
        $editorId = (int) $row['editor_id'];

        $this->categories[$categoryId] ??= new Category(
            $categoryId,
            $row['category_name'],
            $row['category_description'],
            $row['category_slug'],
            $row['category_cover'],
        );
        // The byline needs no e-mail address or password hash, so they are not loaded.
        $this->editors[$editorId] ??= new Editor(
            $editorId,
            $row['first_name'],
            $row['last_name'],
            '',
            '',
            $row['editor_name'],
            $row['specialization'],
            (string) $row['biography'],
            new DateTimeImmutable($row['registration_date']),
        );

        return new Article(
            articleId: (int) $row['article_id'],
            title: $row['title'],
            content: $row['content'],
            source: $row['source'],
            category: $this->categories[$categoryId],
            editor: $this->editors[$editorId],
            status: ArticleStatus::from($row['status']),
            targetSkinType: $row['target_skin_type'] === null ? null : SkinType::from($row['target_skin_type']),
            budgetRange: $row['budget_range'] === null ? null : BudgetRange::from($row['budget_range']),
            publicationDate: $row['publication_date'] === null ? null : new DateTimeImmutable($row['publication_date']),
            slug: $row['slug'],
            excerpt: $row['excerpt'],
            coverImage: $row['cover_image'],
            imageAlt: $row['image_alt'],
            featured: (bool) $row['is_featured'],
            createdAt: new DateTimeImmutable($row['created_at']),
            updatedAt: new DateTimeImmutable($row['updated_at']),
        );
    }
}
