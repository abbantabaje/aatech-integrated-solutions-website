<?php
/** @var ?array $post @var array $categories */
$errors = errors();
$isEdit = $post !== null;
$action = $isEdit ? url('admin/blog/' . $post['id']) : url('admin/blog');
$val = static function (string $key, string $default = '') use ($post): string {
    $o = old($key, null);
    if ($o !== null) return (string) $o;
    return (string) ($post[$key] ?? $default);
};
$publishedLocal = '';
$pub = old('published_at', null);
if ($pub !== null) {
    $publishedLocal = (string) $pub;
} elseif ($isEdit && !empty($post['published_at'])) {
    $publishedLocal = date('Y-m-d\TH:i', strtotime($post['published_at']));
}
?>
<div class="d-flex justify-content-between align-items-center mb-3">
    <a href="<?= e(url('admin/blog')) ?>" class="btn btn-sm btn-outline-secondary"><i class="bi bi-arrow-left me-1"></i>Back</a>
    <?php if ($isEdit && $post['status'] === 'published'): ?><a href="<?= e(url('blog/' . $post['slug'])) ?>" target="_blank" class="btn btn-sm btn-outline-secondary"><i class="bi bi-eye me-1"></i>Preview</a><?php endif; ?>
</div>

<form method="post" action="<?= e($action) ?>" enctype="multipart/form-data">
    <?= csrf_field() ?>
    <div class="row g-3">
        <div class="col-lg-8">
            <div class="admin-card p-3 p-md-4 mb-3">
                <div class="mb-3">
                    <label class="form-label">Article title *</label>
                    <input type="text" name="title" class="form-control <?= isset($errors['title']) ? 'is-invalid' : '' ?>" value="<?= e($val('title')) ?>" required>
                    <?= field_error($errors, 'title') ?>
                </div>
                <div class="mb-3">
                    <label class="form-label">Slug (optional)</label>
                    <input type="text" name="slug" class="form-control" value="<?= e($val('slug')) ?>">
                </div>
                <div class="mb-3">
                    <label class="form-label">Excerpt</label>
                    <textarea name="excerpt" rows="2" class="form-control" maxlength="300" placeholder="Short summary shown in listings."><?= e($val('excerpt')) ?></textarea>
                </div>
                <div class="mb-0">
                    <label class="form-label">Content</label>
                    <textarea name="content" rows="16" class="form-control" placeholder="Basic HTML is supported."><?= e($val('content')) ?></textarea>
                    <div class="form-text">Basic HTML (headings, lists, links, images, paragraphs) is supported.</div>
                </div>
            </div>
        </div>

        <div class="col-lg-4">
            <div class="admin-card p-3 p-md-4 mb-3">
                <h6 class="mb-3">Publish</h6>
                <div class="mb-3">
                    <label class="form-label">Status</label>
                    <select name="status" class="form-select">
                        <option value="draft" <?= $val('status', 'draft') === 'draft' ? 'selected' : '' ?>>Draft</option>
                        <option value="published" <?= $val('status') === 'published' ? 'selected' : '' ?>>Published</option>
                    </select>
                </div>
                <div class="mb-3">
                    <label class="form-label">Publish date</label>
                    <input type="datetime-local" name="published_at" class="form-control" value="<?= e($publishedLocal) ?>">
                </div>
                <div class="form-check mb-3">
                    <input class="form-check-input" type="checkbox" name="is_demo" id="is_demo" <?= $val('is_demo') ? 'checked' : '' ?>>
                    <label class="form-check-label" for="is_demo">Mark as demonstration</label>
                </div>
                <button class="btn btn-brand w-100"><i class="bi bi-save me-1"></i><?= $isEdit ? 'Update article' : 'Save article' ?></button>
            </div>

            <div class="admin-card p-3 p-md-4 mb-3">
                <h6 class="mb-3">Organisation</h6>
                <div class="mb-0">
                    <label class="form-label">Category</label>
                    <select name="category_id" class="form-select">
                        <option value="">Uncategorised</option>
                        <?php foreach ($categories as $category): ?>
                            <option value="<?= (int) $category['id'] ?>" <?= (string) $val('category_id') === (string) $category['id'] ? 'selected' : '' ?>><?= e($category['name']) ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
            </div>

            <div class="admin-card p-3 p-md-4">
                <h6 class="mb-3">Featured image</h6>
                <?php if ($isEdit && !empty($post['image_path'])): ?>
                    <img src="<?= e(upload_url($post['image_path'])) ?>" class="w-100 rounded-3 mb-3" style="aspect-ratio:16/9;object-fit:cover" alt="">
                <?php endif; ?>
                <input type="file" name="image" class="form-control" accept="image/*">
            </div>
        </div>
    </div>
</form>
