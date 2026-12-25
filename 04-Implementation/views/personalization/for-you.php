<section class="container for-you">
    <header class="results-head">
        <div>
            <h1>Your Personal Edit</h1>
            <p>Picked just for you, <?= $this->e($this->user()?->getPublicName()) ?>. The closest matches come first.</p>
            <?= $this->partial('components/preference-summary', ['preferences' => $preferences]) ?>
        </div>
    </header>
    <?php if ($items === []): ?>
    <div class="empty-state">
        <h2>Nothing matches your preferences yet.</h2>
        <p>Add another interest, or look through everything we have published.</p>
        <a class="button" href="<?= $this->url('/preferences') ?>">Change my preferences</a>
    </div>
    <?php else: ?>
    <ol class="card-grid three ranked">
        <?php foreach ($items as $index => $item): ?>
        <li>
            <?= $this->partial('components/card', ['article' => $item['article'], 'reason' => $item['reason'], 'heading' => 'h2']) ?>
            <p class="match"><?= round($item['score']) ?>% match</p>
        </li>
        <?php endforeach ?>
    </ol>
    <?php endif ?>
</section>
