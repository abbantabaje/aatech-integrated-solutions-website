<?php /** @var array $pages */ ?>
<div class="admin-card p-0 overflow-hidden">
    <div class="table-responsive">
        <table class="table table-brand align-middle mb-0">
            <thead><tr><th>Page</th><th>Slug</th><th>Last updated</th><th class="text-end">Actions</th></tr></thead>
            <tbody>
            <?php foreach ($pages as $page): ?>
                <tr>
                    <td class="fw-semibold text-navy"><?= e($page['title']) ?></td>
                    <td class="small text-muted-2"><?= e($page['slug']) ?></td>
                    <td class="small text-muted-2"><?= e($page['updated_at'] ? format_date($page['updated_at'], 'd M Y H:i') : '—') ?></td>
                    <td class="text-end">
                        <a href="<?= e(url('admin/content/pages/' . $page['slug'])) ?>" class="btn btn-sm btn-outline-secondary"><i class="bi bi-pencil me-1"></i>Edit</a>
                    </td>
                </tr>
            <?php endforeach; ?>
            <?php if (!$pages): ?>
                <tr><td colspan="4" class="text-center text-muted-2 py-4">No pages found.</td></tr>
            <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>
