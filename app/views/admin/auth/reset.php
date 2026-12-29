<?php $errors = errors(); ?>
<h4 class="mb-1">Choose a new password</h4>
<p class="text-muted small mb-4">Your new password must be at least 8 characters.</p>
<form method="post" action="<?= e(url('admin/reset-password')) ?>" novalidate>
    <?= csrf_field() ?>
    <input type="hidden" name="token" value="<?= e($token) ?>">
    <div class="mb-3">
        <label class="form-label">New password</label>
        <input type="password" name="password" class="form-control <?= isset($errors['password']) ? 'is-invalid' : '' ?>" required autofocus>
        <?= field_error($errors, 'password') ?>
    </div>
    <div class="mb-3">
        <label class="form-label">Confirm password</label>
        <input type="password" name="password_confirmation" class="form-control" required>
    </div>
    <button type="submit" class="btn btn-brand w-100">Update password</button>
</form>
