<?php
/** @var \theedit\content\domain\Article|null $article @var array<string, string> $values @var array<string, string> $errors @var list<string> $library */
$id = $article?->getArticleId();
$value = static fn (string $name): string => $values[$name] ?? '';
$cover = $value('cover_image') !== '' ? $value('cover_image') : (string) $article?->getCoverImage();
$options = function (array $cases, string $current): string {
    $html = '';
    foreach ($cases as $case) {
        $html .= sprintf('<option value="%s"%s>%s</option>', $case->value, $case->value === $current ? ' selected' : '', $case->label());
    }

    return $html;
};
?>
<header class="desk-head"><div><h1><?= $this->e($title) ?></h1><?php if ($article !== null): ?><p><?= $this->partial('components/status', ['status' => $article->getStatus()]) ?></p><?php endif ?></div>
    <?php if ($article !== null): ?><div class="button-row"><a class="button button-outline" href="<?= $this->url("/editor/articles/$id/preview") ?>">Preview</a><a class="button button-outline" href="<?= $this->url("/editor/articles/$id/validate") ?>">Validate</a></div><?php endif ?></header>
<?php if ($errors !== []): ?><p class="form-error" role="alert"><?= $this->icon('circle-alert') ?>Nothing was saved. Check the marked fields.</p><?php endif ?>
<form class="article-form" method="post" enctype="multipart/form-data" action="<?= $this->url($article === null ? '/editor/articles/new' : "/editor/articles/$id/edit") ?>" data-article-form>
    <?= $this->csrfField() ?>
    <div class="form-main">
        <?= $this->partial('components/field', ['name' => 'title', 'label' => 'Title', 'value' => $value('title'), 'errors' => $errors, 'attributes' => 'required maxlength="160"']) ?>
        <?= $this->partial('components/field', ['name' => 'excerpt', 'label' => 'Introduction', 'type' => 'textarea', 'value' => $value('excerpt'), 'errors' => $errors, 'attributes' => 'required rows="3" maxlength="320"', 'hint' => 'Shown on cards and under the title. 20 to 320 characters.']) ?>
        <?= $this->partial('components/field', ['name' => 'content', 'label' => 'Main text', 'type' => 'textarea', 'value' => $value('content'), 'errors' => $errors, 'attributes' => 'required rows="22"', 'hint' => 'Leave an empty line between paragraphs. ## Subheading, > quotation, - list item, **bold**, *italic*, ![Description](beauty/brushes) for a library picture.']) ?>
    </div>
    <div class="form-side">
        <div class="field<?= isset($errors['category']) ? ' has-error' : '' ?>"><label for="category_id">Category</label><select id="category_id" name="category_id" required><option value="">Choose a category</option>
            <?php foreach ($categories as $category): ?><option value="<?= $category->getCategoryId() ?>"<?= (string) $category->getCategoryId() === $value('category_id') ? ' selected' : '' ?>><?= $this->e($category->getName()) ?></option><?php endforeach ?></select>
            <?php if (isset($errors['category'])): ?><p class="field-error"><?= $this->e($errors['category']) ?></p><?php endif ?></div>
        <?= $this->partial('components/field', ['name' => 'source', 'label' => 'Source', 'value' => $value('source'), 'errors' => $errors, 'attributes' => 'required maxlength="200"', 'hint' => 'A name, or a web address with https://']) ?>
        <div class="field"><label for="target_skin_type">Skin type</label><select id="target_skin_type" name="target_skin_type"><option value="">Not relevant</option><?= $options(\theedit\shared\domain\SkinType::cases(), $value('target_skin_type')) ?></select></div>
        <div class="field"><label for="budget_range">Budget</label><select id="budget_range" name="budget_range"><option value="">Not relevant</option><?= $options(\theedit\shared\domain\BudgetRange::cases(), $value('budget_range')) ?></select></div>
        <fieldset class="cover-field<?= isset($errors['cover_image']) ? ' has-error' : '' ?>"><legend>Cover image</legend>
            <div class="cover-preview" data-cover-preview><?php if ($cover !== ''): ?><?= $this->picture($cover, '', '320px') ?><?php else: ?><?= $this->icon('image') ?><?php endif ?></div>
            <label for="cover_image">From the library</label><select id="cover_image" name="cover_image" data-cover-select><option value="">No image</option>
                <?php if (str_starts_with($cover, 'upload:')): ?><option value="<?= $this->e($cover) ?>" selected>Current upload</option><?php endif ?>
                <?php foreach ($library as $name): ?><option value="<?= $name ?>"<?= $name === $cover ? ' selected' : '' ?>><?= $name ?></option><?php endforeach ?></select>
            <label for="cover_upload">Or upload your own</label><input id="cover_upload" type="file" name="cover_upload" accept="image/jpeg,image/png,image/webp" data-cover-upload><p class="hint">JPG, PNG or WebP, under 5 MB. An upload replaces the library choice.</p>
            <?php if (isset($errors['cover_image'])): ?><p class="field-error"><?= $this->e($errors['cover_image']) ?></p><?php endif ?></fieldset>
        <?= $this->partial('components/field', ['name' => 'image_alt', 'label' => 'Image description', 'value' => $value('image_alt'), 'errors' => $errors, 'attributes' => 'maxlength="200"', 'hint' => 'For readers who cannot see the picture.']) ?>
        <div class="button-row">
            <button class="button<?= $article?->isPublished() ? '' : ' button-outline' ?>" type="submit" name="action" value="save"><?= $article === null || $article->getStatus()->value === 'draft' ? 'Save draft' : 'Save changes' ?></button>
            <?php if ($article === null || $article->getStatus()->isPublishable()): ?><button class="button" type="submit" name="action" value="publish">Publish</button><?php endif ?>
        </div>
    </div>
</form>
