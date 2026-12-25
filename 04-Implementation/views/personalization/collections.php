<section class="container collections-page">
    <header class="results-head"><div><h1>Your collections</h1><p>Private to you. Arrange them like drawers.</p></div>
        <a class="arrow-link" href="<?= $this->url('/saved') ?>">Everything you saved<?= $this->icon('arrow-right') ?></a></header>
    <?php if ($collections === []): ?>
    <div class="empty-state"><h2>Your first collection is waiting.</h2><p>Give it a name below, then save any story with the bookmark.</p></div>
    <?php else: ?>
    <div class="collection-grid"><?php foreach ($collections as $collection): ?><?= $this->partial('components/collection-tile', ['collection' => $collection]) ?><?php endforeach ?></div>
    <?php endif ?>
    <form class="new-collection" method="post" action="<?= $this->url('/collections') ?>" data-validate>
        <?= $this->csrfField() ?>
        <h2>Start a new collection</h2>
        <?= $this->partial('components/field', ['name' => 'name', 'label' => 'Name', 'value' => $values['name'] ?? '', 'errors' => $errors, 'attributes' => 'required minlength="2" maxlength="80" placeholder="Wedding Guest Outfits"']) ?>
        <?= $this->partial('components/field', ['name' => 'description', 'label' => 'Description (optional)', 'value' => $values['description'] ?? '', 'errors' => $errors, 'attributes' => 'maxlength="300"']) ?>
        <button class="button" type="submit">Create collection</button>
    </form>
</section>
