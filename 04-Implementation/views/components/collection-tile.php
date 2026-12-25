<?php /** @var \theedit\personalization\domain\Collection $collection */
$covers = array_slice($collection->getSavedArticles(), 0, 3); ?>
<a class="collection-tile" href="<?= $this->url('/collections/' . $collection->getCollectionId()) ?>">
    <span class="collection-cover covers-<?= count($covers) ?>">
        <?php foreach ($covers as $saved): ?><?= $this->picture($saved->getArticle()->getCoverImage(), '', '(max-width: 640px) 60vw, 260px') ?><?php endforeach ?>
        <?php if ($covers === []): ?><?= $this->icon('bookmark') ?><?php endif ?>
    </span>
    <span class="collection-name"><?= $this->e($collection->getName()) ?></span>
    <span class="meta"><?= $collection->count() ?> <?= $collection->count() === 1 ? 'article' : 'articles' ?></span>
</a>
