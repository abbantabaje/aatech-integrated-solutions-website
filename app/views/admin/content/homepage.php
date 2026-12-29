<?php
$why = json_decode((string) setting('why_choose', '[]'), true) ?: [];
$process = json_decode((string) setting('process_steps', '[]'), true) ?: [];
$os = static function (string $key, string $default = ''): string {
    $o = old($key, null);
    if ($o !== null) return (string) $o;
    return (string) setting($key, $default);
};
?>
<form method="post" action="<?= e(url('admin/content/homepage')) ?>" enctype="multipart/form-data">
    <?= csrf_field() ?>
    <div class="row g-3">
        <div class="col-lg-8">
            <div class="admin-card p-3 p-md-4 mb-3">
                <h6 class="mb-3">Hero section</h6>
                <div class="mb-3">
                    <label class="form-label">Eyebrow text</label>
                    <input type="text" name="hero_eyebrow" class="form-control" value="<?= e($os('hero_eyebrow')) ?>" placeholder="Technology. Innovation. Reliable Solutions.">
                </div>
                <div class="mb-3">
                    <label class="form-label">Main heading</label>
                    <input type="text" name="hero_title" class="form-control" value="<?= e($os('hero_title')) ?>">
                </div>
                <div class="mb-3">
                    <label class="form-label">Sub-heading</label>
                    <textarea name="hero_subtitle" rows="3" class="form-control"><?= e($os('hero_subtitle')) ?></textarea>
                </div>
                <div class="mb-0">
                    <label class="form-label">Hero image</label>
                    <?php if (setting('hero_image')): ?><img src="<?= e(upload_url(setting('hero_image'))) ?>" class="w-100 rounded-3 mb-2" style="max-height:220px;object-fit:cover" alt=""><?php endif; ?>
                    <input type="file" name="hero_image" class="form-control" accept="image/*">
                </div>
            </div>

            <div class="admin-card p-3 p-md-4 mb-3">
                <h6 class="mb-3">Company introduction</h6>
                <textarea name="about_intro" rows="5" class="form-control" placeholder="Two or three sentences introducing the company."><?= e($os('about_intro')) ?></textarea>
            </div>

            <div class="admin-card p-3 p-md-4 mb-3">
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <h6 class="mb-0">Why choose AATech</h6>
                    <button type="button" class="btn btn-sm btn-outline-secondary" onclick="addRepeater('whyRows','whyTpl')"><i class="bi bi-plus-lg me-1"></i>Add item</button>
                </div>
                <div id="whyRows" class="d-grid gap-3">
                    <?php foreach ($why as $item): ?>
                        <div class="row g-2 align-items-start repeater-row">
                            <div class="col-md-4"><input type="text" name="why_title[]" class="form-control" value="<?= e($item['title'] ?? '') ?>" placeholder="Title"></div>
                            <div class="col-md-7"><input type="text" name="why_text[]" class="form-control" value="<?= e($item['text'] ?? '') ?>" placeholder="Description"></div>
                            <div class="col-md-1"><button type="button" class="btn btn-outline-danger w-100" onclick="this.closest('.repeater-row').remove()"><i class="bi bi-x"></i></button></div>
                        </div>
                    <?php endforeach; ?>
                </div>
            </div>

            <div class="admin-card p-3 p-md-4">
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <h6 class="mb-0">Our working process</h6>
                    <button type="button" class="btn btn-sm btn-outline-secondary" onclick="addRepeater('processRows','processTpl')"><i class="bi bi-plus-lg me-1"></i>Add step</button>
                </div>
                <div id="processRows" class="d-grid gap-3">
                    <?php foreach ($process as $item): ?>
                        <div class="row g-2 align-items-start repeater-row">
                            <div class="col-md-4"><input type="text" name="process_title[]" class="form-control" value="<?= e($item['title'] ?? '') ?>" placeholder="Step title"></div>
                            <div class="col-md-7"><input type="text" name="process_text[]" class="form-control" value="<?= e($item['text'] ?? '') ?>" placeholder="Step description"></div>
                            <div class="col-md-1"><button type="button" class="btn btn-outline-danger w-100" onclick="this.closest('.repeater-row').remove()"><i class="bi bi-x"></i></button></div>
                        </div>
                    <?php endforeach; ?>
                </div>
            </div>
        </div>

        <div class="col-lg-4">
            <div class="admin-card p-3 p-md-4 mb-3">
                <h6 class="mb-3">Statistics</h6>
                <div class="mb-2"><label class="form-label small">Projects completed</label><input type="text" name="stat_projects" class="form-control" value="<?= e($os('stat_projects')) ?>"></div>
                <div class="mb-2"><label class="form-label small">Clients served</label><input type="text" name="stat_clients" class="form-control" value="<?= e($os('stat_clients')) ?>"></div>
                <div class="mb-2"><label class="form-label small">Years of experience</label><input type="text" name="stat_years" class="form-control" value="<?= e($os('stat_years')) ?>"></div>
                <div class="mb-0"><label class="form-label small">Support</label><input type="text" name="stat_support" class="form-control" value="<?= e($os('stat_support')) ?>"></div>
                <div class="form-text mt-2">These figures are displayed on the homepage. Only publish figures you can verify.</div>
            </div>
            <div class="admin-card p-3 p-md-4">
                <button class="btn btn-brand w-100"><i class="bi bi-save me-1"></i>Save homepage</button>
            </div>
        </div>
    </div>
</form>

<template id="whyTpl">
    <div class="row g-2 align-items-start repeater-row">
        <div class="col-md-4"><input type="text" name="why_title[]" class="form-control" placeholder="Title"></div>
        <div class="col-md-7"><input type="text" name="why_text[]" class="form-control" placeholder="Description"></div>
        <div class="col-md-1"><button type="button" class="btn btn-outline-danger w-100" onclick="this.closest('.repeater-row').remove()"><i class="bi bi-x"></i></button></div>
    </div>
</template>
<template id="processTpl">
    <div class="row g-2 align-items-start repeater-row">
        <div class="col-md-4"><input type="text" name="process_title[]" class="form-control" placeholder="Step title"></div>
        <div class="col-md-7"><input type="text" name="process_text[]" class="form-control" placeholder="Step description"></div>
        <div class="col-md-1"><button type="button" class="btn btn-outline-danger w-100" onclick="this.closest('.repeater-row').remove()"><i class="bi bi-x"></i></button></div>
    </div>
</template>
<script>
function addRepeater(rowsId, tplId) {
    const tpl = document.getElementById(tplId);
    document.getElementById(rowsId).appendChild(tpl.content.cloneNode(true));
}
</script>
