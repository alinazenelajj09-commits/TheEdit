<section class="error-page container">
    <div class="error-image"><?= $this->picture('editorial/not-found', '', '(max-width: 800px) 100vw, 45vw', true) ?></div>
    <div>
        <p class="error-code"><?= $status ?></p>
        <h1><?= $this->e($heading) ?></h1>
        <p><?= $this->e($message) ?></p>
        <a class="button" href="<?= $this->url('/') ?>">Back to The Edit</a>
        <?php if ($status === 404): ?><a class="arrow-link" href="<?= $this->url('/discover') ?>">Explore all articles<?= $this->icon('arrow-right') ?></a><?php endif ?>
    </div>
</section>
