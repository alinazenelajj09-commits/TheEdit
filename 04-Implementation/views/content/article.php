<?php
/** @var \theedit\content\domain\Article $article @var string $body @var list<\theedit\content\domain\Article> $related @var bool $isPreview */
$category = $article->getCategory();
$source = $article->getSource();
?>
<?php if ($isPreview): ?>
<div class="preview-bar">
    <p>Preview. This article is <strong><?= $this->e(strtolower($article->getStatus()->label())) ?></strong>.</p>
    <a href="<?= $this->url('/editor/articles/' . $article->getArticleId() . '/edit') ?>">Back to editing</a>
</div>
<?php endif ?>
<article class="story">
    <header class="container story-head">
        <nav class="breadcrumbs" aria-label="Breadcrumb">
            <ol>
                <li><a href="<?= $this->url('/') ?>">Home</a></li>
                <li><a href="<?= $this->url('/category/' . $category->getSlug()) ?>"><?= $this->e($category->getName()) ?></a></li>
                <li aria-current="page"><?= $this->e($article->getTitle()) ?></li>
            </ol>
        </nav>
        <h1><?= $this->e($article->getTitle()) ?></h1>
        <p class="story-intro"><?= $this->e($article->getExcerpt()) ?></p>
        <div class="story-meta">
            <p>By <strong><?= $this->e($article->getEditor()?->getEditorName()) ?></strong></p>
            <?php if ($article->getPublicationDate() !== null): ?><p><time datetime="<?= $article->getPublicationDate()->format('Y-m-d') ?>"><?= $this->date($article->getPublicationDate()) ?></time></p><?php endif ?>
            <p><?= $article->getReadingMinutes() ?> min read</p>
            <?php if (!$isPreview): ?><?= $this->partial('components/save-button', ['article' => $article, 'withLabel' => true]) ?><?php endif ?>
        </div>
    </header>
    <?php if ($article->getCoverImage() !== null): ?>
    <div class="story-cover"><?= $this->picture($article->getCoverImage(), $article->getImageAlt(), '(max-width: 1100px) 100vw, 1100px', true) ?></div>
    <?php endif ?>
    <div class="story-body">
        <?= $body ?>
        <footer class="story-foot">
            <p>Source: <?php if (preg_match('#^https?://#i', $source) === 1): ?><a href="<?= $this->e($source) ?>" rel="noopener nofollow"><?= $this->e($source) ?></a><?php else: ?><?= $this->e($source) ?><?php endif ?></p>
            <?php if ($article->getTargetSkinType() !== null): ?><p>Skin type: <?= $article->getTargetSkinType()->label() ?></p><?php endif ?>
            <?php if ($article->getBudgetRange() !== null): ?><p>Budget: <?= $article->getBudgetRange()->label() ?> (<?= $article->getBudgetRange()->range() ?>)</p><?php endif ?>
        </footer>
    </div>
</article>
<?php if ($related !== []): ?>
<section class="container section related" aria-labelledby="related-title">
    <div class="section-head"><h2 id="related-title">More in <?= $this->e($category->getName()) ?></h2></div>
    <div class="card-grid three">
        <?php foreach ($related as $other): ?>
        <?= $this->partial('components/card', ['article' => $other]) ?>
        <?php endforeach ?>
    </div>
</section>
<?php endif ?>
