<section class="onboarding container" data-onboarding>
    <header>
        <h1>Make The Edit <em>yours</em></h1>
        <div class="progress" data-progress hidden>
            <p aria-live="polite" data-progress-text></p>
            <progress max="3" value="1" aria-hidden="true"></progress>
        </div>
    </header>
    <?php if ($errors !== []): ?><p class="form-error" role="alert"><?= $this->icon('circle-alert') ?><?= $this->e(implode(' ', $errors)) ?></p><?php endif ?>
    <form method="post" action="<?= $this->url('/onboarding') ?>">
        <?= $this->csrfField() ?>
        <?= $this->partial('personalization/choices', ['categories' => $categories, 'chosenInterests' => $chosenInterests, 'skinType' => $skinType, 'budget' => $budget]) ?>
        <p class="form-error" role="alert" data-step-error hidden>Choose at least one subject to continue.</p>
        <div class="step-actions">
            <button class="button button-outline" type="button" data-step-back hidden>Back</button>
            <button class="button" type="button" data-step-next hidden>Continue</button>
            <button class="button" type="submit" data-step-finish>Prepare my edit</button>
        </div>
    </form>
</section>
