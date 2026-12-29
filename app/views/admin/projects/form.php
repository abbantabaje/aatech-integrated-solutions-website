<?php
/** @var ?array $project @var array $images @var array $videos @var array $categories */
$errors = errors();
$isEdit = $project !== null;
$action = $isEdit ? url('admin/projects/' . $project['id']) : url('admin/projects');
$val = static function (string $key, string $default = '') use ($project): string {
    $o = old($key, null);
    if ($o !== null) return (string) $o;
    return (string) ($project[$key] ?? $default);
};
?>
<div class="d-flex justify-content-between align-items-center mb-3">
    <a href="<?= e(url('admin/projects')) ?>" class="btn btn-sm btn-outline-secondary"><i class="bi bi-arrow-left me-1"></i>Back</a>
    <?php if ($isEdit): ?><a href="<?= e(url('projects/' . $project['slug'])) ?>" target="_blank" class="btn btn-sm btn-outline-secondary"><i class="bi bi-eye me-1"></i>Preview</a><?php endif; ?>
</div>

<form method="post" action="<?= e($action) ?>" enctype="multipart/form-data">
    <?= csrf_field() ?>
    <div class="row g-3">
        <div class="col-lg-8">
            <div class="admin-card p-3 p-md-4 mb-3">
                <h6 class="mb-3">Project details</h6>
                <div class="mb-3">
                    <label class="form-label">Project title *</label>
                    <input type="text" name="title" class="form-control <?= isset($errors['title']) ? 'is-invalid' : '' ?>" value="<?= e($val('title')) ?>" required>
                    <?= field_error($errors, 'title') ?>
                </div>
                <div class="mb-3">
                    <label class="form-label">Slug (optional — auto-generated from title)</label>
                    <input type="text" name="slug" class="form-control" value="<?= e($val('slug')) ?>" placeholder="my-project">
                </div>
                <div class="mb-3">
                    <label class="form-label">Short description</label>
                    <textarea name="short_description" rows="2" class="form-control" maxlength="300"><?= e($val('short_description')) ?></textarea>
                </div>
                <div class="mb-3">
                    <label class="form-label">Full description</label>
                    <textarea name="description" rows="10" class="form-control" placeholder="You may use basic HTML for formatting."><?= e($val('description')) ?></textarea>
                    <div class="form-text">Basic HTML (headings, lists, links, paragraphs) is supported.</div>
                </div>
                <div class="mb-0">
                    <label class="form-label">Technologies used</label>
                    <input type="text" name="technologies" class="form-control" value="<?= e($val('technologies')) ?>" placeholder="PHP, MySQL, Bootstrap">
                    <div class="form-text">Separate each technology with a comma.</div>
                </div>
            </div>

            <div class="admin-card p-3 p-md-4 mb-3">
                <h6 class="mb-3">Project media</h6>
                <div class="mb-3">
                    <label class="form-label">Upload images (multiple allowed)</label>
                    <input type="file" name="images[]" class="form-control" accept="image/*" multiple>
                </div>

                <?php if ($images): ?>
                    <div class="row g-2 mb-3">
                        <?php foreach ($images as $image): ?>
                            <div class="col-4 col-md-3">
                                <div class="position-relative border rounded-3 overflow-hidden">
                                    <img src="<?= e(upload_url($image['file_path'])) ?>" class="w-100" style="aspect-ratio:1;object-fit:cover">
                                    <form method="post" action="<?= e(url('admin/projects/' . $project['id'] . '/images/' . $image['id'] . '/delete')) ?>" data-confirm="Remove this image?" class="position-absolute top-0 end-0 m-1">
                                        <?= csrf_field() ?>
                                        <button class="btn btn-sm btn-danger py-0 px-1"><i class="bi bi-x"></i></button>
                                    </form>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    </div>
                <?php endif; ?>

                <div class="row g-3">
                    <div class="col-md-6">
                        <label class="form-label">Upload a video (optional)</label>
                        <input type="file" name="video" class="form-control" accept="video/*">
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Or embed a video URL</label>
                        <input type="url" name="video_embed_url" class="form-control" placeholder="https://www.youtube.com/embed/...">
                    </div>
                    <div class="col-12">
                        <label class="form-label">Video title</label>
                        <input type="text" name="video_title" class="form-control">
                    </div>
                </div>

                <?php if ($videos): ?>
                    <ul class="list-group mt-3">
                        <?php foreach ($videos as $video): ?>
                            <li class="list-group-item d-flex justify-content-between align-items-center">
                                <span class="small"><?= e($video['title'] ?: 'Video') ?> <span class="text-muted-2">(<?= $video['file_path'] ? 'uploaded' : 'embed' ?>)</span></span>
                                <form method="post" action="<?= e(url('admin/projects/' . $project['id'] . '/videos/' . $video['id'] . '/delete')) ?>" data-confirm="Remove this video?">
                                    <?= csrf_field() ?>
                                    <button class="btn btn-sm btn-outline-danger"><i class="bi bi-trash"></i></button>
                                </form>
                            </li>
                        <?php endforeach; ?>
                    </ul>
                <?php endif; ?>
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
                        <option value="draft" <?= $val('status', 'draft') === 'draft' ? 'selected' : '' ?>>Draft</option>
                        <option value="published" <?= $val('status') === 'published' ? 'selected' : '' ?>>Published</option>
                    </select>
                </div>
                <div class="form-check mb-2">
                    <input class="form-check-input" type="checkbox" name="is_featured" id="is_featured" <?= $val('is_featured') ? 'checked' : '' ?>>
                    <label class="form-check-label" for="is_featured">Featured project</label>
                </div>
                <div class="form-check">
                    <input class="form-check-input" type="checkbox" name="is_demo" id="is_demo" <?= $val('is_demo') ? 'checked' : '' ?>>
                    <label class="form-check-label" for="is_demo">Mark as demonstration</label>
                </div>
                <button class="btn btn-brand w-100 mt-3"><i class="bi bi-save me-1"></i><?= $isEdit ? 'Update project' : 'Create project' ?></button>
            </div>

            <div class="admin-card p-3 p-md-4">
                <h6 class="mb-3">Project information</h6>
                <div class="mb-3">
                    <label class="form-label">Category</label>
                    <select name="category_id" class="form-select <?= isset($errors['category_id']) ? 'is-invalid' : '' ?>">
                        <option value="">Select category</option>
                        <?php foreach ($categories as $category): ?>
                            <option value="<?= (int) $category['id'] ?>" <?= (string) $val('category_id') === (string) $category['id'] ? 'selected' : '' ?>><?= e($category['name']) ?></option>
                        <?php endforeach; ?>
                    </select>
                    <?= field_error($errors, 'category_id') ?>
                </div>
                <div class="mb-3">
                    <label class="form-label">Client name / industry</label>
                    <input type="text" name="client_name" class="form-control" value="<?= e($val('client_name')) ?>">
                </div>
                <div class="form-check mb-3">
                    <input class="form-check-input" type="checkbox" name="client_authorised" id="client_authorised" <?= $val('client_authorised') ? 'checked' : '' ?>>
                    <label class="form-check-label small" for="client_authorised">Client has authorised public display</label>
                </div>
                <div class="mb-3">
                    <label class="form-label">Location</label>
                    <input type="text" name="location" class="form-control" value="<?= e($val('location')) ?>">
                </div>
                <div class="mb-3">
                    <label class="form-label">Completion date</label>
                    <input type="date" name="completion_date" class="form-control" value="<?= e($project['completion_date'] ?? old('completion_date')) ?>">
                </div>
                <div class="mb-3">
                    <label class="form-label">Live project URL</label>
                    <input type="url" name="live_url" class="form-control <?= isset($errors['live_url']) ? 'is-invalid' : '' ?>" value="<?= e($val('live_url')) ?>" placeholder="https://...">
                    <?= field_error($errors, 'live_url') ?>
                </div>
                <div class="mb-0">
                    <label class="form-label">GitHub repository URL</label>
                    <input type="url" name="github_url" class="form-control <?= isset($errors['github_url']) ? 'is-invalid' : '' ?>" value="<?= e($val('github_url')) ?>" placeholder="https://github.com/...">
                    <?= field_error($errors, 'github_url') ?>
                </div>
            </div>
        </div>
    </div>
</form>
