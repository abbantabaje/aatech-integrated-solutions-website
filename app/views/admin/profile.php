<?php $errors = errors(); ?>
<div class="row g-3">
    <div class="col-lg-6">
        <div class="admin-card p-3 p-md-4">
            <h6 class="mb-3">Profile details</h6>
            <form method="post" action="<?= e(url('admin/profile')) ?>">
                <?= csrf_field() ?>
                <div class="mb-3">
                    <label class="form-label">Name</label>
                    <input type="text" name="name" class="form-control <?= isset($errors['name']) ? 'is-invalid' : '' ?>" value="<?= e($user['name']) ?>" required>
                    <?= field_error($errors, 'name') ?>
                </div>
                <div class="mb-3">
                    <label class="form-label">Email</label>
                    <input type="email" name="email" class="form-control <?= isset($errors['email']) ? 'is-invalid' : '' ?>" value="<?= e($user['email']) ?>" required>
                    <?= field_error($errors, 'email') ?>
                </div>
                <div class="mb-3">
                    <label class="form-label">Role</label>
                    <input type="text" class="form-control" value="<?= e(ucfirst($user['role'])) ?>" disabled>
                </div>
                <button class="btn btn-brand">Save changes</button>
            </form>
        </div>
    </div>
    <div class="col-lg-6">
        <div class="admin-card p-3 p-md-4">
            <h6 class="mb-3">Change password</h6>
            <form method="post" action="<?= e(url('admin/profile/password')) ?>">
                <?= csrf_field() ?>
                <div class="mb-3">
                    <label class="form-label">Current password</label>
                    <input type="password" name="current_password" class="form-control" required>
                </div>
                <div class="mb-3">
                    <label class="form-label">New password</label>
                    <input type="password" name="password" class="form-control <?= isset($errors['password']) ? 'is-invalid' : '' ?>" required>
                    <?= field_error($errors, 'password') ?>
                </div>
                <div class="mb-3">
                    <label class="form-label">Confirm new password</label>
                    <input type="password" name="password_confirmation" class="form-control" required>
                </div>
                <button class="btn btn-navy">Update password</button>
            </form>
        </div>
    </div>
</div>
