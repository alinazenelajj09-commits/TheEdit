<?php /** @var list<\theedit\content\domain\Article> $articles */ ?>
<table class="desk-table">
    <thead><tr><th scope="col"><span class="visually-hidden">Cover</span></th><th scope="col">Title</th><th scope="col">Category</th><th scope="col">Editor</th><th scope="col">Status</th><th scope="col">Published</th><th scope="col">Actions</th></tr></thead>
    <tbody>
        <?php foreach ($articles as $article): ?>
        <tr>
            <td class="thumb"><?php if ($article->getCoverImage() !== null): ?><?= $this->picture($article->getCoverImage(), '', '64px') ?><?php else: ?><span><?= $this->icon('image') ?></span><?php endif ?></td>
            <th scope="row"><?= $this->e($article->getTitle()) ?></th>
            <td data-label="Category"><?= $this->e($article->getCategory()?->getName()) ?></td>
            <td data-label="Editor"><?= $this->e($article->getEditor()?->getEditorName()) ?></td>
            <td data-label="Status"><?= $this->partial('components/status', ['status' => $article->getStatus()]) ?></td>
            <td data-label="Published"><?= $article->isPublished() ? $article->getPublicationDate()?->format('j M Y') : 'Not public' ?></td>
            <td><?= $this->partial('editor/actions', ['article' => $article]) ?></td>
        </tr>
        <?php endforeach ?>
    </tbody>
</table>
