<?php /** @var \theedit\personalization\domain\Reader $reader */ ?>
<section class="container profile">
    <header class="profile-head">
        <h1><?= $this->e($reader->getDisplayName()) ?></h1>
        <?php if ($reader->getBio() !== ''): ?><p><?= $this->e($reader->getBio()) ?></p><?php endif ?>
        <p class="meta"><span>Reader since <?= $reader->getRegistrationDate()->format('F Y') ?></span><span><?= count($collections) ?> <?= count($collections) === 1 ? 'collection' : 'collections' ?></span><span><?= count($saved) ?> saved</span></p>
        <a class="arrow-link" href="<?= $this->url('/account') ?>">Account settings<?= $this->icon('arrow-right') ?></a>
    </header>
    <section aria-labelledby="taste-title"><h2 id="taste-title">What you love</h2><?= $this->partial('components/preference-summary', ['preferences' => $preferences]) ?></section>
    <section aria-labelledby="own-title">
        <div class="section-head"><h2 id="own-title">Your collections</h2><a class="arrow-link" href="<?= $this->url('/collections') ?>">All collections<?= $this->icon('arrow-right') ?></a></div>
        <?php if ($collections === []): ?><p>You have no collections yet. <a href="<?= $this->url('/collections') ?>">Start one</a>.</p>
        <?php else: ?><div class="collection-grid"><?php foreach (array_slice($collections, 0, 4) as $collection): ?><?= $this->partial('components/collection-tile', ['collection' => $collection]) ?><?php endforeach ?></div><?php endif ?>
    </section>
    <?php if ($saved !== []): ?>
    <section aria-labelledby="recent-title">
        <div class="section-head"><h2 id="recent-title">Recently saved</h2><a class="arrow-link" href="<?= $this->url('/saved') ?>">All saved articles<?= $this->icon('arrow-right') ?></a></div>
        <div class="card-grid four"><?php foreach (array_slice($saved, 0, 4) as $item): ?><?= $this->partial('components/card', ['article' => $item->getArticle()]) ?><?php endforeach ?></div>
    </section>
    <?php endif ?>
</section>
