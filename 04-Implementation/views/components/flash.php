<?php $message = $this->takeFlash() ?>
<div class="toast" role="status" aria-live="polite" data-toast<?= $message === null ? ' hidden' : '' ?>><?= $this->e($message) ?></div>
