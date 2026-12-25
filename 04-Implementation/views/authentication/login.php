<div class="auth-image"><?= $this->picture('editorial/login', 'Dark-haired woman in a pale pink blazer', '(max-width: 800px) 100vw, 50vw', true) ?></div>
<div class="auth-panel">
    <a class="wordmark" href="<?= $this->url('/') ?>">THE EDIT</a>
    <h1>Welcome back</h1>
    <?php if ($return !== '' && $errors === []): ?><p class="auth-note">Sign in to continue. We will take you straight back.</p><?php endif ?>
    <?php if (isset($errors['login'])): ?><p class="form-error" role="alert"><?= $this->icon('circle-alert') ?><?= $this->e($errors['login']) ?></p><?php endif ?>
    <form method="post" action="<?= $this->url('/login') ?>" data-validate>
        <?= $this->csrfField() ?>
        <input type="hidden" name="return" value="<?= $this->e($return) ?>">
        <?= $this->partial('components/field', ['name' => 'email', 'label' => 'Email', 'type' => 'email', 'value' => $email, 'attributes' => 'required autocomplete="email" maxlength="190"']) ?>
        <?= $this->partial('components/field', ['name' => 'password', 'label' => 'Password', 'type' => 'password', 'attributes' => 'required autocomplete="current-password"']) ?>
        <button class="button button-wide" type="submit">Sign in</button>
    </form>
    <p>New here? <a href="<?= $this->url('/register') ?>">Create your account</a></p>
</div>
