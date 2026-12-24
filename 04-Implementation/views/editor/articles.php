<?php use theedit\content\domain\ArticleStatus; ?>
<header class="desk-head"><div><h1>Articles</h1><p><?= count($articles) ?> shown</p></div>
    <a class="button" href="<?= $this->url('/editor/articles/new') ?>"><?= $this->icon('plus') ?>New article</a></header>
<form class="filters" method="get" action="<?= $this->url('/editor/articles') ?>">
    <div class="filter-search"><label for="q">Title</label><input id="q" type="search" name="q" maxlength="80" value="<?= $this->e($keyword) ?>"></div>
    <div><label for="status">Status</label><select id="status" name="status"><option value="">Any status</option>
        <?php foreach ([ArticleStatus::Draft, ArticleStatus::Published, ArticleStatus::Unpublished] as $option): ?><option value="<?= $option->value ?>"<?= $option === $status ? ' selected' : '' ?>><?= $option->label() ?></option><?php endforeach ?></select></div>
    <button class="button button-outline" type="submit">Filter</button>
</form>
<?php if ($articles === []): ?><div class="empty-state"><h2>No articles here.</h2><p>Change the filter, or write something new.</p></div>
<?php else: ?><?= $this->partial('editor/table', ['articles' => $articles]) ?><?php endif ?>
