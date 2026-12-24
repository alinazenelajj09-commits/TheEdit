<?php

declare(strict_types=1);

namespace theedit\content\presentation;

use theedit\content\business\ContentManagementFacade;
use theedit\content\business\ContentDiscoveryService;
use theedit\content\business\CoverImageService;
use theedit\content\domain\Article;
use theedit\content\domain\ArticleStatus;
use theedit\content\domain\Category;
use theedit\shared\business\NotFoundException;
use theedit\shared\business\OperationRejectedException;
use theedit\shared\business\ValidationException;
use theedit\shared\domain\BudgetRange;
use theedit\shared\domain\SkinType;
use theedit\shared\presentation\ArticleContentRenderer;
use theedit\shared\presentation\ImageRenderer;
use theedit\shared\presentation\Request;
use theedit\shared\presentation\Response;
use theedit\shared\presentation\View;

/**
 * The editorial dashboard. In the Facade pattern this class is the client: all
 * editorial operations go through ContentManagementFacade.
 */
class ArticleManagementUI
{
    public function __construct(
        private readonly ContentManagementFacade $facade,
        private readonly CoverImageService $coverImageService,
        private readonly ContentDiscoveryService $contentDiscoveryService,
        private readonly ArticleContentRenderer $contentRenderer,
        private readonly ImageRenderer $images,
        private readonly View $view,
    ) {
    }

    public function showDashboard(Request $request): Response
    {
        return $this->page('editor/dashboard', [
            'title' => 'Overview',
            'editor' => $this->facade->getCurrentEditor(),
            'statistics' => $this->facade->getStatistics(),
            'recent' => array_slice($this->facade->getAllArticles(), 0, 6),
        ]);
    }

    public function displayArticles(Request $request): Response
    {
        $articles = $this->facade->getAllArticles();
        $status = ArticleStatus::tryFrom($request->queryText('status'));
        $keyword = mb_strtolower(mb_substr($request->queryText('q'), 0, 80));

        return $this->page('editor/articles', [
            'title' => 'Articles',
            'articles' => array_values(array_filter($articles, static fn (Article $article): bool
                => ($status === null || $article->getStatus() === $status)
                && ($keyword === '' || str_contains(mb_strtolower($article->getTitle()), $keyword)))),
            'status' => $status,
            'keyword' => $request->queryText('q'),
        ]);
    }

    public function showPublication(Request $request): Response
    {
        return $this->page('editor/publication', [
            'title' => 'Publication',
            'articles' => $this->facade->getAllArticles(),
        ]);
    }

    public function showCategories(Request $request): Response
    {
        return $this->page('editor/categories', [
            'title' => 'Categories',
            'categories' => $this->facade->getCategories(),
            'counts' => $this->contentDiscoveryService->countByCategory(),
        ]);
    }

    public function showCreateForm(Request $request): Response
    {
        $this->facade->getCurrentEditor();

        return $this->form(null, ['source' => 'THE EDIT Editorial Team'], []);
    }

    public function createArticle(Request $request): Response
    {
        $this->facade->getCurrentEditor();
        try {
            $article = $this->facade->createArticle($this->readArticle($request, null));
        } catch (ValidationException $exception) {
            return $this->form(null, $request->form, $exception->getErrors(), 422);
        }

        return $this->afterSaving($request, $article, 'The draft is saved.');
    }

    public function showEditForm(Request $request, int $id): Response
    {
        $article = $this->facade->getArticle($id);

        return $this->form($article, self::valuesOf($article), []);
    }

    public function updateArticle(Request $request, int $id): Response
    {
        $stored = $this->facade->getArticle($id);
        try {
            $article = $this->facade->updateArticle($this->readArticle($request, $stored));
        } catch (ValidationException $exception) {
            return $this->form($stored, $request->form, $exception->getErrors(), 422);
        }

        return $this->afterSaving($request, $article, 'Your changes are saved.');
    }

    public function previewArticle(Request $request, int $id): Response
    {
        $article = $this->facade->getArticle($id);

        return $this->view->page('content/article', [
            'title' => 'Preview: ' . $article->getTitle(),
            'article' => $article,
            'body' => $this->contentRenderer->render($article->getContent()),
            'related' => [],
            'isPreview' => true,
        ]);
    }

    public function reviewArticle(Request $request, int $id): Response
    {
        return $this->page('editor/validation', [
            'title' => 'Validation',
            'article' => $this->facade->getArticle($id),
            'checks' => $this->facade->reviewArticle($id),
        ]);
    }

    public function publishArticle(Request $request, int $id): Response
    {
        try {
            $this->facade->publishArticle($id);
            $this->view->flash('The article is published.');
        } catch (ValidationException) {
            $this->view->flash('The article was not published. Its previous status is unchanged.');

            return Response::redirect($this->view->url("/editor/articles/$id/validate"));
        } catch (OperationRejectedException $exception) {
            $this->view->flash($exception->getMessage());
        }

        return $this->backToList($request);
    }

