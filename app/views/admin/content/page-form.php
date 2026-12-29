<?php /** @var array $page */
$content = old('content', null);
if ($content === null) {
    $content = $page['content'];
}
?>
<div class="mb-3">
    <a href="<?= e(url('admin/content/pages')) ?>" class="btn btn-sm btn-outline-secondary"><i class="bi bi-arrow-left me-1"></i>Back</a>
</div>
<form method="post" action="<?= e(url('admin/content/pages/' . $page['slug'])) ?>">
    <?= csrf_field() ?>
    <div class="admin-card p-3 p-md-4">
        <div class="mb-3">
            <label class="form-label">Page title</label>
            <input type="text" name="title" class="form-control" value="<?= e(old('title', $page['title'])) ?>">
        </div>
        <div class="mb-3">
            <label class="form-label">Content</label>
            <textarea name="content" rows="22" class="form-control" placeholder="Basic HTML is supported."><?= e($content) ?></textarea>
            <div class="form-text">Basic HTML (headings, paragraphs, lists) is supported.</div>
        </div>
        <button class="btn btn-brand"><i class="bi bi-save me-1"></i>Save page</button>
        <a href="<?= e(url($page['slug'] === 'privacy-policy' ? 'privacy-policy' : 'terms-and-conditions')) ?>" target="_blank" class="btn btn-outline-secondary"><i class="bi bi-eye me-1"></i>View page</a>
    </div>
</form>
