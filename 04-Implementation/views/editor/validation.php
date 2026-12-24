<?php
/** @var list<\theedit\content\business\ValidationCheck> $checks @var \theedit\content\domain\Article $article */
$failed = count(array_filter($checks, static fn ($check): bool => !$check->passed));
$id = $article->getArticleId();
?>
<header class="desk-head"><div><h1>Validation</h1><p><?= $this->e($article->getTitle()) ?> <?= $this->partial('components/status', ['status' => $article->getStatus()]) ?></p></div></header>
<p class="verdict <?= $failed === 0 ? 'is-good' : 'is-bad' ?>"><?= $this->icon($failed === 0 ? 'circle-check' : 'circle-alert') ?><?= $failed === 0 ? 'Every rule is met. This article can be published.' : ($failed === 1 ? 'One rule is' : "$failed rules are") . ' not met, so this article cannot be published yet.' ?></p>
<ul class="check-list"><?php foreach ($checks as $check): ?>
    <li class="<?= $check->passed ? 'passed' : 'failed' ?>"><?= $this->icon($check->passed ? 'check' : 'x') ?><div><strong><?= $this->e($check->rule) ?></strong><?php if (!$check->passed): ?><p><?= $this->e($check->message) ?></p><?php endif ?></div><span class="visually-hidden"><?= $check->passed ? 'met' : 'not met' ?></span></li>
<?php endforeach ?></ul>
<div class="button-row"><a class="button button-outline" href="<?= $this->url("/editor/articles/$id/edit") ?>">Edit article</a>
<?php if ($failed === 0 && $article->getStatus()->isPublishable()): ?><form method="post" action="<?= $this->url("/editor/articles/$id/publish") ?>"><?= $this->csrfField() ?><button class="button" type="submit">Publish</button></form><?php endif ?></div>
