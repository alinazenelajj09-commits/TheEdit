<?php

declare(strict_types=1);

namespace theedit\shared\configuration;

use theedit\content\business\ArticleManagementService;
use theedit\content\business\ContentDiscoveryService;
use theedit\content\business\ContentManagementFacade;
use theedit\content\business\ContentValidationService;
use theedit\content\business\CoverImageService;
use theedit\content\business\PublicationService;
use theedit\content\data\ArticleRepository;
use theedit\content\data\CategoryRepository;
use theedit\content\data\CoverImageStorage;
use theedit\personalization\business\CollectionManagementService;
use theedit\personalization\business\InterestBasedStrategy;
use theedit\personalization\business\PreferenceBasedStrategy;
use theedit\personalization\business\PreferenceManagementService;
use theedit\personalization\business\RecommendationEngine;
use theedit\personalization\business\RecommendationStrategy;
use theedit\personalization\data\CollectionRepository;
use theedit\personalization\data\PreferenceRepository;
use theedit\personalization\data\RecommendationRepository;
use theedit\personalization\data\SavedArticleRepository;
use theedit\shared\business\AuthenticationService;
use theedit\shared\business\AuthorizationService;
use theedit\shared\business\SessionStore;
use theedit\shared\data\Database;
use theedit\shared\data\UserRepository;

/**
 * Dependency injection without a framework: the one place where concrete
 * classes are chosen and passed to the constructors that need them.
 */
final class ComponentFactory
{
    /** @var array<string, object> */
    private array $components = [];

    public function __construct(
        private readonly AppConfiguration $configuration,
        private readonly SessionStore $session,
    ) {
    }

    public function database(): Database
    {
        return $this->once(Database::class, fn () => new Database(
            $this->configuration->get('DB_HOST', '127.0.0.1'),
            (int) $this->configuration->get('DB_PORT', '3306'),
            $this->configuration->get('DB_NAME', 'the_edit'),
            $this->configuration->get('DB_USER', 'root'),
            $this->configuration->get('DB_PASSWORD'),
        ));
    }

    public function session(): SessionStore
    {
        return $this->session;
    }

    public function userRepository(): UserRepository
    {
        return $this->once(UserRepository::class, fn () => new UserRepository($this->database()));
    }

    public function authenticationService(): AuthenticationService
    {
        return $this->once(
            AuthenticationService::class,
            fn () => new AuthenticationService($this->userRepository(), $this->session),
        );
    }

    public function authorizationService(): AuthorizationService
    {
        return $this->once(
            AuthorizationService::class,
            fn () => new AuthorizationService($this->authenticationService()),
        );
    }

    // -------------------------------------- Content Management & Discovery

    public function articleRepository(): ArticleRepository
    {
        return $this->once(ArticleRepository::class, fn () => new ArticleRepository($this->database()));
    }

    public function categoryRepository(): CategoryRepository
    {
        return $this->once(CategoryRepository::class, fn () => new CategoryRepository($this->database()));
    }

    public function contentManagementFacade(): ContentManagementFacade
    {
        return $this->once(ContentManagementFacade::class, fn () => new ContentManagementFacade(
            new ArticleManagementService($this->articleRepository(), $this->categoryRepository()),
            new ContentValidationService($this->categoryRepository()),
            new PublicationService($this->articleRepository()),
            $this->authorizationService(),
        ));
    }

    public function contentDiscoveryService(): ContentDiscoveryService
    {
        return $this->once(
            ContentDiscoveryService::class,
            fn () => new ContentDiscoveryService($this->articleRepository(), $this->categoryRepository()),
        );
    }

    public function coverImageService(): CoverImageService
    {
        return $this->once(CoverImageService::class, fn () => new CoverImageService(
            new CoverImageStorage($this->configuration->rootDirectory . '/storage/uploads'),
            $this->authorizationService(),
        ));
    }

    // ------------------------------------ Personalization & Recommendations

    public function preferenceRepository(): PreferenceRepository
    {
        return $this->once(PreferenceRepository::class, fn () => new PreferenceRepository($this->database()));
    }

    public function preferenceManagementService(): PreferenceManagementService
    {
        return $this->once(
            PreferenceManagementService::class,
            fn () => new PreferenceManagementService($this->preferenceRepository(), $this->authorizationService()),
        );
    }

    public function recommendationEngine(): RecommendationEngine
    {
        return $this->once(RecommendationEngine::class, function (): RecommendationEngine {
            $engine = new RecommendationEngine(
                $this->preferenceRepository(),
                $this->articleRepository(),
                new RecommendationRepository($this->database()),
                new PreferenceBasedStrategy(),
                $this->authorizationService(),
            );
            $configured = $this->findStrategy($this->configuration->get('RECOMMENDATION_STRATEGY', 'preference'));
            if ($configured !== null) {
                $engine->setStrategy($configured);
            } else {
                error_log('RECOMMENDATION_STRATEGY is not known; the default strategy stays active.');
            }

            return $engine;
        });
    }

    public function collectionManagementService(): CollectionManagementService
    {
        return $this->once(CollectionManagementService::class, fn () => new CollectionManagementService(
            new CollectionRepository($this->database()),
            new SavedArticleRepository($this->database()),
            $this->articleRepository(),
            $this->authorizationService(),
        ));
    }

    /** A new algorithm is added here and nowhere else. */
    private function findStrategy(string $name): ?RecommendationStrategy
    {
        return match ($name) {
            'preference' => new PreferenceBasedStrategy(),
            'interest' => new InterestBasedStrategy(),
            default => null,
        };
    }

    /**
     * @template T of object
     * @param class-string<T> $class
     * @param callable(): T $create
     * @return T
     */
    private function once(string $class, callable $create): object
    {
        /** @var T */
        return $this->components[$class] ??= $create();
    }
}
