<?php /** @var array $result @var ?string $status */
$filter = static fn (string $k): string => $status === $k ? 'btn-brand' : 'btn-outline-secondary';
?>
<div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
    <div class="btn-group">
        <a href="<?= e(url('admin/projects')) ?>" class="btn btn-sm <?= $status === null ? 'btn-brand' : 'btn-outline-secondary' ?>">All (<?= (int) $result['total'] ?>)</a>
        <a href="<?= e(url('admin/projects?status=published')) ?>" class="btn btn-sm <?= $filter('published') ?>">Published</a>
        <a href="<?= e(url('admin/projects?status=draft')) ?>" class="btn btn-sm <?= $filter('draft') ?>">Drafts</a>
    </div>
    <a href="<?= e(url('admin/projects/create')) ?>" class="btn btn-brand"><i class="bi bi-plus-lg me-1"></i>Add Project</a>
</div>

<div class="admin-card p-0 overflow-hidden">
    <div class="table-responsive">
        <table class="table table-brand align-middle mb-0">
            <thead><tr><th>#</th><th>Project</th><th>Category</th><th>Images</th><th>Status</th><th>Featured</th><th class="text-end">Actions</th></tr></thead>
            <tbody>
            <?php foreach ($result['items'] as $project): ?>
                <tr>
                    <td class="text-muted-2"><?= (int) $project['id'] ?></td>
                    <td>
                        <div class="fw-semibold text-navy"><?= e($project['title']) ?></div>
                        <div class="small text-muted-2"><?= e(excerpt($project['short_description'], 70)) ?></div>
                    </td>
                    <td class="small"><?= e($project['category_name'] ?: '—') ?></td>
                    <td class="small"><?= (int) $project['image_count'] ?></td>
                    <td>
                        <span class="badge <?= $project['status'] === 'published' ? 'bg-success' : 'bg-secondary' ?>"><?= e(ucfirst($project['status'])) ?></span>
                        <?php if ($project['is_demo']): ?><span class="badge badge-demo">Demo</span><?php endif; ?>
                    </td>
                    <td>
                        <?php if ($project['is_featured']): ?><i class="bi bi-star-fill text-warning"></i><?php else: ?><i class="bi bi-star text-muted-2"></i><?php endif; ?>
                    </td>
                    <td class="text-end">
                        <div class="d-inline-flex gap-1">
                            <a href="<?= e(url('admin/projects/' . $project['id'] . '/edit')) ?>" class="btn btn-sm btn-outline-secondary" title="Edit"><i class="bi bi-pencil"></i></a>
                            <form method="post" action="<?= e(url('admin/projects/' . $project['id'] . '/publish')) ?>">
                                <?= csrf_field() ?>
                                <button class="btn btn-sm btn-outline-secondary" title="Publish/Unpublish"><i class="bi bi-<?= $project['status'] === 'published' ? 'eye-slash' : 'eye' ?>"></i></button>
                            </form>
                            <form method="post" action="<?= e(url('admin/projects/' . $project['id'] . '/feature')) ?>">
                                <?= csrf_field() ?>
                                <button class="btn btn-sm btn-outline-secondary" title="Toggle featured"><i class="bi bi-star"></i></button>
                            </form>
                            <form method="post" action="<?= e(url('admin/projects/' . $project['id'] . '/delete')) ?>" data-confirm="Delete this project permanently?">
                                <?= csrf_field() ?>
                                <button class="btn btn-sm btn-outline-danger" title="Delete"><i class="bi bi-trash"></i></button>
                            </form>
                        </div>
                    </td>
                </tr>
            <?php endforeach; ?>
            <?php if (!$result['items']): ?>
                <tr><td colspan="7" class="text-center text-muted-2 py-4">No projects yet. <a href="<?= e(url('admin/projects/create')) ?>">Add your first project</a>.</td></tr>
            <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>
<?php $pagination = ['page' => $result['page'], 'pages' => $result['pages'] ?? (int) ceil(($result['total'] ?: 1) / 15)]; ?>
<div class="mt-3"><?php require BASE_PATH . '/app/views/partials/pagination.php'; ?></div>
