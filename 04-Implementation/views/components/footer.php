<?php $isReader = $this->user() instanceof \theedit\personalization\domain\Reader; ?>
<footer class="site-footer">
    <div class="container footer-grid">
        <div class="footer-brand">
            <a class="wordmark" href="<?= $this->url('/') ?>">THE EDIT</a>
            <p>A curated lifestyle magazine for women. Chosen by editors, arranged around you.</p>
        </div>
        <nav aria-label="Categories">
            <h2>Read</h2>
            <ul>
                <?php foreach ($this->categories() as $category): ?>
                <li><a href="<?= $this->url('/category/' . $category->getSlug()) ?>"><?= $this->e($category->getName()) ?></a></li>
                <?php endforeach ?>
                <li><a href="<?= $this->url('/discover') ?>">All articles</a></li>
            </ul>
        </nav>
        <nav aria-label="Your account">
            <h2>Yours</h2>
            <ul>
                <?php if ($isReader): ?>
                <li><a href="<?= $this->url('/for-you') ?>">Your personal edit</a></li>
                <li><a href="<?= $this->url('/collections') ?>">Collections</a></li>
                <li><a href="<?= $this->url('/saved') ?>">Saved articles</a></li>
                <li><a href="<?= $this->url('/account') ?>">Account settings</a></li>
                <?php elseif ($this->user() !== null): ?>
                <li><a href="<?= $this->url('/editor') ?>">Editorial desk</a></li>
                <?php else: ?>
                <li><a href="<?= $this->url('/login') ?>">Sign in</a></li>
                <li><a href="<?= $this->url('/register') ?>">Create an account</a></li>
                <li><a href="<?= $this->url('/saved') ?>">Saved articles</a></li>
                <li><a href="<?= $this->url('/collections') ?>">Collections</a></li>
                <?php endif ?>
            </ul>
        </nav>
        <nav aria-label="About">
            <h2>The magazine</h2>
            <ul>
                <li><a href="<?= $this->url('/about') ?>">About The Edit</a></li>
                <li><a href="<?= $this->url('/privacy') ?>">Privacy</a></li>
            </ul>
        </nav>
    </div>
    <p class="container copyright">© <?= date('Y') ?> THE EDIT. A university project by Alina and Meneta Zenelaj, UBT.</p>
</footer>
