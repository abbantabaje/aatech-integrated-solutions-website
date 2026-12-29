<?php $errors = errors(); ?>
<h4 class="mb-1">Administrator Login</h4>
<p class="text-muted small mb-4">Sign in to manage your website.</p>
<form method="post" action="<?= e(url('admin/login')) ?>" novalidate>
    <?= csrf_field() ?>
    <div class="mb-3">
        <label class="form-label">Email address</label>
        <div class="input-group">
            <span class="input-group-text bg-white"><i class="bi bi-envelope"></i></span>
            <input type="email" name="email" class="form-control <?= isset($errors['email']) ? 'is-invalid' : '' ?>" value="<?= e(old('email')) ?>" required autofocus>
        </div>
        <?php if (!empty($errors['email'])): ?><div class="text-danger small mt-1"><?= e($errors['email']) ?></div><?php endif; ?>
    </div>
    <div class="mb-3">
        <label class="form-label">Password</label>
        <div class="input-group">
            <span class="input-group-text bg-white"><i class="bi bi-lock"></i></span>
            <input type="password" name="password" class="form-control" required>
        </div>
    </div>
    <div class="d-flex justify-content-between align-items-center mb-3">
        <div class="form-check">
            <input class="form-check-input" type="checkbox" id="showpw" onclick="var p=document.querySelector('input[name=password]');p.type=p.type==='password'?'text':'password'">
            <label class="form-check-label small" for="showpw">Show password</label>
        </div>
        <a href="<?= e(url('admin/forgot-password')) ?>" class="small">Forgot password?</a>
    </div>
    <button type="submit" class="btn btn-brand w-100"><i class="bi bi-box-arrow-in-right me-2"></i>Sign in</button>
</form>
