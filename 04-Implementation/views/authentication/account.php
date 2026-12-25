<?php /** @var \theedit\personalization\domain\Reader $reader @var array<string, string> $errors */ ?>
<section class="container narrow account">
    <h1>Account settings</h1>
    <form method="post" action="<?= $this->url('/account') ?>" data-validate>
        <?= $this->csrfField() ?>
        <h2>Your details</h2>
        <p>Signed in as <?= $this->e($reader->getEmail()) ?></p>
        <div class="field-pair">
            <?= $this->partial('components/field', ['name' => 'first_name', 'label' => 'First name', 'value' => $reader->getFirstName(), 'errors' => $errors, 'attributes' => 'required maxlength="60" autocomplete="given-name"']) ?>
            <?= $this->partial('components/field', ['name' => 'last_name', 'label' => 'Last name', 'value' => $reader->getLastName(), 'errors' => $errors, 'attributes' => 'required maxlength="60" autocomplete="family-name"']) ?>
        </div>
        <?= $this->partial('components/field', ['name' => 'display_name', 'label' => 'Display name', 'value' => $reader->getDisplayName(), 'errors' => $errors, 'attributes' => 'required minlength="2" maxlength="60"']) ?>
        <?= $this->partial('components/field', ['name' => 'bio', 'label' => 'About you (optional)', 'type' => 'textarea', 'value' => $reader->getBio(), 'errors' => $errors, 'attributes' => 'rows="3" maxlength="400"']) ?>
        <button class="button" type="submit">Save details</button>
    </form>
    <form method="post" action="<?= $this->url('/account/password') ?>" data-validate>
        <?= $this->csrfField() ?>
        <h2>Password</h2>
        <?= $this->partial('components/field', ['name' => 'current_password', 'label' => 'Current password', 'type' => 'password', 'errors' => $errors, 'attributes' => 'required autocomplete="current-password"']) ?>
        <?= $this->partial('components/field', ['name' => 'password', 'label' => 'New password', 'type' => 'password', 'errors' => $errors, 'hint' => 'At least 8 characters.', 'attributes' => 'required minlength="8" maxlength="72" autocomplete="new-password"']) ?>
        <?= $this->partial('components/field', ['name' => 'password_confirmation', 'label' => 'Confirm new password', 'type' => 'password', 'errors' => $errors, 'attributes' => 'required autocomplete="new-password" data-matches="field-password"']) ?>
        <button class="button button-outline" type="submit">Change password</button>
    </form>
</section>
