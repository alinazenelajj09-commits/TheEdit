<?php

declare(strict_types=1);

namespace theedit\content\presentation;

use theedit\content\business\ContentDiscoveryService;
use theedit\content\domain\Article;
use theedit\content\domain\ArticleCriteria;
use theedit\content\domain\Category;
use theedit\shared\domain\BudgetRange;
use theedit\shared\domain\SkinType;
use theedit\shared\presentation\ArticleContentRenderer;
use theedit\shared\presentation\Request;
use theedit\shared\presentation\Response;
use theedit\shared\presentation\View;

/** Browsing, searching, filtering and reading published articles. */
class ContentDiscoveryUI
{
    private const PER_PAGE = 12;

    public function __construct(
        private readonly ContentDiscoveryService $contentDiscoveryService,
        private readonly ArticleContentRenderer $contentRenderer,
        private readonly View $view,
    ) {
    }

    public function displayArticles(Request $request): Response
    {
        return $this->results($request, 'discover');
    }

    public function searchArticles(Request $request): Response
    {
        return $this->results($request, 'search');
    }

    public function filterByCategory(Request $request, string $slug): Response
    {
        return $this->results($request, 'category', $this->contentDiscoveryService->getCategoryBySlug($slug));
    }

    public function viewArticle(Request $request, string $slug): Response
    {
        $article = $this->contentDiscoveryService->getArticleBySlug($slug);

        return $this->view->page('content/article', [
            'title' => $article->getTitle(),
            'description' => $article->getExcerpt(),
            'article' => $article,
            'body' => $this->contentRenderer->render($article->getContent()),
            'related' => $this->contentDiscoveryService->getRelatedArticles($article),
            'isPreview' => false,
        ]);
    }

    /** The live suggestions of the search overlay. */
    public function suggestArticles(Request $request): Response
    {
        $keyword = mb_substr($request->queryText('q'), 0, 80);
        if (mb_strlen($keyword) < 2) {
            return Response::json(['total' => 0, 'articles' => []]);
        }
        $page = $this->contentDiscoveryService->discover(new ArticleCriteria(keyword: $keyword, perPage: 5));

        return Response::json([
            'total' => $page->total,
            'articles' => array_map(fn (Article $article): array => [
                'title' => $article->getTitle(),
                'category' => $article->getCategory()?->getName(),
                'url' => $this->view->url('/article/' . $article->getSlug()),
            ], $page->articles),
        ]);
    }

    public function showAbout(Request $request): Response
    {
        return $this->view->page('content/about', ['title' => 'About The Edit']);
    }

    public function showPrivacy(Request $request): Response
    {
        return $this->view->page('content/privacy', ['title' => 'Privacy']);
    }

    private function results(Request $request, string $mode, ?Category $category = null): Response
    {
        $categories = $this->contentDiscoveryService->getCategories();
        if ($category === null) {
            foreach ($categories as $candidate) {
                $category = $candidate->getSlug() === $request->queryText('category') ? $candidate : $category;
            }
        }
        $keyword = mb_substr($request->queryText('q'), 0, 80);
        $skinType = SkinType::tryFrom($request->queryText('skin'));
        $skinType = $skinType === SkinType::All ? null : $skinType;
        $budget = BudgetRange::tryFrom($request->queryText('budget'));

        $criteria = new ArticleCriteria(
            $keyword,
            $category?->getCategoryId(),
            $skinType,
            $budget,
            max(1, min(10_000, $request->queryNumber('page') ?? 1)),
            self::PER_PAGE,
        );
        $page = $this->contentDiscoveryService->discover($criteria);

        $filters = array_filter([
            'q' => $keyword,
            'category' => $mode === 'category' ? '' : (string) $category?->getSlug(),
            'skin' => (string) $skinType?->value,
            'budget' => (string) $budget?->value,
        ], static fn (string $value): bool => $value !== '');

        return $this->view->page('content/results', [
            'title' => match ($mode) {
                'category' => $category?->getName(),
                'search' => 'Search',
                default => 'Discover',
            },
            'mode' => $mode,
            'category' => $category,
            'categories' => $categories,
            'page' => $page,
            'keyword' => $keyword,
            'skinType' => $skinType,
            'budget' => $budget,
            'filters' => $filters,
            'path' => $request->path,
        ]);
    }
}
