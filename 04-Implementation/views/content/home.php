<?php
/** @var list<\theedit\content\domain\Article> $hero @var list<\theedit\content\domain\Article> $latest */
$user = $this->user();
$isReader = $user instanceof \theedit\personalization\domain\Reader;
?>
<section class="hero" aria-roledescription="carousel" aria-label="Featured stories" data-hero>
    <?php foreach ($hero as $index => $article): ?>
    <div class="hero-slide" role="group" aria-roledescription="slide" aria-label="<?= $index + 1 ?> of <?= count($hero) ?>" data-hero-slide<?= $index > 0 ? ' hidden' : '' ?>>
        <div class="hero-image"><?= $this->picture($article->getCoverImage(), $article->getImageAlt(), '(max-width: 800px) 100vw, 60vw', $index === 0) ?></div>
        <div class="hero-text">
            <p class="label">The <?= $this->e($article->getCategory()?->getName()) ?> issue</p>
            <<?= $index === 0 ? 'h1' : 'h2' ?> class="hero-title"><?= $this->e($article->getTitle()) ?></<?= $index === 0 ? 'h1' : 'h2' ?>>
            <p class="hero-lead"><?= $this->e($article->getExcerpt()) ?></p>
            <a class="button" href="<?= $this->url('/article/' . $article->getSlug()) ?>">Read the story</a>
        </div>
    </div>
    <?php endforeach ?>
    <?php if (count($hero) > 1): ?>
    <div class="hero-controls" data-hero-controls hidden>
        <button class="icon-button" type="button" data-hero-previous><?= $this->icon('arrow-left') ?><span class="visually-hidden">Previous story</span></button>
        <span aria-live="polite" data-hero-count>1 / <?= count($hero) ?></span>
        <button class="icon-button" type="button" data-hero-next><?= $this->icon('arrow-right') ?><span class="visually-hidden">Next story</span></button>
    </div>
    <?php endif ?>
</section>

<section class="container category-row" aria-labelledby="categories-title">
    <h2 class="visually-hidden" id="categories-title">Explore by category</h2>
    <?php foreach ($this->categories() as $category): ?>
    <a class="category-tile" href="<?= $this->url('/category/' . $category->getSlug()) ?>">
        <span class="category-image"><?= $this->picture($category->getCoverImage(), '', '(max-width: 640px) 45vw, 20vw') ?></span>
        <span class="category-name"><?= $this->e($category->getName()) ?><?= $this->icon('arrow-right') ?></span>
    </a>
    <?php endforeach ?>
</section>

<?php if ($latest !== []): ?>
<section class="container section" aria-labelledby="latest-title">
    <div class="section-head">
        <h2 id="latest-title">The Latest Edit</h2>
        <a class="arrow-link" href="<?= $this->url('/discover') ?>">All articles<?= $this->icon('arrow-right') ?></a>
    </div>
    <div class="latest-grid">
        <?php foreach ($latest as $index => $article): ?>
        <?= $this->partial('components/card', [
            'article' => $article,
            'variant' => $index === 0 ? 'lead' : 'standard',
            'showExcerpt' => $index === 0,
            'sizes' => $index === 0 ? '(max-width: 800px) 100vw, 600px' : '(max-width: 800px) 50vw, 300px',
        ]) ?>
        <?php endforeach ?>
    </div>
</section>
<?php endif ?>

<?php if ($isReader && $personal !== []): ?>
<section class="personal-band" aria-labelledby="personal-title">
    <div class="container">
        <div class="section-head">
            <div>
                <p class="greeting"><?= $this->e($greeting) ?>, <?= $this->e($user->getDisplayName()) ?>.</p>
                <h2 id="personal-title">Your edit, inspired by what you love</h2>
            </div>
            <a class="arrow-link" href="<?= $this->url('/for-you') ?>">See your whole edit<?= $this->icon('arrow-right') ?></a>
        </div>
        <div class="card-grid four">
            <?php foreach ($personal as $item): ?>
            <?= $this->partial('components/card', ['article' => $item['article'], 'reason' => $item['reason']]) ?>
            <?php endforeach ?>
        </div>
    </div>
