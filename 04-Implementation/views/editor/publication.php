<?php
use theedit\content\domain\ArticleStatus;
/** @var list<\theedit\content\domain\Article> $articles */
$columns = [
    ['Drafts', 'Not public yet. Publishing runs every validation rule first.', ArticleStatus::Draft],
    ['Published', 'Public, searchable and available for recommendations.', ArticleStatus::Published],
    ['Unpublished', 'Taken offline. Can be edited, published again or deleted.', ArticleStatus::Unpublished],
];
?>
<header class="desk-head"><div><h1>Publication</h1><p>Where every article stands, and its next possible step.</p></div></header>
<div class="lanes">
    <?php foreach ($columns as [$heading, $text, $status]):
        $lane = array_filter($articles, static fn ($article): bool => $article->getStatus() === $status); ?>
    <section><h2><?= $heading ?> <span><?= count($lane) ?></span></h2><p><?= $text ?></p>
        <ul><?php foreach ($lane as $article): ?><li><strong><?= $this->e($article->getTitle()) ?></strong><span class="meta"><?= $this->e($article->getCategory()?->getName()) ?></span><?= $this->partial('editor/actions', ['article' => $article, 'from' => 'publication']) ?></li><?php endforeach ?></ul>
    </section>
    <?php endforeach ?>
</div>
