<?php /** @var string $content */ ?>
<!DOCTYPE html>
<html lang="en">
<head>
<?= $this->partial('layouts/head', ['title' => $title, 'description' => $description ?? null]) ?>
</head>
<body data-base="<?= $this->e($this->url('')) ?>" data-token="<?= $this->e($this->csrfToken()) ?>">
<a class="skip-link" href="#main">Skip to content</a>
<?= $this->partial('components/header') ?>
<?= $this->partial('components/flash') ?>
<main id="main" tabindex="-1">
<?= $content ?>
</main>
<?= $this->partial('components/footer') ?>
<?= $this->partial('components/search-overlay') ?>
<?= $this->partial('components/save-dialog') ?>
<?php foreach (['main', 'navigation', 'search', 'articles', 'collections', 'onboarding'] as $script): ?>
<script type="module" src="<?= $this->asset("js/$script.js") ?>"></script>
<?php endforeach ?>
</body>
</html>
