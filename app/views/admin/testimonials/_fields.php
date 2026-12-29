<?php
/** @var ?array $t Reusable testimonial fields. */
$v = static function (string $key, string $default = '') use ($t): string {
    $o = old($key, null);
    if ($o !== null) return (string) $o;
    return (string) ($t[$key] ?? $default);
};
?>
<div class="row g-3">
    <div class="col-md-4"><label class="form-label">Client name *</label><input type="text" name="client_name" class="form-control" value="<?= e($v('client_name')) ?>" required></div>
    <div class="col-md-4"><label class="form-label">Position</label><input type="text" name="position" class="form-control" value="<?= e($v('position')) ?>"></div>
    <div class="col-md-4"><label class="form-label">Company</label><input type="text" name="company" class="form-control" value="<?= e($v('company')) ?>"></div>
    <div class="col-12"><label class="form-label">Testimonial *</label><textarea name="content" rows="3" class="form-control" required><?= e($v('content')) ?></textarea></div>
    <div class="col-md-3"><label class="form-label">Rating</label>
        <select name="rating" class="form-select">
            <?php for ($i = 5; $i >= 1; $i--): ?><option value="<?= $i ?>" <?= (int) $v('rating', '5') === $i ? 'selected' : '' ?>><?= $i ?> star<?= $i > 1 ? 's' : '' ?></option><?php endfor; ?>
        </select>
    </div>
    <div class="col-md-3"><label class="form-label">Order</label><input type="number" name="sort_order" class="form-control" value="<?= e($v('sort_order', '0')) ?>"></div>
    <div class="col-md-3 d-flex align-items-end"><div class="form-check"><input class="form-check-input" type="checkbox" name="is_published" id="tpub<?= e((string) ($t['id'] ?? 'new')) ?>" <?= $v('is_published') ? 'checked' : '' ?>><label class="form-check-label" for="tpub<?= e((string) ($t['id'] ?? 'new')) ?>">Published</label></div></div>
    <div class="col-md-3"><label class="form-label">Photo (optional)</label><input type="file" name="image" class="form-control" accept="image/*"></div>
</div>
