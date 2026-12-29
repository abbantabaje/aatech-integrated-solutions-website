<?php /** @var array $services */ ?>
<div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
    <p class="text-muted-2 small mb-0">Use the arrows to change the order services appear on the website. Changes save automatically.</p>
    <a href="<?= e(url('admin/services/create')) ?>" class="btn btn-brand"><i class="bi bi-plus-lg me-1"></i>Add Service</a>
</div>

<form id="reorderForm" method="post" action="<?= e(url('admin/services/reorder')) ?>" class="d-none"><?= csrf_field() ?></form>

<div class="admin-card p-0 overflow-hidden">
    <div class="table-responsive">
        <table class="table table-brand align-middle mb-0">
            <thead><tr><th style="width:90px">Order</th><th>Service</th><th>Status</th><th>Slug</th><th class="text-end">Actions</th></tr></thead>
            <tbody id="serviceRows">
            <?php foreach ($services as $service): ?>
                <tr data-id="<?= (int) $service['id'] ?>">
                    <td>
                        <div class="btn-group btn-group-sm">
                            <button type="button" class="btn btn-outline-secondary" onclick="moveRow(this,-1)" title="Move up"><i class="bi bi-arrow-up"></i></button>
                            <button type="button" class="btn btn-outline-secondary" onclick="moveRow(this,1)" title="Move down"><i class="bi bi-arrow-down"></i></button>
                        </div>
                    </td>
                    <td>
                        <div class="fw-semibold text-navy"><?php if ($service['icon']): ?><i class="bi <?= e($service['icon']) ?> me-1"></i><?php endif; ?><?= e($service['title']) ?></div>
                        <div class="small text-muted-2"><?= e(excerpt($service['short_description'], 80)) ?></div>
                    </td>
                    <td><span class="badge <?= $service['status'] === 'published' ? 'bg-success' : 'bg-secondary' ?>"><?= e(ucfirst($service['status'])) ?></span></td>
                    <td class="small text-muted-2"><?= e($service['slug']) ?></td>
                    <td class="text-end">
                        <div class="d-inline-flex gap-1">
                            <a href="<?= e(url('admin/services/' . $service['id'] . '/edit')) ?>" class="btn btn-sm btn-outline-secondary" title="Edit"><i class="bi bi-pencil"></i></a>
                            <form method="post" action="<?= e(url('admin/services/' . $service['id'] . '/publish')) ?>">
                                <?= csrf_field() ?>
                                <button class="btn btn-sm btn-outline-secondary" title="Publish/Unpublish"><i class="bi bi-<?= $service['status'] === 'published' ? 'eye-slash' : 'eye' ?>"></i></button>
                            </form>
                            <?php if (current_user()['role'] === 'admin'): ?>
                            <form method="post" action="<?= e(url('admin/services/' . $service['id'] . '/delete')) ?>" data-confirm="Delete this service?">
                                <?= csrf_field() ?>
                                <button class="btn btn-sm btn-outline-danger" title="Delete"><i class="bi bi-trash"></i></button>
                            </form>
                            <?php endif; ?>
                        </div>
                    </td>
                </tr>
            <?php endforeach; ?>
            <?php if (!$services): ?>
                <tr><td colspan="5" class="text-center text-muted-2 py-4">No services yet. <a href="<?= e(url('admin/services/create')) ?>">Add your first service</a>.</td></tr>
            <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<script>
function moveRow(btn, dir) {
    const row = btn.closest('tr');
    if (dir < 0 && row.previousElementSibling) row.parentNode.insertBefore(row, row.previousElementSibling);
    if (dir > 0 && row.nextElementSibling) row.parentNode.insertBefore(row.nextElementSibling, row);
    const form = document.getElementById('reorderForm');
    form.querySelectorAll('input[name="order[]"]').forEach(n => n.remove());
    document.querySelectorAll('#serviceRows tr[data-id]').forEach(r => {
        const i = document.createElement('input');
        i.type = 'hidden'; i.name = 'order[]'; i.value = r.dataset.id;
        form.appendChild(i);
    });
    form.submit();
}
</script>
