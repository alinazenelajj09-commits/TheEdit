<?php
/** @var \theedit\content\data\ArticlePage $page @var array<string, string> $filters @var string $path */
if ($page->pageCount() < 2) {
    return;
}
$link = fn (int $number): string => $this->e($this->url($path) . '?' . http_build_query($filters + ['page' => $number]));
?>
<nav class="pagination" aria-label="Result pages">
    <?php if ($page->page > 1): ?><a href="<?= $link($page->page - 1) ?>" rel="prev"><?= $this->icon('arrow-left') ?>Newer</a><?php endif ?>
    <span>Page <?= $page->page ?> of <?= $page->pageCount() ?></span>
    <?php if ($page->page < $page->pageCount()): ?><a href="<?= $link($page->page + 1) ?>" rel="next">Older<?= $this->icon('arrow-right') ?></a><?php endif ?>
</nav>
