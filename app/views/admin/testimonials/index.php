<?php /** @var array $testimonials */ ?>
<div class="d-flex justify-content-between align-items-center mb-3">
    <p class="small text-muted-2 mb-0">Only publish testimonials you have genuinely received and have permission to display.</p>
    <button class="btn btn-brand" data-bs-toggle="collapse" data-bs-target="#addTestimonial"><i class="bi bi-plus-lg me-1"></i>Add Testimonial</button>
</div>

<div class="collapse mb-3" id="addTestimonial">
    <div class="admin-card p-3 p-md-4">
        <h6 class="mb-3">New testimonial</h6>
        <form method="post" action="<?= e(url('admin/testimonials')) ?>" enctype="multipart/form-data">
            <?= csrf_field() ?>
            <?php $t = null; require BASE_PATH . '/app/views/admin/testimonials/_fields.php'; ?>
            <button class="btn btn-brand mt-3"><i class="bi bi-save me-1"></i>Add testimonial</button>
        </form>
    </div>
</div>

<div class="admin-card p-0 overflow-hidden">
    <div class="table-responsive">
        <table class="table table-brand align-middle mb-0">
            <thead><tr><th>Client</th><th>Testimonial</th><th>Rating</th><th>Status</th><th class="text-end">Actions</th></tr></thead>
            <tbody>
            <?php foreach ($testimonials as $testimonial): ?>
                <tr>
                    <td>
                        <div class="d-flex align-items-center gap-2">
                            <?php if (!empty($testimonial['image_path'])): ?><img src="<?= e(upload_url($testimonial['image_path'])) ?>" class="rounded-circle" style="width:36px;height:36px;object-fit:cover" alt=""><?php endif; ?>
                            <div>
                                <div class="fw-semibold text-navy"><?= e($testimonial['client_name']) ?></div>
                                <div class="small text-muted-2"><?= e(trim(($testimonial['position'] ?? '') . ($testimonial['company'] ? ', ' . $testimonial['company'] : ''), ', ')) ?></div>
                            </div>
                        </div>
                    </td>
                    <td class="small"><?= e(excerpt($testimonial['content'], 90)) ?></td>
                    <td class="text-warning"><?php for ($i = 0; $i < (int) $testimonial['rating']; $i++): ?><i class="bi bi-star-fill"></i><?php endfor; ?></td>
                    <td><span class="badge <?= $testimonial['is_published'] ? 'bg-success' : 'bg-secondary' ?>"><?= $testimonial['is_published'] ? 'Published' : 'Hidden' ?></span></td>
                    <td class="text-end">
                        <div class="d-inline-flex gap-1">
                            <a href="<?= e(url('admin/testimonials/' . $testimonial['id'] . '/edit')) ?>" class="btn btn-sm btn-outline-secondary" title="Edit"><i class="bi bi-pencil"></i></a>
                            <form method="post" action="<?= e(url('admin/testimonials/' . $testimonial['id'] . '/publish')) ?>">
                                <?= csrf_field() ?>
                                <button class="btn btn-sm btn-outline-secondary" title="Show/Hide"><i class="bi bi-<?= $testimonial['is_published'] ? 'eye-slash' : 'eye' ?>"></i></button>
                            </form>
                            <form method="post" action="<?= e(url('admin/testimonials/' . $testimonial['id'] . '/delete')) ?>" data-confirm="Delete this testimonial?">
                                <?= csrf_field() ?>
                                <button class="btn btn-sm btn-outline-danger" title="Delete"><i class="bi bi-trash"></i></button>
                            </form>
                        </div>
                    </td>
                </tr>
            <?php endforeach; ?>
            <?php if (!$testimonials): ?>
                <tr><td colspan="5" class="text-center text-muted-2 py-4">No testimonials yet.</td></tr>
            <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>
