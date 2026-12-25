<?php
/** @var array<string, string> $values @var array<string, string> $errors */
$field = fn (string $name, string $label, string $attributes, string $type = 'text', ?string $hint = null): string
    => $this->partial('components/field', [
        'name' => $name, 'label' => $label, 'type' => $type, 'attributes' => $attributes, 'errors' => $errors,
        'value' => $type === 'password' ? '' : ($values[$name] ?? ''), 'hint' => $hint,
    ]);
?>
<div class="auth-image"><?= $this->picture('editorial/register', 'Woman in white sunglasses, an ivory satin dress and a pink blazer', '(max-width: 800px) 100vw, 50vw', true) ?></div>
<div class="auth-panel">
    <a class="wordmark" href="<?= $this->url('/') ?>">THE EDIT</a>
    <h1>Make it yours</h1>
    <p class="auth-note">Create an account to save stories and receive a personal edit.</p>
    <form method="post" action="<?= $this->url('/register') ?>" data-validate>
        <?= $this->csrfField() ?>
        <div class="field-pair">
            <?= $field('first_name', 'First name', 'required maxlength="60" autocomplete="given-name"') ?>
            <?= $field('last_name', 'Last name', 'required maxlength="60" autocomplete="family-name"') ?>
        </div>
        <?= $field('display_name', 'Display name', 'required minlength="2" maxlength="60" autocomplete="nickname"', 'text', 'How we greet you.') ?>
        <?= $field('email', 'Email', 'required maxlength="190" autocomplete="email"', 'email') ?>
        <?= $field('password', 'Password', 'required minlength="8" maxlength="72" autocomplete="new-password"', 'password', 'At least 8 characters.') ?>
        <?= $field('password_confirmation', 'Confirm password', 'required autocomplete="new-password" data-matches="field-password"', 'password') ?>
        <button class="button button-wide" type="submit">Create account</button>
    </form>
    <p>Already have an account? <a href="<?= $this->url('/login') ?>">Sign in</a></p>
</div>
