<section class="setup">
    <?php if ($canInstall): ?>
    <h1>One last step</h1>
    <p>The database <strong><?= $this->e($databaseName) ?></strong> is not ready yet. Start MySQL in the XAMPP Control Panel, then press the button. It creates the tables and adds the demo articles.</p>
    <?php if ($error !== null): ?><p class="form-error" role="alert"><?= $this->icon('circle-alert') ?><?= $this->e($error) ?></p><?php endif ?>
    <form method="post" action="<?= $this->url('/setup') ?>"><?= $this->csrfField() ?><button class="button" type="submit">Set up the database</button></form>
    <?php else: ?>
    <h1>We will be right back</h1>
    <p>The Edit is taking a short pause. Please try again in a few minutes.</p>
    <?php endif ?>
</section>
