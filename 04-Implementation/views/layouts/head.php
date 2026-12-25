<?php /** @var string $title */ ?>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title><?= $this->e(str_starts_with($title, 'THE EDIT') ? $title : $title . ' | THE EDIT') ?></title>
<meta name="description" content="<?= $this->e($description ?? 'A curated lifestyle platform for women: beauty, skincare, fashion, wellness and lifestyle, chosen for you.') ?>">
<meta name="theme-color" content="#781F3D">
<link rel="icon" href="<?= $this->asset('icons/favicon.svg') ?>" type="image/svg+xml">
<link rel="preload" href="<?= $this->url('/assets/fonts/bodoni-moda-latin-standard-normal.woff2') ?>" as="font" type="font/woff2" crossorigin>
<link rel="preload" href="<?= $this->url('/assets/fonts/manrope-latin-wght-normal.woff2') ?>" as="font" type="font/woff2" crossorigin>
<?php foreach (['variables', 'reset', 'typography', 'layout', 'components', 'homepage', 'articles', 'authentication', 'personalization', 'collections', 'dashboard', 'animations', 'responsive'] as $sheet): ?>
<link rel="stylesheet" href="<?= $this->asset("css/$sheet.css") ?>">
<?php endforeach ?>