</section>
<?php elseif ($isReader || $user === null): ?>
<section class="personal-invite" aria-labelledby="invite-title">
    <div class="container">
        <h2 id="invite-title">Make The Edit <em>yours</em></h2>
        <div>
            <p>Tell us what you love and discover a more personal way to explore. Three questions, one minute.</p>
            <a class="button button-light" href="<?= $this->url($user === null ? '/register' : '/onboarding') ?>">Personalize my edit</a>
        </div>
    </div>
</section>
<?php endif ?>

<?php if ($radar !== []): ?>
<section class="section radar" aria-labelledby="radar-title">
    <div class="container section-head">
        <div>
            <h2 id="radar-title">On Our Radar</h2>
            <p>What our editors are wearing, reading and saving in 2026.</p>
        </div>
        <div class="rail-controls" data-rail-controls hidden>
            <button class="icon-button" type="button" data-rail-previous><?= $this->icon('arrow-left') ?><span class="visually-hidden">Scroll back</span></button>
            <button class="icon-button" type="button" data-rail-next><?= $this->icon('arrow-right') ?><span class="visually-hidden">Scroll on</span></button>
        </div>
    </div>
    <div class="rail" tabindex="0" role="region" aria-label="Articles on our radar, scrollable" data-rail>
        <?php foreach ($radar as $article): ?>
        <?= $this->partial('components/card', ['article' => $article, 'variant' => 'tall', 'sizes' => '(max-width: 640px) 75vw, 360px']) ?>
        <?php endforeach ?>
    </div>
</section>
<?php endif ?>

<?php if ($spotlight !== null): ?>
<section class="spotlight" aria-labelledby="spotlight-title">
    <div class="spotlight-image"><?= $this->picture($spotlight->getCoverImage(), $spotlight->getImageAlt(), '(max-width: 800px) 100vw, 50vw') ?></div>
    <div class="spotlight-text">
        <h2 id="spotlight-title"><?= $this->e($spotlight->getTitle()) ?></h2>
        <p><?= $this->e($spotlight->getExcerpt()) ?></p>
        <a class="button button-outline" href="<?= $this->url('/article/' . $spotlight->getSlug()) ?>">Read article</a>
    </div>
</section>
<?php endif ?>

<?php if ($fashion !== []): ?>
<section class="container section" aria-labelledby="fashion-title">
    <div class="section-head">
        <h2 id="fashion-title">The Fashion Edit</h2>
        <a class="arrow-link" href="<?= $this->url('/category/fashion') ?>">More fashion<?= $this->icon('arrow-right') ?></a>
    </div>
    <div class="fashion-grid">
        <?php foreach ($fashion as $article): ?>
        <?= $this->partial('components/card', ['article' => $article, 'variant' => 'poster', 'sizes' => '(max-width: 640px) 50vw, 25vw']) ?>
        <?php endforeach ?>
    </div>
</section>
<?php endif ?>

<?php if ($isReader || $user === null): ?>
<section class="collections-promo" aria-labelledby="collections-title">
    <div class="container">
        <div class="collage" aria-hidden="true">
            <span><?= $this->picture('editorial/lilies', '', '40vw') ?></span>
            <span><?= $this->picture('editorial/ivory-dress', '', '30vw') ?></span>
            <span><?= $this->picture('editorial/pink-perfume', '', '30vw') ?></span>
            <span><?= $this->picture('editorial/latte', '', '30vw') ?></span>
        </div>
        <div>
            <h2 id="collections-title">Save what <em>inspires</em> you</h2>
            <p>Create your own collections of beauty rituals, fashion ideas and lifestyle inspiration.</p>
            <a class="button" href="<?= $this->url('/collections') ?>">Explore my collections</a>
        </div>
    </div>
</section>
<?php endif ?>
