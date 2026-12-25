<?php
/** @var \theedit\content\domain\Article $article */
$variant ??= 'standard';
$sizes ??= '(max-width: 640px) 50vw, (max-width: 1100px) 33vw, 380px';
$reason ??= null;
$showExcerpt ??= false;
$heading ??= 'h3';
?>
<article class="card card-<?= $variant ?>">
    <div class="card-media"><?= $this->picture($article->getCoverImage(), '', $sizes) ?></div>
    <div class="card-text">
        <p class="label"><?= $this->e($article->getCategory()?->getName()) ?></p>
        <<?= $heading ?> class="card-title"><a href="<?= $this->url('/article/' . $article->getSlug()) ?>"><?= $this->e($article->getTitle()) ?></a></<?= $heading ?>>
        <?php if ($showExcerpt): ?><p class="card-excerpt"><?= $this->e($article->getExcerpt()) ?></p><?php endif ?>
        <?php if ($reason !== null): ?><p class="card-reason"><?= $this->e($reason) ?></p><?php endif ?>
        <p class="meta"><time datetime="<?= $article->getPublicationDate()?->format('Y-m-d') ?>"><?= $this->date($article->getPublicationDate()) ?></time><span><?= $article->getReadingMinutes() ?> min read</span></p>
    </div>
    <?= $this->partial('components/save-button', ['article' => $article]) ?>
</article>
