<h4 class="mb-1">Reset your password</h4>
<p class="text-muted small mb-4">Enter your email and we will send a reset link if the account exists.</p>
<form method="post" action="<?= e(url('admin/forgot-password')) ?>" novalidate>
    <?= csrf_field() ?>
    <div class="mb-3">
        <label class="form-label">Email address</label>
        <input type="email" name="email" class="form-control" required autofocus>
    </div>
    <button type="submit" class="btn btn-brand w-100">Send reset link</button>
</form>
<p class="text-center small mt-3 mb-0"><a href="<?= e(url('admin/login')) ?>">Back to sign in</a></p>
