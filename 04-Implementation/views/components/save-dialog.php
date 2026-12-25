<dialog class="save-dialog" aria-labelledby="save-title" data-save-dialog>
    <h2 id="save-title">Save to collection</h2>
    <p class="save-article" data-save-article></p>
    <p class="form-error" role="alert" data-save-error hidden></p>
    <ul class="collection-choices" data-save-list></ul>
    <form data-save-new>
        <label for="save-name">Or start a new one</label>
        <div class="inline-form">
            <input id="save-name" name="name" type="text" maxlength="80" required placeholder="Summer Outfits">
            <button class="button" type="submit">Create and save</button>
        </div>
    </form>
    <button class="icon-button dialog-close" type="button" data-close><?= $this->icon('x') ?><span class="visually-hidden">Close</span></button>
</dialog>
