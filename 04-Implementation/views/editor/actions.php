<?php
/** @var \theedit\content\domain\Article $article */
$id = $article->getArticleId();
$from ??= 'articles';
$status = $article->getStatus();
$post = fn (string $verb, string $label): string => sprintf(
    '<form method="post" action="%s">%s<input type="hidden" name="from" value="%s"><button class="text-button" type="submit">%s<span class="visually-hidden"> %s</span></button></form>',
    $this->url("/editor/articles/$id/$verb"),
    $this->csrfField(),
    $from,
    $label,
    $this->e($article->getTitle()),
);
$name = '<span class="visually-hidden"> ' . $this->e($article->getTitle()) . '</span>';
?>
<div class="row-actions">
    <a class="text-button" href="<?= $this->url("/editor/articles/$id/edit") ?>">Edit<?= $name ?></a>
    <a class="text-button" href="<?= $this->url($article->isPublished() ? '/article/' . $article->getSlug() : "/editor/articles/$id/preview") ?>"><?= $article->isPublished() ? 'View' : 'Preview' ?><?= $name ?></a>
    <a class="text-button" href="<?= $this->url("/editor/articles/$id/validate") ?>">Validate<?= $name ?></a>
    <?php if ($status->isPublishable()): ?><?= $post('publish', 'Publish') ?><?php endif ?>
    <?php if ($article->isPublished()): ?><?= $post('unpublish', 'Unpublish') ?><?php endif ?>
    <?php if ($status->isDeletable()): ?><details class="confirm"><summary class="text-button">Delete<?= $name ?></summary><div><p>Delete this article?</p><?= $post('delete', 'Yes, delete') ?></div></details><?php endif ?>
</div>
