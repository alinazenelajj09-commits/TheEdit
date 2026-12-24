<?php
/** @var string $content */
$links = [
    '/editor' => ['layout-dashboard', 'Overview'],
    '/editor/articles' => ['file-text', 'Articles'],
    '/editor/publication' => ['send', 'Publication'],
    '/editor/categories' => ['folder', 'Categories'],
];
?>
<!DOCTYPE html>
<html lang="en">
<head>
<?= $this->partial('layouts/head', ['title' => $title]) ?>
</head>
<body class="desk" data-base="<?= $this->e($this->url('')) ?>">
<a class="skip-link" href="#main">Skip to content</a>
<aside class="desk-nav">
    <a class="wordmark" href="<?= $this->url('/') ?>">THE EDIT</a>
    <nav aria-label="Editorial">
        <?php foreach ($links as $path => [$icon, $label]):
            $isActive = $path === '/editor'
                ? $this->isCurrent($path)
                : str_starts_with($this->currentPath(), $path); ?>
        <a href="<?= $this->url($path) ?>"<?= $isActive ? ' aria-current="page"' : '' ?>><?= $this->icon($icon) ?><span><?= $label ?></span></a>
        <?php endforeach ?>
    </nav>
    <div class="desk-user">
        <p><?= $this->e($this->user()?->getPublicName()) ?></p>
        <form method="post" action="<?= $this->url('/logout') ?>"><?= $this->csrfField() ?><button class="text-button" type="submit"><?= $this->icon('log-out') ?>Sign out</button></form>
    </div>
</aside>
<main id="main" class="desk-main" tabindex="-1">
<?= $this->partial('components/flash') ?>
<?= $content ?>
</main>
<script type="module" src="<?= $this->asset('js/main.js') ?>"></script>
<script type="module" src="<?= $this->asset('js/dashboard.js') ?>"></script>
</body>
</html>
