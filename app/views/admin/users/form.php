<?php
/** @var ?array $editUser */
$errors = errors();
$isEdit = $editUser !== null;
$action = $isEdit ? url('admin/users/' . $editUser['id']) : url('admin/users');
$val = static function (string $key, string $default = '') use ($editUser): string {
    $o = old($key, null);
    if ($o !== null) return (string) $o;
    return (string) ($editUser[$key] ?? $default);
};
?>
<div class="mb-3">
    <a href="<?= e(url('admin/users')) ?>" class="btn btn-sm btn-outline-secondary"><i class="bi bi-arrow-left me-1"></i>Back</a>
</div>
<form method="post" action="<?= e($action) ?>">
    <?= csrf_field() ?>
    <div class="row g-3">
        <div class="col-lg-8">
            <div class="admin-card p-3 p-md-4">
                <h6 class="mb-3"><?= $isEdit ? 'Edit administrator' : 'New administrator' ?></h6>
                <div class="mb-3">
                    <label class="form-label">Full name *</label>
                    <input type="text" name="name" class="form-control <?= isset($errors['name']) ? 'is-invalid' : '' ?>" value="<?= e($val('name')) ?>" required>
                    <?= field_error($errors, 'name') ?>
                </div>
                <div class="mb-3">
                    <label class="form-label">Email address *</label>
                    <input type="email" name="email" class="form-control <?= isset($errors['email']) ? 'is-invalid' : '' ?>" value="<?= e($val('email')) ?>" required>
                    <?= field_error($errors, 'email') ?>
                </div>
                <div class="mb-3">
                    <label class="form-label">Role *</label>
                    <select name="role" class="form-select <?= isset($errors['role']) ? 'is-invalid' : '' ?>">
                        <option value="editor" <?= $val('role', 'editor') === 'editor' ? 'selected' : '' ?>>Editor — manage content, projects, services and enquiries</option>
                        <option value="admin" <?= $val('role') === 'admin' ? 'selected' : '' ?>>Administrator — full access including user management</option>
                    </select>
                    <?= field_error($errors, 'role') ?>
                </div>
                <div class="row g-3">
                    <div class="col-md-6">
                        <label class="form-label"><?= $isEdit ? 'New password (leave blank to keep current)' : 'Password *' ?></label>
                        <input type="password" name="password" class="form-control <?= isset($errors['password']) ? 'is-invalid' : '' ?>" autocomplete="new-password" <?= $isEdit ? '' : 'required' ?>>
                        <?= field_error($errors, 'password') ?>
                        <div class="form-text">Minimum 8 characters.</div>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Confirm password</label>
                        <input type="password" name="password_confirmation" class="form-control" autocomplete="new-password">
                    </div>
                </div>
            </div>
        </div>
        <div class="col-lg-4">
            <div class="admin-card p-3 p-md-4">
                <?php if ($isEdit): ?>
                    <div class="form-check mb-3">
                        <input class="form-check-input" type="checkbox" name="is_active" id="is_active" <?= (int) $val('is_active', '1') ? 'checked' : '' ?>>
                        <label class="form-check-label" for="is_active">Account active</label>
                    </div>
                <?php endif; ?>
                <button class="btn btn-brand w-100"><i class="bi bi-save me-1"></i><?= $isEdit ? 'Update administrator' : 'Create administrator' ?></button>
            </div>
        </div>
    </div>
</form>
