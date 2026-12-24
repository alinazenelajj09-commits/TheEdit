<?php /** @var list<\theedit\content\domain\Category> $categories @var array<int, int> $counts */ ?>
<header class="desk-head"><div><h1>Categories</h1><p>The subjects of the magazine and how much is published in each.</p></div></header>
<ul class="category-list"><?php foreach ($categories as $category): ?>
    <li><?= $this->picture($category->getCoverImage(), '', '120px') ?><div><h2><?= $this->e($category->getName()) ?></h2><p><?= $this->e($category->getDescription()) ?></p></div>
        <p><?= $counts[$category->getCategoryId()] ?? 0 ?> published</p><a class="arrow-link" href="<?= $this->url('/category/' . $category->getSlug()) ?>">Open<?= $this->icon('arrow-right') ?></a></li>
<?php endforeach ?></ul>
