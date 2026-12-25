<?php
$user = $this->user();
$isEditor = $user instanceof \theedit\content\domain\Editor;
?>
<aside class="announcement" aria-label="Announcement">Your daily edit of beauty, fashion &amp; everything in between.</aside>
<header class="site-header" data-header>
    <div class="header-bar">
        <div class="header-side">
            <button class="icon-button menu-button" type="button" aria-expanded="false" aria-controls="site-nav" data-menu-button>
                <span class="when-closed"><?= $this->icon('menu') ?></span><span class="when-open"><?= $this->icon('x') ?></span>
                <span class="visually-hidden">Menu</span>
            </button>
            <a class="icon-button search-button" href="<?= $this->url('/search') ?>" data-search-open><?= $this->icon('search') ?><span class="search-label">Search</span></a>
        </div>
        <a class="wordmark" href="<?= $this->url('/') ?>">THE EDIT</a>
        <div class="header-side header-side-end">
            <?php if (!$isEditor): ?>
            <a class="icon-button" href="<?= $this->url('/saved') ?>"><?= $this->icon('bookmark') ?><span class="visually-hidden">Saved articles</span></a>
            <?php endif ?>
            <?php if ($user === null): ?>
            <a class="sign-in" href="<?= $this->url('/login') ?>"><?= $this->icon('user') ?><span>Sign in</span></a>
            <?php else: ?>
            <details class="user-menu" data-user-menu>
                <summary><?= $this->icon('user') ?><span><?= $this->e($user->getPublicName()) ?></span></summary>
                <div class="user-menu-panel">
                    <?php if ($isEditor): ?>
                    <a href="<?= $this->url('/editor') ?>">Editorial desk</a>
                    <?php else: ?>
                    <a href="<?= $this->url('/profile') ?>">Your profile</a>
                    <a href="<?= $this->url('/collections') ?>">Collections</a>
                    <a href="<?= $this->url('/preferences') ?>">Preferences</a>
                    <a href="<?= $this->url('/account') ?>">Account settings</a>
                    <?php endif ?>
                    <form method="post" action="<?= $this->url('/logout') ?>"><?= $this->csrfField() ?><button type="submit">Sign out</button></form>
                </div>
            </details>
            <?php endif ?>
        </div>
    </div>
    <nav class="site-nav" id="site-nav" aria-label="Main">
        <a href="<?= $this->url('/') ?>"<?= $this->isCurrent('/') ? ' aria-current="page"' : '' ?>>Home</a>
        <?php foreach ($this->categories() as $category): $path = '/category/' . $category->getSlug(); ?>
        <a href="<?= $this->url($path) ?>"<?= $this->isCurrent($path) ? ' aria-current="page"' : '' ?>><?= $this->e($category->getName()) ?></a>
        <?php endforeach ?>
        <?php if (!$isEditor): ?>
        <a class="nav-for-you" href="<?= $this->url('/for-you') ?>"<?= $this->isCurrent('/for-you') ? ' aria-current="page"' : '' ?>>For You</a>
        <?php endif ?>
    </nav>
</header>
