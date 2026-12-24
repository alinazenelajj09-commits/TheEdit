<?php
/** @var \theedit\content\data\ArticlePage $page @var string $mode */
$heading = match ($mode) {
    'category' => $category->getName(),
    'search' => 'Search',
    default => 'Discover',
};
$intro = match ($mode) {
    'category' => $category->getDescription(),
    'search' => '',
    default => 'Every story we have published, newest first.',
};
$without = fn (string ...$names): string => $this->e(
    $this->url($path) . (($rest = array_diff_key($filters, array_flip($names))) === [] ? '' : '?' . http_build_query($rest)),
);
$active = array_filter([
    'q' => $keyword !== '' ? "“{$keyword}”" : null,
    'category' => $mode !== 'category' ? $category?->getName() : null,
    'skin' => $skinType?->label() !== null ? $skinType->label() . ' skin' : null,
    'budget' => $budget?->label(),
]);
?>
<section class="container results">
    <header class="results-head results-head-<?= $mode ?>">
        <div>
            <h1><?= $this->e($heading) ?></h1>
            <?php if ($intro !== ''): ?><p><?= $this->e($intro) ?></p><?php endif ?>
        </div>
        <?php if ($mode === 'category'): ?><div class="results-cover"><?= $this->picture($category->getCoverImage(), '', '(max-width: 800px) 100vw, 45vw', true) ?></div><?php endif ?>
    </header>

    <form class="filters" action="<?= $this->url($path) ?>" method="get" role="search" data-filters>
        <div class="filter-search">
            <label for="q">Search <?= $mode === 'category' ? 'in ' . $this->e($heading) : 'by title or keyword' ?></label>
            <input id="q" type="search" name="q" maxlength="80" value="<?= $this->e($keyword) ?>">
        </div>
        <?php if ($mode !== 'category'): ?>
        <div>
            <label for="category">Category</label>
            <select id="category" name="category">
                <option value="">All categories</option>
                <?php foreach ($categories as $option): ?>
                <option value="<?= $this->e($option->getSlug()) ?>"<?= $option->getCategoryId() === $category?->getCategoryId() ? ' selected' : '' ?>><?= $this->e($option->getName()) ?></option>
                <?php endforeach ?>
            </select>
        </div>
        <?php endif ?>
        <?php if ($mode !== 'category' || $category->getSlug() === 'skincare'): ?>
        <div>
            <label for="skin">Skin type</label>
            <select id="skin" name="skin">
                <option value="">Any skin type</option>
                <?php foreach (\theedit\shared\domain\SkinType::forReaders() as $option): ?>
                <option value="<?= $option->value ?>"<?= $option === $skinType ? ' selected' : '' ?>><?= $option->label() ?></option>
                <?php endforeach ?>
            </select>
        </div>
        <?php endif ?>
        <div>
            <label for="budget">Budget</label>
            <select id="budget" name="budget">
                <option value="">Any budget</option>
                <?php foreach (\theedit\shared\domain\BudgetRange::cases() as $option): ?>
                <option value="<?= $option->value ?>"<?= $option === $budget ? ' selected' : '' ?>><?= $option->label() ?></option>
                <?php endforeach ?>
            </select>
        </div>
        <button class="button" type="submit">Show articles</button>
    </form>

    <div class="results-status">
        <p role="status"><?= $page->total ?> <?= $page->total === 1 ? 'article' : 'articles' ?>, newest first</p>
        <?php if ($active !== []): ?>
        <ul class="chips" aria-label="Active filters">
            <?php foreach ($active as $name => $text): ?>
            <li><a href="<?= $without($name) ?>"><?= $this->e($text) ?><?= $this->icon('x') ?><span class="visually-hidden">Remove this filter</span></a></li>
            <?php endforeach ?>
            <li><a class="clear" href="<?= $this->url($path) ?>">Clear all</a></li>
        </ul>
        <?php endif ?>
    </div>

    <?php if ($page->articles === []): ?>
    <div class="empty-state">
        <h2>Nothing quite matches your search.</h2>
        <p>Try another keyword or explore a different category.</p>
        <a class="button" href="<?= $this->url('/discover') ?>">Explore all articles</a>
    </div>
    <?php else: ?>
    <div class="card-grid three" data-results>
        <?php foreach ($page->articles as $article): ?>
        <?= $this->partial('components/card', ['article' => $article, 'showExcerpt' => true, 'heading' => 'h2']) ?>
        <?php endforeach ?>
    </div>
    <?= $this->partial('components/pagination', ['page' => $page, 'filters' => $filters, 'path' => $path]) ?>
    <?php endif ?>
</section>
