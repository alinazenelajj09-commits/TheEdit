<?php

declare(strict_types=1);

namespace theedit\shared\configuration;

use theedit\content\presentation\ArticleManagementUI;
use theedit\content\presentation\ContentDiscoveryUI;
use theedit\personalization\business\RecommendationExplainer;
use theedit\personalization\domain\Reader;
use theedit\personalization\domain\SavedArticle;
use theedit\personalization\presentation\PersonalCollectionsUI;
use theedit\personalization\presentation\PreferenceSettingsUI;
use theedit\personalization\presentation\RecommendationsUI;
use theedit\shared\business\AccessDeniedException;
use theedit\shared\business\ApplicationException;
use theedit\shared\business\AuthenticationRequiredException;
use theedit\shared\business\NotFoundException;
use theedit\shared\business\ValidationException;
use theedit\shared\data\DatabaseUnavailableException;
use theedit\shared\presentation\ArticleContentRenderer;
use theedit\shared\presentation\AuthenticationUI;
use theedit\shared\presentation\CsrfGuard;
use theedit\shared\presentation\HomeUI;
use theedit\shared\presentation\ImageRenderer;
use theedit\shared\presentation\Request;
use theedit\shared\presentation\Response;
use theedit\shared\presentation\Router;
use theedit\shared\presentation\View;
use Throwable;

/** Connects a request with the UI class that answers it and turns failures into pages. */
final class Application
{
    public function __construct(
        private readonly AppConfiguration $configuration,
        private readonly ComponentFactory $components,
    ) {
    }

    public function handle(Request $request): Response
    {
        $csrf = new CsrfGuard($this->components->session());
        $images = new ImageRenderer($this->configuration->rootDirectory . '/public/assets/images', $request->baseUrl);
        $view = $this->createView($request, $csrf, $images);

        try {
            if ($request->bodyTooLarge) {
                throw new ValidationException(['upload' => 'The files you sent are too large.']);
            }
            $csrf->check($request);
            if ($request->method === 'POST' && $request->path === '/setup') {
                return $this->install($request, $view);
            }

            return $this->createRouter($view, $images)->dispatch($request);
        } catch (Throwable $exception) {
            return $this->explain($exception, $request, $view);
        }
    }

    private function createRouter(View $view, ImageRenderer $images): Router
    {
        $c = $this->components;
        $renderer = new ArticleContentRenderer($images);
        $explainer = new RecommendationExplainer();
        $router = new Router();

        $home = new HomeUI(
            $c->contentDiscoveryService(),
            $c->recommendationEngine(),
            $c->preferenceManagementService(),
            $explainer,
            $c->authenticationService(),
            $view,
        );
        $router->get('/', $home->displayHome(...));

        $discovery = new ContentDiscoveryUI($c->contentDiscoveryService(), $renderer, $view);
        $router->get('/discover', $discovery->displayArticles(...));
        $router->get('/search', $discovery->searchArticles(...));
        $router->get('/api/search', $discovery->suggestArticles(...));
        $router->get('/category/{slug}', $discovery->filterByCategory(...));
        $router->get('/article/{slug}', $discovery->viewArticle(...));
        $router->get('/about', $discovery->showAbout(...));
        $router->get('/privacy', $discovery->showPrivacy(...));

        $authentication = new AuthenticationUI($c->authenticationService(), $c->authorizationService(), $view);
        $router->get('/login', $authentication->showLogin(...));
        $router->post('/login', $authentication->login(...));
        $router->get('/register', $authentication->showRegistration(...));
        $router->post('/register', $authentication->register(...));
        $router->post('/logout', $authentication->logout(...));
        $router->get('/account', $authentication->showAccount(...));
        $router->post('/account', $authentication->updateAccount(...));
        $router->post('/account/password', $authentication->changePassword(...));

        $preferences = new PreferenceSettingsUI(
            $c->preferenceManagementService(),
            $c->contentDiscoveryService(),
            $c->authorizationService(),
            $view,
        );
        $router->get('/onboarding', $preferences->showOnboarding(...));
        $router->post('/onboarding', $preferences->finishOnboarding(...));
        $router->get('/onboarding/ready', $preferences->showReady(...));
        $router->get('/preferences', $preferences->displayPreferences(...));
        $router->post('/preferences', $preferences->savePreferences(...));

        $recommendations = new RecommendationsUI(
            $c->recommendationEngine(),
            $c->preferenceManagementService(),
            $explainer,
            $c->authorizationService(),
            $view,
        );
        $router->get('/for-you', $recommendations->requestRecommendations(...));

        $collections = new PersonalCollectionsUI(
            $c->collectionManagementService(),
            $c->preferenceManagementService(),
            $c->contentDiscoveryService(),
            $c->authorizationService(),
            $view,
        );
        $router->get('/profile', $collections->showProfile(...));
        $router->get('/collections', $collections->displayCollections(...));
        $router->post('/collections', $collections->createCollection(...));
        $router->get('/collections/{id}', $collections->showCollection(...));
        $router->post('/collections/{id}', $collections->updateCollection(...));
        $router->post('/collections/{id}/delete', $collections->deleteCollection(...));
        $router->post('/collections/{id}/remove', $collections->removeSavedArticle(...));
        $router->get('/saved', $collections->displaySavedArticles(...));
        $router->get('/save/{id}', $collections->chooseCollection(...));
        $router->post('/save/{id}', $collections->saveArticle(...));

        $management = new ArticleManagementUI(
            $c->contentManagementFacade(),
            $c->coverImageService(),
            $c->contentDiscoveryService(),
            $renderer,
            $images,
            $view,
        );
        $router->get('/editor', $management->showDashboard(...));
        $router->get('/editor/articles', $management->displayArticles(...));
        $router->get('/editor/articles/new', $management->showCreateForm(...));
        $router->post('/editor/articles/new', $management->createArticle(...));
        $router->get('/editor/articles/{id}/edit', $management->showEditForm(...));
        $router->post('/editor/articles/{id}/edit', $management->updateArticle(...));
        $router->get('/editor/articles/{id}/preview', $management->previewArticle(...));
        $router->get('/editor/articles/{id}/validate', $management->reviewArticle(...));
        $router->post('/editor/articles/{id}/publish', $management->publishArticle(...));
        $router->post('/editor/articles/{id}/unpublish', $management->unpublishArticle(...));
        $router->post('/editor/articles/{id}/delete', $management->deleteArticle(...));
        $router->get('/editor/publication', $management->showPublication(...));
        $router->get('/editor/categories', $management->showCategories(...));
        $router->get('/media/{name}', $management->showCoverImage(...));

        return $router;
    }

