<?php /** @var string $content */ ?>
<!DOCTYPE html>
<html lang="en">
<head>
<?= $this->partial('layouts/head', ['title' => $title]) ?>
</head>
<body>
<header class="plain-header"><a class="wordmark" href="<?= $this->url('/') ?>">THE EDIT</a></header>
<main id="main"><?= $content ?></main>
</body>
</html>
