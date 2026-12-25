<dialog class="search-overlay" aria-label="Search The Edit" data-search-dialog>
    <form action="<?= $this->url('/search') ?>" method="get" role="search">
        <label for="overlay-q">What are you in the mood for?</label>
        <div class="search-line">
            <input id="overlay-q" type="search" name="q" maxlength="80" autocomplete="off" placeholder="Blush, satin, Sunday…" data-search-input>
            <button class="icon-button" type="submit"><?= $this->icon('search') ?><span class="visually-hidden">Search</span></button>
        </div>
    </form>
    <div class="search-suggestions" aria-live="polite" data-search-results></div>
    <button class="icon-button dialog-close" type="button" data-close><?= $this->icon('x') ?><span class="visually-hidden">Close search</span></button>
</dialog>
