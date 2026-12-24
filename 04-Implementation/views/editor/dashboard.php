<?php /** @var \theedit\content\business\ArticleStatistics $statistics */ ?>
<header class="desk-head"><div><h1>Hello, <?= $this->e($editor->getFirstName()) ?></h1><p><?= $this->e($editor->getSpecialization()) ?></p></div>
    <a class="button" href="<?= $this->url('/editor/articles/new') ?>"><?= $this->icon('plus') ?>New article</a></header>
<dl class="figures">
    <?php foreach ([
        ['Your articles', $statistics->total, '/editor/articles'],
        ['Published', $statistics->published, '/editor/articles?status=published'],
        ['Drafts', $statistics->drafts, '/editor/articles?status=draft'],
        ['Unpublished', $statistics->unpublished, '/editor/articles?status=unpublished'],
        ['Categories', $statistics->categories, '/editor/categories'],
    ] as [$label, $number, $path]): ?>
    <div><dt><a href="<?= $this->url($path) ?>"><?= $label ?></a></dt><dd><?= $number ?></dd></div>
    <?php endforeach ?>
</dl>
<section aria-labelledby="recent-title"><h2 id="recent-title">Recently edited</h2>
    <?= $recent === [] ? '<p>You have no articles yet.</p>' : $this->partial('editor/table', ['articles' => $recent]) ?></section>
