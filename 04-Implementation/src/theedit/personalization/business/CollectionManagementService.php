<?php

declare(strict_types=1);

namespace theedit\personalization\business;

use theedit\content\data\IPublishedContent;
use theedit\content\domain\Article;
use theedit\personalization\data\CollectionRepository;
use theedit\personalization\data\SavedArticleRepository;
use theedit\personalization\domain\Collection;
use theedit\personalization\domain\SavedArticle;
use theedit\shared\business\AccessDeniedException;
use theedit\shared\business\AuthorizationService;
use theedit\shared\business\NotFoundException;
use theedit\shared\business\OperationRejectedException;
use theedit\shared\business\ValidationException;
use theedit\shared\data\ConstraintViolationException;

/** Personal collections and the articles saved in them, always for their owner only. */
class CollectionManagementService
{
    /** @var array<int, Article>|null published articles by id, loaded once per request */
    private ?array $publishedArticles = null;

    public function __construct(
        private readonly CollectionRepository $collectionRepository,
        private readonly SavedArticleRepository $savedArticleRepository,
        private readonly IPublishedContent $publishedContent,
        private readonly AuthorizationService $authorizationService,
    ) {
    }

    /** @return list<Collection> */
    public function getCollections(int $readerId): array
    {
        $this->authorizationService->requireReader($readerId);

        return array_map($this->withArticles(...), $this->collectionRepository->findByReader($readerId));
    }

    public function getCollection(int $readerId, int $collectionId): Collection
    {
        return $this->withArticles($this->requireOwnCollection($readerId, $collectionId));
    }

    public function createCollection(int $readerId, string $name, string $description = ''): Collection
    {
        $this->authorizationService->requireReader($readerId);
        [$name, $description] = $this->requireValidTexts($name, $description);

        return $this->store(new Collection(null, $readerId, $name, $description));
    }

    public function updateCollection(int $readerId, int $collectionId, string $name, string $description): void
    {
        $collection = $this->requireOwnCollection($readerId, $collectionId);
        $collection->rename(...$this->requireValidTexts($name, $description));
        $this->store($collection);
    }

    public function deleteCollection(int $readerId, int $collectionId): void
    {
        $this->requireOwnCollection($readerId, $collectionId);
        $this->collectionRepository->delete($collectionId);
    }

    public function saveArticle(int $readerId, int $collectionId, int $articleId): void
    {
        $this->requireOwnCollection($readerId, $collectionId);
        $article = $this->publishedArticles()[$articleId]
            ?? throw new NotFoundException('Only published articles can be saved.');
        if ($this->savedArticleRepository->exists($collectionId, $articleId)) {
            throw new OperationRejectedException('This article is already in the collection.');
        }

        try {
            $this->savedArticleRepository->save(new SavedArticle(null, $collectionId, $article));
        } catch (ConstraintViolationException) {
            throw new OperationRejectedException('This article is already in the collection.');
        }
    }

    public function removeSavedArticle(int $readerId, int $collectionId, int $articleId): void
    {
        $this->requireOwnCollection($readerId, $collectionId);
        if (!$this->savedArticleRepository->exists($collectionId, $articleId)) {
            throw new NotFoundException('This article is not in the collection.');
        }
        $this->savedArticleRepository->delete($collectionId, $articleId);
    }

    /** @return list<SavedArticle> each saved article once, last saved first */
    public function getSavedArticles(int $readerId): array
    {
        $saved = [];
        foreach ($this->getCollections($readerId) as $collection) {
            foreach ($collection->getSavedArticles() as $item) {
                $articleId = $item->getArticle()->getArticleId();
                if (!isset($saved[$articleId]) || $saved[$articleId]->getSavedDate() < $item->getSavedDate()) {
                    $saved[$articleId] = $item;
                }
            }
        }
        usort($saved, static fn (SavedArticle $a, SavedArticle $b): int => $b->getSavedDate() <=> $a->getSavedDate());

        return $saved;
    }

    private function validateOwnership(int $readerId, Collection $collection): bool
    {
        return $collection->isOwnedBy($readerId);
    }

    private function requireOwnCollection(int $readerId, int $collectionId): Collection
    {
        $this->authorizationService->requireReader($readerId);
        $collection = $this->collectionRepository->findById($collectionId)
            ?? throw new NotFoundException('This collection does not exist.');
        if (!$this->validateOwnership($readerId, $collection)) {
            throw new AccessDeniedException('This collection belongs to another reader.');
        }

        return $collection;
    }

    /** Leaves out saved articles that are no longer published. */
    private function withArticles(Collection $collection): Collection
    {
        $saved = [];
        $links = $this->savedArticleRepository->findByCollection((int) $collection->getCollectionId());
        foreach ($links as $articleId => $link) {
            $article = $this->publishedArticles()[$articleId] ?? null;
            if ($article !== null) {
                $saved[] = new SavedArticle(
                    $link['id'],
                    (int) $collection->getCollectionId(),
                    $article,
                    $link['savedDate'],
                );
            }
        }

        return $collection->withSavedArticles($saved);
    }

    /** @return array<int, Article> */
    private function publishedArticles(): array
    {
        if ($this->publishedArticles === null) {
            $this->publishedArticles = [];
            foreach ($this->publishedContent->getPublishedArticles() as $article) {
                $this->publishedArticles[(int) $article->getArticleId()] = $article;
            }
        }

        return $this->publishedArticles;
    }

    /** @return array{string, string} */
    private function requireValidTexts(string $name, string $description): array
    {
        $name = trim($name);
        $description = trim($description);
        $errors = [];
        if (mb_strlen($name) < 2 || mb_strlen($name) > 80) {
            $errors['name'] = 'Give the collection a name of 2 to 80 characters.';
        }
        if (mb_strlen($description) > 300) {
            $errors['description'] = 'Keep the description under 300 characters.';
        }
        if ($errors !== []) {
            throw new ValidationException($errors);
        }

        return [$name, $description];
    }

    private function store(Collection $collection): Collection
    {
        try {
            return $this->collectionRepository->save($collection);
        } catch (ConstraintViolationException) {
            throw new ValidationException(['name' => 'You already have a collection with this name.']);
        }
    }
}
