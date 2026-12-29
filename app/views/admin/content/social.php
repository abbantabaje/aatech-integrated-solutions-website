<?php
$os = static function (string $key, string $default = ''): string {
    $o = old($key, null);
    if ($o !== null) return (string) $o;
    return (string) setting($key, $default);
};
$fields = [
    'social_facebook'  => ['Facebook', 'bi-facebook'],
    'social_twitter'   => ['X (Twitter)', 'bi-twitter-x'],
    'social_linkedin'  => ['LinkedIn', 'bi-linkedin'],
    'social_instagram' => ['Instagram', 'bi-instagram'],
    'social_github'    => ['GitHub', 'bi-github'],
];
?>
<form method="post" action="<?= e(url('admin/content/social')) ?>">
    <?= csrf_field() ?>
    <div class="row g-3">
        <div class="col-lg-8">
            <div class="admin-card p-3 p-md-4">
                <h6 class="mb-3">Social links</h6>
                <p class="small text-muted-2">Leave a field empty to hide that icon on the website.</p>
                <?php foreach ($fields as $key => [$label, $icon]): ?>
                    <div class="mb-3">
                        <label class="form-label"><i class="bi <?= e($icon) ?> me-1"></i><?= e($label) ?></label>
                        <input type="url" name="<?= e($key) ?>" class="form-control" value="<?= e($os($key)) ?>" placeholder="https://...">
                    </div>
                <?php endforeach; ?>
            </div>
        </div>
        <div class="col-lg-4">
            <div class="admin-card p-3 p-md-4">
                <button class="btn btn-brand w-100"><i class="bi bi-save me-1"></i>Save social links</button>
            </div>
        </div>
    </div>
</form>
