<?php /** @var string $content */ ?>
<!DOCTYPE html>
<html lang="en">
<head>
<?= $this->partial('layouts/head', ['title' => $title]) ?>
</head>
<body class="auth">
<main id="main" class="auth-layout">
<?= $content ?>
</main>
<?= $this->partial('components/flash') ?>
<script type="module" src="<?= $this->asset('js/main.js') ?>"></script>
</body>
</html>
