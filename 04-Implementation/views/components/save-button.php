<?php
/** @var \theedit\content\domain\Article $article */
if ($this->user() instanceof \theedit\content\domain\Editor) {
    return;
}
$isSaved = $this->isSaved($article->getArticleId());
$withLabel ??= false;
?>
<a class="save-button<?= $isSaved ? ' is-saved' : '' ?><?= $withLabel ? ' has-label' : '' ?>" href="<?= $this->url('/save/' . $article->getArticleId()) ?>"<?= $this->user() !== null ? ' data-save="' . $article->getArticleId() . '"' : '' ?>>
    <?= $this->icon('bookmark') ?><span class="<?= $withLabel ? '' : 'visually-hidden' ?>"><span data-save-label><?= $isSaved ? 'Saved' : 'Save' ?></span><?php if (!$withLabel): ?>: <?= $this->e($article->getTitle()) ?><?php endif ?></span>
</a>
