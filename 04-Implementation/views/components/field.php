<?php
/** @var string $name @var string $label */
$type ??= 'text';
$value ??= '';
$error = $errors[$name] ?? null;
$hint ??= null;
$attributes ??= '';
$id ??= 'field-' . $name;
$describedBy = trim(($error !== null ? "$id-error " : '') . ($hint !== null ? "$id-hint" : ''));
$common = sprintf('id="%s" name="%s" %s%s%s', $id, $name, $attributes, $error !== null ? ' aria-invalid="true"' : '', $describedBy !== '' ? " aria-describedby=\"$describedBy\"" : '');
?>
<div class="field<?= $error !== null ? ' has-error' : '' ?>">
    <label for="<?= $id ?>"><?= $this->e($label) ?></label>
    <?php if ($type === 'textarea'): ?>
    <textarea <?= $common ?>><?= $this->e($value) ?></textarea>
    <?php elseif ($type === 'password'): ?>
    <div class="password-line"><input type="password" <?= $common ?>><button class="icon-button" type="button" aria-pressed="false" data-show-password hidden><span class="when-hidden"><?= $this->icon('eye') ?></span><span class="when-shown"><?= $this->icon('eye-off') ?></span><span class="visually-hidden">Show password</span></button></div>
    <?php else: ?>
    <input type="<?= $type ?>" value="<?= $this->e($value) ?>" <?= $common ?>>
    <?php endif ?>
    <?php if ($hint !== null): ?><p class="hint" id="<?= $id ?>-hint"><?= $this->e($hint) ?></p><?php endif ?>
    <?php if ($error !== null): ?><p class="field-error" id="<?= $id ?>-error"><?= $this->e($error) ?></p><?php endif ?>
</div>
