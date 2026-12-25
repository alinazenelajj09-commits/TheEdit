<?php /** @var \theedit\content\domain\Article $article @var list<\theedit\personalization\domain\Collection> $collections */ $action = $this->url('/save/' . $article->getArticleId()); ?>
<section class="container narrow save-page">
    <h1>Save to collection</h1>
    <p><a href="<?= $this->url('/article/' . $article->getSlug()) ?>"><?= $this->e($article->getTitle()) ?></a></p>
    <ul class="collection-choices">
        <?php foreach ($collections as $collection): $contains = $collection->contains((int) $article->getArticleId()); ?>
        <li><form method="post" action="<?= $action ?>"><?= $this->csrfField() ?><input type="hidden" name="collection_id" value="<?= $collection->getCollectionId() ?>">
            <button type="submit"<?= $contains ? ' disabled' : '' ?>><span><?= $this->e($collection->getName()) ?></span><small><?= $contains ? 'Already saved' : $collection->count() . ' saved' ?></small></button></form></li>
        <?php endforeach ?>
    </ul>
    <form method="post" action="<?= $action ?>" data-validate>
        <?= $this->csrfField() ?>
        <?= $this->partial('components/field', ['name' => 'name', 'label' => $collections === [] ? 'Name your first collection' : 'Or start a new one', 'attributes' => 'required minlength="2" maxlength="80" placeholder="Summer Outfits"']) ?>
        <button class="button" type="submit">Create and save</button>
    </form>
</section>
