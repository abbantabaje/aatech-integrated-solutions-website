<?php /** @var string $content */ ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= e(isset($pageTitle) ? $pageTitle . ' | ' . setting('company_short_name', 'AATech') . ' Admin' : 'Admin') ?></title>
    <meta name="robots" content="noindex, nofollow">
    <link rel="icon" href="<?= e(asset('assets/img/favicon.svg')) ?>" type="image/svg+xml">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <link href="<?= e(asset('assets/css/brand.css')) ?>" rel="stylesheet">
</head>
<body>
<div class="auth-wrap py-5">
    <div class="container" style="max-width: 460px">
        <div class="text-center mb-4">
            <img src="<?= e(setting('logo') ? upload_url(setting('logo')) : asset('assets/img/logo-light.svg')) ?>" alt="AATech" style="height:52px">
        </div>
        <div class="card auth-card">
            <div class="card-body p-4 p-md-5">
                <?php require BASE_PATH . '/app/views/partials/flash.php'; ?>
                <?= $content ?>
            </div>
        </div>
        <p class="text-center text-white-50 small mt-4 mb-0">
            <?= e(setting('company_name', APP_NAME)) ?><br>
            <a href="<?= e(url('/')) ?>" class="text-white-50">← Back to website</a>
        </p>
    </div>
</div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script src="<?= e(asset('assets/js/main.js')) ?>"></script>
</body>
</html>
