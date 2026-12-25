<?php
/** @var list<\theedit\personalization\domain\Preference> $preferences */
$names = array_filter(array_map(static fn ($preference) => $preference->getInterest()?->getName(), $preferences));
?>
<section class="ready">
    <h1>Your Personal Edit <em>Is Ready</em></h1>
    <?php if ($names !== []): ?><p>We have gathered our best stories on <?= $this->e(strtolower(count($names) > 1 ? implode(', ', array_slice($names, 0, -1)) . ' and ' . end($names) : $names[0])) ?>.</p><?php endif ?>
    <a class="button" href="<?= $this->url('/for-you') ?>">Discover my edit</a>
</section>
