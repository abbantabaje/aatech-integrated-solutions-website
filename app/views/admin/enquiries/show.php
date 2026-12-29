<?php /** @var array $enquiry */ ?>
<div class="d-flex justify-content-between align-items-center mb-3">
    <a href="<?= e(url('admin/enquiries')) ?>" class="btn btn-sm btn-outline-secondary"><i class="bi bi-arrow-left me-1"></i>Back</a>
    <span class="badge <?= $enquiry['status'] === 'new' ? 'bg-danger' : ($enquiry['status'] === 'closed' ? 'bg-secondary' : 'bg-primary') ?>"><?= e(ucwords(str_replace('_', ' ', $enquiry['status']))) ?></span>
</div>

<div class="row g-3">
    <div class="col-lg-7">
        <div class="admin-card p-3 p-md-4 mb-3">
            <h6 class="mb-3"><?= e($enquiry['subject'] ?: ucfirst($enquiry['type']) . ' enquiry') ?></h6>
            <div class="mb-3 text-body" style="white-space:pre-wrap"><?= e($enquiry['message']) ?></div>
            <?php if (!empty($enquiry['budget'])): ?><p class="small mb-1"><strong>Budget:</strong> <?= e($enquiry['budget']) ?></p><?php endif; ?>
            <?php if (!empty($enquiry['service_title'])): ?><p class="small mb-1"><strong>Service of interest:</strong> <?= e($enquiry['service_title']) ?></p><?php endif; ?>
            <p class="small text-muted-2 mb-0">Received <?= e(format_date($enquiry['created_at'], 'd M Y H:i')) ?></p>
        </div>

        <?php if (!empty($enquiry['admin_reply'])): ?>
            <div class="admin-card p-3 p-md-4">
                <h6 class="mb-2"><i class="bi bi-reply me-1"></i>Previous reply</h6>
                <div class="small text-muted-2 mb-1">Sent <?= e(format_date($enquiry['replied_at'], 'd M Y H:i')) ?></div>
                <div style="white-space:pre-wrap"><?= e($enquiry['admin_reply']) ?></div>
            </div>
        <?php endif; ?>
    </div>

    <div class="col-lg-5">
        <div class="admin-card p-3 p-md-4 mb-3">
            <h6 class="mb-3">Customer</h6>
            <p class="mb-1"><i class="bi bi-person me-2 text-muted-2"></i><?= e($enquiry['name']) ?></p>
            <p class="mb-1"><i class="bi bi-envelope me-2 text-muted-2"></i><a href="mailto:<?= e($enquiry['email']) ?>"><?= e($enquiry['email']) ?></a></p>
            <?php if (!empty($enquiry['phone'])): ?><p class="mb-1"><i class="bi bi-telephone me-2 text-muted-2"></i><a href="tel:<?= e($enquiry['phone']) ?>"><?= e($enquiry['phone']) ?></a></p><?php endif; ?>
            <?php if (!empty($enquiry['company'])): ?><p class="mb-1"><i class="bi bi-building me-2 text-muted-2"></i><?= e($enquiry['company']) ?></p><?php endif; ?>
        </div>

        <div class="admin-card p-3 p-md-4 mb-3">
            <h6 class="mb-3">Update status</h6>
            <form method="post" action="<?= e(url('admin/enquiries/' . $enquiry['id'] . '/status')) ?>" class="d-flex gap-2">
                <?= csrf_field() ?>
                <select name="status" class="form-select">
                    <?php foreach (['new', 'in_progress', 'replied', 'closed'] as $s): ?>
                        <option value="<?= $s ?>" <?= $enquiry['status'] === $s ? 'selected' : '' ?>><?= e(ucwords(str_replace('_', ' ', $s))) ?></option>
                    <?php endforeach; ?>
                </select>
                <button class="btn btn-outline-secondary text-nowrap">Save</button>
            </form>
        </div>

        <div class="admin-card p-3 p-md-4 mb-3">
            <h6 class="mb-3">Reply by email</h6>
            <form method="post" action="<?= e(url('admin/enquiries/' . $enquiry['id'] . '/reply')) ?>">
                <?= csrf_field() ?>
                <textarea name="message" rows="5" class="form-control mb-2" placeholder="Type your reply..." required></textarea>
                <button class="btn btn-brand w-100"><i class="bi bi-send me-1"></i>Send reply</button>
                <div class="form-text">The reply is sent to <?= e($enquiry['email']) ?> using the configured company email settings, and saved to this enquiry.</div>
            </form>
        </div>

        <?php if (current_user()['role'] === 'admin'): ?>
        <div class="admin-card p-3 p-md-4">
            <form method="post" action="<?= e(url('admin/enquiries/' . $enquiry['id'] . '/delete')) ?>" data-confirm="Delete this enquiry permanently?">
                <?= csrf_field() ?>
                <button class="btn btn-outline-danger w-100"><i class="bi bi-trash me-1"></i>Delete enquiry</button>
            </form>
        </div>
        <?php endif; ?>
    </div>
</div>
