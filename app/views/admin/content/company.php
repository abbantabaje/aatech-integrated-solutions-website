<?php
$os = static function (string $key, string $default = ''): string {
    $o = old($key, null);
    if ($o !== null) return (string) $o;
    return (string) setting($key, $default);
};
?>
<form method="post" action="<?= e(url('admin/content/company')) ?>" enctype="multipart/form-data">
    <?= csrf_field() ?>
    <div class="row g-3">
        <div class="col-lg-8">
            <div class="admin-card p-3 p-md-4 mb-3">
                <h6 class="mb-3">Company identity</h6>
                <div class="row g-3">
                    <div class="col-md-8"><label class="form-label">Company name</label><input type="text" name="company_name" class="form-control" value="<?= e($os('company_name', 'AATech Integrated Solutions Ltd')) ?>"></div>
                    <div class="col-md-4"><label class="form-label">Short name</label><input type="text" name="company_short_name" class="form-control" value="<?= e($os('company_short_name', 'AATech')) ?>"></div>
                    <div class="col-12"><label class="form-label">Tagline</label><input type="text" name="company_tagline" class="form-control" value="<?= e($os('company_tagline', 'Technology. Innovation. Reliable Solutions.')) ?>"></div>
                </div>
            </div>

            <div class="admin-card p-3 p-md-4 mb-3">
                <h6 class="mb-3">Registration &amp; address</h6>
                <div class="row g-3">
                    <div class="col-md-6"><label class="form-label">CAC registration number</label><input type="text" name="company_rc" class="form-control" value="<?= e($os('company_rc', 'RC 9801367')) ?>"></div>
                    <div class="col-md-6"><label class="form-label">Company type</label><input type="text" name="company_type" class="form-control" value="<?= e($os('company_type', 'Private Company Limited by Shares')) ?>"></div>
                    <div class="col-md-4"><label class="form-label">Registration date</label><input type="text" name="company_reg_date" class="form-control" value="<?= e($os('company_reg_date', '25 August 2026')) ?>"></div>
                    <div class="col-md-4"><label class="form-label">Company status</label><input type="text" name="company_status" class="form-control" value="<?= e($os('company_status', 'Active')) ?>"></div>
                    <div class="col-md-4"><label class="form-label">Country</label><input type="text" name="company_country" class="form-control" value="<?= e($os('company_country', 'Nigeria')) ?>"></div>
                    <div class="col-md-4"><label class="form-label">State</label><input type="text" name="company_state" class="form-control" value="<?= e($os('company_state', 'Katsina State')) ?>"></div>
                    <div class="col-md-8"><label class="form-label">Registered business address</label><input type="text" name="company_address" class="form-control" value="<?= e($os('company_address', 'No. 10, Amadi Kurti Road, Rimi, Katsina State, Nigeria.')) ?>"></div>
                    <div class="col-md-6"><label class="form-label">Director</label><input type="text" name="director_name" class="form-control" value="<?= e($os('director_name', 'Abba Abubakar')) ?>"></div>
                </div>
            </div>

            <div class="admin-card p-3 p-md-4 mb-3">
                <h6 class="mb-3">Mission &amp; vision</h6>
                <div class="mb-3"><label class="form-label">Mission</label><textarea name="about_mission" rows="3" class="form-control"><?= e($os('about_mission')) ?></textarea></div>
                <div class="mb-0"><label class="form-label">Vision</label><textarea name="about_vision" rows="3" class="form-control"><?= e($os('about_vision')) ?></textarea></div>
            </div>

            <div class="admin-card p-3 p-md-4">
                <h6 class="mb-3">Search engine defaults</h6>
                <div class="mb-3"><label class="form-label">Meta description</label><textarea name="meta_description" rows="2" class="form-control" maxlength="300"><?= e($os('meta_description')) ?></textarea></div>
                <div class="mb-0"><label class="form-label">Meta keywords</label><input type="text" name="meta_keywords" class="form-control" value="<?= e($os('meta_keywords')) ?>"></div>
            </div>
        </div>

        <div class="col-lg-4">
            <div class="admin-card p-3 p-md-4 mb-3">
                <h6 class="mb-3">Logo</h6>
                <img src="<?= e(setting('logo') ? upload_url(setting('logo')) : asset('assets/img/logo.svg')) ?>" alt="" style="max-height:70px" class="mb-2 d-block">
                <input type="file" name="logo" class="form-control" accept="image/*">
                <div class="form-text">Recommended SVG or transparent PNG.</div>
            </div>
            <div class="admin-card p-3 p-md-4 mb-3">
                <h6 class="mb-3">About image</h6>
                <?php if (setting('about_image')): ?><img src="<?= e(upload_url(setting('about_image'))) ?>" class="w-100 rounded-3 mb-2" style="aspect-ratio:4/3;object-fit:cover" alt=""><?php endif; ?>
                <input type="file" name="about_image" class="form-control" accept="image/*">
            </div>
            <div class="admin-card p-3 p-md-4 mb-3">
                <h6 class="mb-3">Favicon</h6>
                <img src="<?= e(setting('favicon') ? upload_url(setting('favicon')) : asset('assets/img/favicon.svg')) ?>" alt="" style="max-height:32px" class="mb-2 d-block">
                <input type="file" name="favicon" class="form-control" accept="image/*">
            </div>
            <div class="admin-card p-3 p-md-4">
                <button class="btn btn-brand w-100"><i class="bi bi-save me-1"></i>Save company info</button>
            </div>
        </div>
    </div>
</form>
