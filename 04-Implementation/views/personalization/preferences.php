<section class="container preferences">
    <header><h1>Your preferences</h1><p>Change them whenever your mood does. Your edit follows immediately.</p></header>
    <?php if ($errors !== []): ?><p class="form-error" role="alert"><?= $this->icon('circle-alert') ?><?= $this->e(implode(' ', $errors)) ?></p><?php endif ?>
    <form method="post" action="<?= $this->url('/preferences') ?>">
        <?= $this->csrfField() ?>
        <?= $this->partial('personalization/choices', ['categories' => $categories, 'chosenInterests' => $chosenInterests, 'skinType' => $skinType, 'budget' => $budget]) ?>
        <button class="button" type="submit">Save and see my edit</button>
    </form>
</section>
