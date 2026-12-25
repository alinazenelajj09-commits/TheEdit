<?php

declare(strict_types=1);

namespace theedit\personalization\presentation;

use theedit\content\business\ContentDiscoveryService;
use theedit\personalization\business\CollectionManagementService;
use theedit\personalization\business\PreferenceManagementService;
use theedit\personalization\domain\Collection;
use theedit\shared\business\ApplicationException;
use theedit\shared\business\AuthorizationService;
use theedit\shared\business\NotFoundException;
use theedit\shared\business\OperationRejectedException;
use theedit\shared\business\ValidationException;
use theedit\shared\presentation\Request;
use theedit\shared\presentation\Response;
use theedit\shared\presentation\View;

/** Collections, saved articles and the reader's profile page. */
class PersonalCollectionsUI
{
    public function __construct(
        private readonly CollectionManagementService $collectionManagementService,
        private readonly PreferenceManagementService $preferenceManagementService,
        private readonly ContentDiscoveryService $contentDiscoveryService,
        private readonly AuthorizationService $authorizationService,
        private readonly View $view,
    ) {
    }

    public function showProfile(Request $request): Response
    {
        $reader = $this->authorizationService->requireReader();
        $readerId = (int) $reader->getUserId();

        return $this->view->page('personalization/profile', [
            'title' => $reader->getDisplayName(),
            'reader' => $reader,
            'preferences' => $this->preferenceManagementService->getPreferences($readerId),
            'collections' => $this->collectionManagementService->getCollections($readerId),
            'saved' => $this->collectionManagementService->getSavedArticles($readerId),
        ]);
    }

    public function displayCollections(Request $request): Response
    {
        return $this->collectionsPage([], []);
    }

    public function createCollection(Request $request): Response
    {
        try {
            $collection = $this->collectionManagementService->createCollection(
                $this->readerId(),
                $request->text('name'),
                $request->text('description'),
            );
        } catch (ValidationException $exception) {
            return $this->collectionsPage($request->form, $exception->getErrors(), 422);
        }
        $this->view->flash('Your collection is ready.');

        return Response::redirect($this->view->url('/collections/' . $collection->getCollectionId()));
    }

    public function showCollection(Request $request, int $id): Response
    {
        return $this->collectionPage($this->collectionManagementService->getCollection($this->readerId(), $id), []);
    }

    public function updateCollection(Request $request, int $id): Response
    {
        try {
            $this->collectionManagementService->updateCollection(
                $this->readerId(),
                $id,
                $request->text('name'),
                $request->text('description'),
            );
        } catch (ValidationException $exception) {
            return $this->collectionPage(
                $this->collectionManagementService->getCollection($this->readerId(), $id),
                $exception->getErrors(),
                422,
            );
        }
        $this->view->flash('The collection is updated.');

        return Response::redirect($this->view->url('/collections/' . $id));
    }

    public function deleteCollection(Request $request, int $id): Response
    {
        $this->collectionManagementService->deleteCollection($this->readerId(), $id);
        $this->view->flash('The collection is deleted. The articles are still in The Edit.');

        return Response::redirect($this->view->url('/collections'));
    }

    public function removeSavedArticle(Request $request, int $id): Response
    {
        $this->collectionManagementService->removeSavedArticle(
            $this->readerId(),
            $id,
            $request->number('article_id') ?? 0,
        );
        $this->view->flash('Removed from this collection.');

        return Response::redirect($this->view->url('/collections/' . $id));
    }

    public function displaySavedArticles(Request $request): Response
    {
        return $this->view->page('personalization/saved', [
            'title' => 'Saved articles',
            'saved' => $this->collectionManagementService->getSavedArticles($this->readerId()),
        ]);
    }

    /** "Save to collection": a page of its own, or data for the dialog. */
    public function chooseCollection(Request $request, int $id): Response
    {
        $collections = $this->collectionManagementService->getCollections($this->readerId());
        $article = $this->contentDiscoveryService->getArticleDetails($id);
        if ($request->wantsJson) {
            return Response::json([
                'article' => $article->getTitle(),
                'collections' => array_map(static fn (Collection $collection): array => [
                    'id' => $collection->getCollectionId(),
                    'name' => $collection->getName(),
                    'count' => $collection->count(),
                    'contains' => $collection->contains($id),
                ], $collections),
            ]);
        }

        return $this->view->page('personalization/save', [
            'title' => 'Save to collection',
            'article' => $article,
            'collections' => $collections,
        ]);
    }

    public function saveArticle(Request $request, int $id): Response
    {
        $readerId = $this->readerId();
        try {
            // A missing article is reported before a new collection is created for it.
            $article = $this->contentDiscoveryService->getArticleDetails($id);
            $collectionId = $request->number('collection_id') ?? (int) $this->collectionManagementService
                ->createCollection($readerId, $request->text('name'))
                ->getCollectionId();
            $this->collectionManagementService->saveArticle($readerId, $collectionId, $id);
            $collection = $this->collectionManagementService->getCollection($readerId, $collectionId);
            $message = 'Saved to ' . $collection->getName() . '.';
        } catch (ValidationException | OperationRejectedException | NotFoundException $exception) {
            return $this->savingFailed($request, $id, $exception);
        }
        if ($request->wantsJson) {
            return Response::json(['message' => $message]);
        }
        $this->view->flash($message);

        return Response::redirect($this->view->url('/article/' . $article->getSlug()));
    }

    private function savingFailed(Request $request, int $articleId, ApplicationException $exception): Response
    {
        if ($request->wantsJson) {
            return Response::json(['message' => $exception->getMessage()], 422);
        }
        if ($exception instanceof NotFoundException) {
            throw $exception;
        }
        $this->view->flash($exception->getMessage());

        return Response::redirect($this->view->url('/save/' . $articleId));
    }

    private function readerId(): int
    {
        return (int) $this->authorizationService->requireReader()->getUserId();
    }

    /**
     * @param array<string, mixed> $values
     * @param array<string, string> $errors
     */
    private function collectionsPage(array $values, array $errors, int $status = 200): Response
    {
        return $this->view->page('personalization/collections', [
            'title' => 'Your collections',
            'collections' => $this->collectionManagementService->getCollections($this->readerId()),
            'values' => array_filter($values, 'is_string'),
            'errors' => $errors,
        ], 'site', $status);
    }

    /** @param array<string, string> $errors */
    private function collectionPage(Collection $collection, array $errors, int $status = 200): Response
    {
        return $this->view->page('personalization/collection', [
            'title' => $collection->getName(),
            'collection' => $collection,
            'errors' => $errors,
        ], 'site', $status);
    }
}