    public function unpublishArticle(Request $request, int $id): Response
    {
        return $this->perform($request, fn () => $this->facade->unpublishArticle($id), 'The article is no longer public.');
    }

    public function deleteArticle(Request $request, int $id): Response
    {
        return $this->perform($request, fn () => $this->facade->deleteArticle($id), 'The article is deleted.');
    }

    public function showCoverImage(Request $request, string $name): Response
    {
        $image = $this->coverImageService->find($name)
            ?? throw new NotFoundException('This image does not exist.');

        return Response::image($image['path'], $image['mimeType']);
    }

    private function perform(Request $request, \Closure $operation, string $message): Response
    {
        try {
            $operation();
            $this->view->flash($message);
        } catch (OperationRejectedException $exception) {
            $this->view->flash($exception->getMessage());
        }

        return $this->backToList($request);
    }

    private function backToList(Request $request): Response
    {
        return Response::redirect($this->view->url(
            $request->text('from') === 'publication' ? '/editor/publication' : '/editor/articles',
        ));
    }

    private function afterSaving(Request $request, Article $article, string $message): Response
    {
        if ($request->text('action') === 'publish' && !$article->isPublished()) {
            return $this->publishArticle($request, (int) $article->getArticleId());
        }
        $this->view->flash($message);

        return Response::redirect($this->view->url('/editor/articles/' . $article->getArticleId() . '/edit'));
    }

    /** Builds the article that the facade will validate; identity and status come from storage. */
    private function readArticle(Request $request, ?Article $stored): Article
    {
        $errors = [];
        $skinType = SkinType::tryFrom($request->text('target_skin_type'));
        if ($skinType === null && $request->text('target_skin_type') !== '') {
            $errors['target_skin_type'] = 'Choose one of the listed skin types.';
        }
        $budget = BudgetRange::tryFrom($request->text('budget_range'));
        if ($budget === null && $request->text('budget_range') !== '') {
            $errors['budget_range'] = 'Choose one of the listed budgets.';
        }
        if ($errors !== []) {
            throw new ValidationException($errors);
        }

        return new Article(
            articleId: $stored?->getArticleId(),
            title: trim($request->text('title')),
            content: trim(str_replace("\r\n", "\n", $request->text('content'))),
            source: trim($request->text('source')),
            category: $this->findCategory($request->number('category_id')),
            status: $stored?->getStatus() ?? ArticleStatus::Draft,
            targetSkinType: $skinType,
            budgetRange: $budget,
            excerpt: trim($request->text('excerpt')),
            coverImage: $this->readCoverImage($request, $stored),
            imageAlt: trim($request->text('image_alt')),
        );
    }

    private function readCoverImage(Request $request, ?Article $stored): ?string
    {
        $upload = $request->files['cover_upload'] ?? null;
        $error = $upload['error'] ?? UPLOAD_ERR_NO_FILE;
        if ($error === UPLOAD_ERR_OK && is_string($upload['tmp_name'])) {
            return $this->coverImageService->accept($upload['tmp_name']);
        }
        if ($error !== UPLOAD_ERR_NO_FILE) {
            throw new ValidationException(['cover_image' => 'The image could not be uploaded. Use a file smaller than 5 MB.']);
        }

        $chosen = $request->text('cover_image');
        if ($chosen === '') {
            return null;
        }
        if ($chosen === $stored?->getCoverImage() || $this->images->isInLibrary($chosen)) {
            return $chosen;
        }
        throw new ValidationException(['cover_image' => 'Choose an image from the library or upload one.']);
    }

    private function findCategory(?int $categoryId): ?Category
    {
        foreach ($this->facade->getCategories() as $category) {
            if ($category->getCategoryId() === $categoryId) {
                return $category;
            }
        }

        return null;
    }

    /** @return array<string, string> */
    private static function valuesOf(Article $article): array
    {
        return [
            'title' => $article->getTitle(),
            'excerpt' => $article->getExcerpt(),
            'content' => $article->getContent(),
            'source' => $article->getSource(),
            'category_id' => (string) $article->getCategory()?->getCategoryId(),
            'target_skin_type' => (string) $article->getTargetSkinType()?->value,
            'budget_range' => (string) $article->getBudgetRange()?->value,
            'cover_image' => (string) $article->getCoverImage(),
            'image_alt' => $article->getImageAlt(),
        ];
    }

    /**
     * @param array<string, mixed> $values
     * @param array<string, string> $errors
     */
    private function form(?Article $article, array $values, array $errors, int $status = 200): Response
    {
        return $this->page('editor/form', [
            'title' => $article === null ? 'New article' : 'Edit article',
            'article' => $article,
            'values' => array_filter($values, 'is_string'),
            'errors' => $errors,
            'categories' => $this->facade->getCategories(),
            'library' => $this->images->library(),
        ], $status);
    }

    /** @param array<string, mixed> $data */
    private function page(string $template, array $data, int $status = 200): Response
    {
        return $this->view->page($template, $data, 'editor', $status);
    }
}
