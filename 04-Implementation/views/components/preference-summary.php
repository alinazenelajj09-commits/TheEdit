<?php
/** @var list<\theedit\personalization\domain\Preference> $preferences */
$items = array_filter(array_map(static fn ($preference) => $preference->getInterest()?->getName(), $preferences));
$first = $preferences[0] ?? null;
if ($first?->getSkinType() !== null) {
    $items[] = $first->getSkinType()->label() . ' skin';
}
if ($first?->getBudgetRange() !== null) {
    $items[] = $first->getBudgetRange()->label();
}
?>
<ul class="chips">
    <?php foreach ($items as $item): ?><li><span><?= $this->e($item) ?></span></li><?php endforeach ?>
    <li><a class="clear" href="<?= $this->url('/preferences') ?>"><?= $items === [] ? 'Set your preferences' : 'Change' ?></a></li>
</ul>
