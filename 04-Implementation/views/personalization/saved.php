<section class="container collections-page">
    <header class="results-head"><div><h1>Saved articles</h1><p>Everything from all of your collections, last saved first.</p></div>
        <a class="arrow-link" href="<?= $this->url('/collections') ?>">Your collections<?= $this->icon('arrow-right') ?></a></header>
    <?php if ($saved === []): ?>
    <div class="empty-state"><h2>You have not saved anything yet.</h2><p>Tap the bookmark on any story to keep it here.</p><a class="button" href="<?= $this->url('/discover') ?>">Explore all articles</a></div>
    <?php else: ?>
    <div class="card-grid four"><?php foreach ($saved as $item): ?><?= $this->partial('components/card', ['article' => $item->getArticle(), 'heading' => 'h2', 'reason' => 'Saved ' . $this->date($item->getSavedDate())]) ?><?php endforeach ?></div>
    <?php endif ?>
</section>
