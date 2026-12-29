<?php /** @var array $testimonial */
$t = $testimonial;
?>
<div class="mb-3">
    <a href="<?= e(url('admin/testimonials')) ?>" class="btn btn-sm btn-outline-secondary"><i class="bi bi-arrow-left me-1"></i>Back</a>
</div>
<form method="post" action="<?= e(url('admin/testimonials/' . $t['id'])) ?>" enctype="multipart/form-data">
    <?= csrf_field() ?>
    <div class="admin-card p-3 p-md-4">
        <?php if (!empty($t['image_path'])): ?><img src="<?= e(upload_url($t['image_path'])) ?>" class="rounded-circle mb-3" style="width:64px;height:64px;object-fit:cover" alt=""><?php endif; ?>
        <?php require BASE_PATH . '/app/views/admin/testimonials/_fields.php'; ?>
        <button class="btn btn-brand mt-3"><i class="bi bi-save me-1"></i>Update testimonial</button>
    </div>
</form>
