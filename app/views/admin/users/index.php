<?php /** @var array $users */ ?>
<div class="d-flex justify-content-between align-items-center mb-3">
    <p class="small text-muted-2 mb-0">Administrators and editors who can access this dashboard.</p>
    <a href="<?= e(url('admin/users/create')) ?>" class="btn btn-brand"><i class="bi bi-plus-lg me-1"></i>Add Administrator</a>
</div>

<div class="admin-card p-0 overflow-hidden">
    <div class="table-responsive">
        <table class="table table-brand align-middle mb-0">
            <thead><tr><th>Name</th><th>Email</th><th>Role</th><th>Status</th><th>Last login</th><th class="text-end">Actions</th></tr></thead>
            <tbody>
            <?php foreach ($users as $user): ?>
                <tr>
                    <td class="fw-semibold text-navy"><?= e($user['name']) ?><?= (int) $user['id'] === (int) current_user()['id'] ? ' <span class="badge bg-light text-dark border">You</span>' : '' ?></td>
                    <td class="small"><?= e($user['email']) ?></td>
                    <td><span class="badge <?= $user['role'] === 'admin' ? 'bg-primary' : 'bg-secondary' ?>"><?= e(ucfirst($user['role'])) ?></span></td>
                    <td><span class="badge <?= $user['is_active'] ? 'bg-success' : 'bg-secondary' ?>"><?= $user['is_active'] ? 'Active' : 'Disabled' ?></span></td>
                    <td class="small text-muted-2"><?= e($user['last_login_at'] ? format_date($user['last_login_at'], 'd M Y H:i') : 'Never') ?></td>
                    <td class="text-end">
                        <div class="d-inline-flex gap-1">
                            <a href="<?= e(url('admin/users/' . $user['id'] . '/edit')) ?>" class="btn btn-sm btn-outline-secondary" title="Edit"><i class="bi bi-pencil"></i></a>
                            <?php if ((int) $user['id'] !== (int) current_user()['id']): ?>
                                <form method="post" action="<?= e(url('admin/users/' . $user['id'] . '/toggle')) ?>">
                                    <?= csrf_field() ?>
                                    <button class="btn btn-sm btn-outline-secondary" title="Enable/Disable"><i class="bi bi-<?= $user['is_active'] ? 'pause' : 'play' ?>"></i></button>
                                </form>
                                <form method="post" action="<?= e(url('admin/users/' . $user['id'] . '/delete')) ?>" data-confirm="Delete this administrator?">
                                    <?= csrf_field() ?>
                                    <button class="btn btn-sm btn-outline-danger" title="Delete"><i class="bi bi-trash"></i></button>
                                </form>
                            <?php endif; ?>
                        </div>
                    </td>
                </tr>
            <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>
