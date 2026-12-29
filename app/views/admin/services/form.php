<?php
/** @var ?array $service @var array $features */
$errors = errors();
$isEdit = $service !== null;
$action = $isEdit ? url('admin/services/' . $service['id']) : url('admin/services');
$val = static function (string $key, string $default = '') use ($service): string {
    $o = old($key, null);
    if ($o !== null) return (string) $o;
    return (string) ($service[$key] ?? $default);
};
$featuresText = old('features', null);
if ($featuresText === null) {
    $featuresText = implode("\n", $features);
}
?>
<div class="d-flex justify-content-between align-items-center mb-3">
    <a href="<?= e(url('admin/services')) ?>" class="btn btn-sm btn-outline-secondary"><i class="bi bi-arrow-left me-1"></i>Back</a>
    <?php if ($isEdit && $service['status'] === 'published'): ?><a href="<?= e(url('services/' . $service['slug'])) ?>" target="_blank" class="btn btn-sm btn-outline-secondary"><i class="bi bi-eye me-1"></i>Preview</a><?php endif; ?>
</div>

<form method="post" action="<?= e($action) ?>" enctype="multipart/form-data">
    <?= csrf_field() ?>
    <div class="row g-3">
        <div class="col-lg-8">
            <div class="admin-card p-3 p-md-4 mb-3">
                <h6 class="mb-3">Service details</h6>
                <div class="mb-3">
                    <label class="form-label">Service title *</label>
                    <input type="text" name="title" class="form-control <?= isset($errors['title']) ? 'is-invalid' : '' ?>" value="<?= e($val('title')) ?>" required>
                    <?= field_error($errors, 'title') ?>
                </div>
                <div class="mb-3">
                    <label class="form-label">Slug (optional — auto-generated from title)</label>
                    <input type="text" name="slug" class="form-control" value="<?= e($val('slug')) ?>" placeholder="software-development">
                </div>
                <div class="mb-3">
                    <label class="form-label">Bootstrap icon class (optional)</label>
                    <input type="text" name="icon" class="form-control" value="<?= e($val('icon')) ?>" placeholder="bi-code-slash">
                    <div class="form-text">Find icons at icons.getbootstrap.com — e.g. <code>bi-hdd-network</code>.</div>
                </div>
                <div class="mb-3">
                    <label class="form-label">Short description</label>
                    <textarea name="short_description" rows="2" class="form-control" maxlength="300" placeholder="One-line summary shown on the services grid."><?= e($val('short_description')) ?></textarea>
                </div>
                <div class="mb-3">
                    <label class="form-label">Full description</label>
                    <textarea name="description" rows="8" class="form-control" placeholder="Basic HTML is supported."><?= e($val('description')) ?></textarea>
                </div>
                <div class="mb-0">
                    <label class="form-label">Feature list</label>
                    <textarea name="features" rows="8" class="form-control" placeholder="One feature per line"><?= e($featuresText) ?></textarea>
                    <div class="form-text">Enter each bullet point on its own line.</div>
                </div>
            </div>

            <div class="admin-card p-3 p-md-4">
                <h6 class="mb-3">Search engine listing</h6>
                <div class="mb-3">
                    <label class="form-label">Meta title</label>
                    <input type="text" name="meta_title" class="form-control" value="<?= e($val('meta_title')) ?>">
                </div>
                <div class="mb-0">
                    <label class="form-label">Meta description</label>
                    <textarea name="meta_description" rows="2" class="form-control" maxlength="300"><?= e($val('meta_description')) ?></textarea>
                </div>
            </div>
        </div>

        <div class="col-lg-4">
            <div class="admin-card p-3 p-md-4 mb-3">
                <h6 class="mb-3">Publish</h6>
                <div class="mb-3">
                    <label class="form-label">Status</label>
                    <select name="status" class="form-select">
                        <option value="published" <?= $val('status', 'published') === 'published' ? 'selected' : '' ?>>Published</option>
                        <option value="draft" <?= $val('status') === 'draft' ? 'selected' : '' ?>>Draft</option>
                    </select>
                </div>
                <div class="mb-3">
                    <label class="form-label">Display order</label>
                    <input type="number" name="sort_order" class="form-control" value="<?= e($val('sort_order', '0')) ?>" min="0">
                </div>
                <button class="btn btn-brand w-100"><i class="bi bi-save me-1"></i><?= $isEdit ? 'Update service' : 'Create service' ?></button>
            </div>

            <div class="admin-card p-3 p-md-4">
                <h6 class="mb-3">Service image</h6>
                <?php if ($isEdit && !empty($service['image_path'])): ?>
                    <img src="<?= e(upload_url($service['image_path'])) ?>" class="w-100 rounded-3 mb-3" style="aspect-ratio:16/9;object-fit:cover" alt="">
                <?php endif; ?>
                <input type="file" name="image" class="form-control" accept="image/*">
                <div class="form-text">JPG, PNG, GIF or WEBP.</div>
            </div>
        </div>
    </div>
</form>
