<?php
$os = static function (string $key, string $default = ''): string {
    $o = old($key, null);
    if ($o !== null) return (string) $o;
    return (string) setting($key, $default);
};
?>
<form method="post" action="<?= e(url('admin/content/contact')) ?>">
    <?= csrf_field() ?>
    <div class="row g-3">
        <div class="col-lg-8">
            <div class="admin-card p-3 p-md-4">
                <h6 class="mb-3">Contact details</h6>
                <div class="row g-3">
                    <div class="col-md-6"><label class="form-label">Official email</label><input type="email" name="company_email" class="form-control" value="<?= e($os('company_email', 'aatechsolutionltd@gmail.com')) ?>"></div>
                    <div class="col-md-6"><label class="form-label">Phone</label><input type="text" name="company_phone" class="form-control" value="<?= e($os('company_phone', '+2348101014911')) ?>"></div>
                    <div class="col-md-6"><label class="form-label">WhatsApp number</label><input type="text" name="company_whatsapp" class="form-control" value="<?= e($os('company_whatsapp', '+2348101014911')) ?>"><div class="form-text">Digits with country code, e.g. +2348101014911.</div></div>
                    <div class="col-md-6"><label class="form-label">Working hours</label><input type="text" name="contact_hours" class="form-control" value="<?= e($os('contact_hours', 'Mon – Sat, 8:00am – 6:00pm')) ?>"></div>
                    <div class="col-12"><label class="form-label">Business address</label><input type="text" name="company_address" class="form-control" value="<?= e($os('company_address', 'No. 10, Amadi Kurti Road, Rimi, Katsina State, Nigeria.')) ?>"></div>
                    <div class="col-12"><label class="form-label">Map embed (optional)</label><textarea name="map_embed" rows="3" class="form-control" placeholder="Paste a Google Maps embed iframe code"><?= e($os('map_embed')) ?></textarea></div>
                </div>
            </div>
        </div>
        <div class="col-lg-4">
            <div class="admin-card p-3 p-md-4">
                <p class="small text-muted-2">These details appear in the website header, footer and contact page, and are used when sending enquiry replies.</p>
                <button class="btn btn-brand w-100"><i class="bi bi-save me-1"></i>Save contact info</button>
            </div>
        </div>
    </div>
</form>
