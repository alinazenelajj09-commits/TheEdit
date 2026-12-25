<?php /** @var \theedit\personalization\domain\Collection $collection */ $id = $collection->getCollectionId(); ?>
<section class="container collections-page">
    <a class="back-link" href="<?= $this->url('/collections') ?>"><?= $this->icon('arrow-left') ?>Your collections</a>
    <header class="results-head">
        <div>
            <h1><?= $this->e($collection->getName()) ?></h1>
            <?php if ($collection->getDescription() !== ''): ?><p><?= $this->e($collection->getDescription()) ?></p><?php endif ?>
            <p class="meta"><span><?= $collection->count() ?> <?= $collection->count() === 1 ? 'article' : 'articles' ?></span><span>Created <?= $this->date($collection->getCreatedDate()) ?></span></p>
        </div>
    </header>
    <?php if ($collection->count() === 0): ?>
    <div class="empty-state"><h2>Nothing saved here yet.</h2><p>Open a story you like and choose Save.</p><a class="button" href="<?= $this->url('/discover') ?>">Explore all articles</a></div>
    <?php else: ?>
    <div class="board">
        <?php foreach ($collection->getSavedArticles() as $saved): $article = $saved->getArticle(); ?>
        <article class="board-item">
            <a href="<?= $this->url('/article/' . $article->getSlug()) ?>"><?= $this->picture($article->getCoverImage(), '', '(max-width: 640px) 50vw, 300px') ?><h2><?= $this->e($article->getTitle()) ?></h2></a>
            <p class="meta">Saved <?= $this->date($saved->getSavedDate()) ?></p>
            <form method="post" action="<?= $this->url("/collections/$id/remove") ?>"><?= $this->csrfField() ?><input type="hidden" name="article_id" value="<?= $article->getArticleId() ?>"><button class="text-button" type="submit">Remove<span class="visually-hidden"> <?= $this->e($article->getTitle()) ?></span></button></form>
        </article>
        <?php endforeach ?>
    </div>
    <?php endif ?>
    <details class="manage"<?= $errors !== [] ? ' open' : '' ?>>
        <summary><?= $this->icon('settings') ?>Rename or delete this collection</summary>
        <form method="post" action="<?= $this->url("/collections/$id") ?>" data-validate>
            <?= $this->csrfField() ?>
            <?= $this->partial('components/field', ['name' => 'name', 'label' => 'Name', 'value' => $collection->getName(), 'errors' => $errors, 'attributes' => 'required minlength="2" maxlength="80"']) ?>
            <?= $this->partial('components/field', ['name' => 'description', 'label' => 'Description (optional)', 'value' => $collection->getDescription(), 'errors' => $errors, 'attributes' => 'maxlength="300"']) ?>
            <button class="button" type="submit">Save changes</button>
        </form>
        <form method="post" action="<?= $this->url("/collections/$id/delete") ?>"><?= $this->csrfField() ?><p>Deleting removes the collection, not the articles.</p><button class="button button-outline" type="submit">Delete collection</button></form>
    </details>
</section>
