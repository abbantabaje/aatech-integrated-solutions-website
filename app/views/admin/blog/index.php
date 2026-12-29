<?php /** @var array $result */ ?>
<div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
    <h6 class="mb-0"><?= (int) $result['total'] ?> article<?= $result['total'] == 1 ? '' : 's' ?></h6>
    <a href="<?= e(url('admin/blog/create')) ?>" class="btn btn-brand"><i class="bi bi-plus-lg me-1"></i>New Article</a>
</div>

<div class="admin-card p-0 overflow-hidden">
    <div class="table-responsive">
        <table class="table table-brand align-middle mb-0">
            <thead><tr><th>#</th><th>Title</th><th>Category</th><th>Status</th><th>Published</th><th class="text-end">Actions</th></tr></thead>
            <tbody>
            <?php foreach ($result['items'] as $post): ?>
                <tr>
                    <td class="text-muted-2"><?= (int) $post['id'] ?></td>
                    <td>
                        <div class="fw-semibold text-navy"><?= e($post['title']) ?></div>
                        <div class="small text-muted-2"><?= e(excerpt($post['excerpt'], 70)) ?></div>
                    </td>
                    <td class="small"><?= e($post['category_name'] ?: '—') ?></td>
                    <td>
                        <span class="badge <?= $post['status'] === 'published' ? 'bg-success' : 'bg-secondary' ?>"><?= e(ucfirst($post['status'])) ?></span>
                        <?php if ($post['is_demo']): ?><span class="badge badge-demo">Demo</span><?php endif; ?>
                    </td>
                    <td class="small text-muted-2"><?= e($post['published_at'] ? format_date($post['published_at']) : '—') ?></td>
                    <td class="text-end">
                        <div class="d-inline-flex gap-1">
                            <a href="<?= e(url('admin/blog/' . $post['id'] . '/edit')) ?>" class="btn btn-sm btn-outline-secondary" title="Edit"><i class="bi bi-pencil"></i></a>
                            <form method="post" action="<?= e(url('admin/blog/' . $post['id'] . '/publish')) ?>">
                                <?= csrf_field() ?>
                                <button class="btn btn-sm btn-outline-secondary" title="Publish/Unpublish"><i class="bi bi-<?= $post['status'] === 'published' ? 'eye-slash' : 'eye' ?>"></i></button>
                            </form>
                            <form method="post" action="<?= e(url('admin/blog/' . $post['id'] . '/delete')) ?>" data-confirm="Delete this article?">
                                <?= csrf_field() ?>
                                <button class="btn btn-sm btn-outline-danger" title="Delete"><i class="bi bi-trash"></i></button>
                            </form>
                        </div>
                    </td>
                </tr>
            <?php endforeach; ?>
            <?php if (!$result['items']): ?>
                <tr><td colspan="6" class="text-center text-muted-2 py-4">No articles yet. <a href="<?= e(url('admin/blog/create')) ?>">Write your first article</a>.</td></tr>
            <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>
<?php $pagination = $result; ?>
<div class="mt-3"><?php require BASE_PATH . '/app/views/partials/pagination.php'; ?></div>