    private function createView(Request $request, CsrfGuard $csrf, ImageRenderer $images): View
    {
        $c = $this->components;
        $categories = null;
        $savedIds = null;

        return new View(
            $this->configuration->rootDirectory . '/views',
            $this->configuration->rootDirectory . '/public',
            $request->baseUrl,
            $request->path,
            $csrf,
            $c->session(),
            $images,
            static function () use ($c, &$categories): array {
                return $categories ??= $c->contentDiscoveryService()->getCategories();
            },
            static fn () => $c->authenticationService()->currentUser(),
            static function () use ($c, &$savedIds): array {
                $user = $c->authenticationService()->currentUser();

                return $savedIds ??= $user instanceof Reader ? array_map(
                    static fn (SavedArticle $saved): int => (int) $saved->getArticle()->getArticleId(),
                    $c->collectionManagementService()->getSavedArticles((int) $user->getUserId()),
                ) : [];
            },
        );
    }

    private function explain(Throwable $exception, Request $request, View $view): Response
    {
        if ($exception instanceof AuthenticationRequiredException && !$request->wantsJson) {
            $return = $request->method === 'GET' ? '?return=' . rawurlencode($request->path) : '';

            return Response::redirect($view->url('/login' . $return));
        }
        if ($exception instanceof DatabaseUnavailableException) {
            return $this->offerSetup($exception, $request, $view);
        }

        [$status, $heading, $message] = match (true) {
            $exception instanceof AuthenticationRequiredException => [401, 'Please sign in', $exception->getMessage()],
            $exception instanceof AccessDeniedException => [403, 'This page is private', $exception->getMessage()],
            $exception instanceof NotFoundException => [404, 'We could not find that page', $exception->getMessage()],
            $exception instanceof ApplicationException => [422, 'That did not work', $exception->getMessage()],
            default => [500, 'Something went wrong', 'The page could not be prepared. Please try again in a moment.'],
        };
        if ($status === 500) {
            $this->log($exception);
        }
        if ($request->wantsJson) {
            return Response::json(['message' => $message], $status);
        }

        try {
            return $view->page(
                'errors/error',
                ['title' => $heading, 'heading' => $heading, 'message' => $message, 'status' => $status],
                'site',
                $status,
            );
        } catch (Throwable $nested) {
            // The site header reads the database too, so fall back to a page without it.
            $this->log($nested);

            return $view->page(
                'errors/error',
                ['title' => $heading, 'heading' => $heading, 'message' => $message, 'status' => $status],
                'plain',
                $status,
            );
        }
    }

    /** On the developer's own computer, a missing database can be created with one click. */
    private function offerSetup(Throwable $exception, Request $request, View $view): Response
    {
        $this->log($exception);
        $canInstall = $this->configuration->isLocal() && $request->isLocal;

        return $this->setupPage($view, $canInstall);
    }

    /** Handles POST /setup. The installer itself refuses a database that already has users. */
    private function install(Request $request, View $view): Response
    {
        if (!$this->configuration->isLocal() || !$request->isLocal) {
            throw new NotFoundException('This page does not exist.');
        }
        try {
            (new DatabaseInstaller($this->configuration))->install();
        } catch (Throwable $exception) {
            $this->log($exception);

            return $this->setupPage($view, true, $exception instanceof ApplicationException
                ? $exception->getMessage()
                : 'MySQL did not answer. Check that MySQL is started in XAMPP and that the user name and password in .env are correct.');
        }
        $view->flash('The database is ready. Welcome to The Edit.');

        return Response::redirect($view->url('/'));
    }

    private function setupPage(View $view, bool $canInstall, ?string $error = null): Response
    {
        return $view->page('errors/setup', [
            'title' => 'THE EDIT',
            'canInstall' => $canInstall,
            'error' => $error,
            'databaseName' => $this->configuration->get('DB_NAME', 'the_edit'),
        ], 'plain', 503);
    }

    private function log(Throwable $exception): void
    {
        $line = '';
        for ($current = $exception; $current !== null; $current = $current->getPrevious()) {
            $line .= sprintf(
                "[%s] %s: %s in %s:%d\n",
                date('Y-m-d H:i:s'),
                $current::class,
                $current->getMessage(),
                $current->getFile(),
                $current->getLine(),
            );
        }
        @file_put_contents(
            $this->configuration->rootDirectory . '/storage/logs/application.log',
            $line,
            FILE_APPEND | LOCK_EX,
        );
    }
}
