<?php
/** @var string $content */
$user   = current_user();
$path   = trim(parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH) ?? '/', '/');
$base   = trim((string) parse_url(APP_URL, PHP_URL_PATH), '/');
if ($base !== '' && str_starts_with($path, $base)) {
    $path = trim(substr($path, strlen($base)), '/');
}
$active = static fn (string $prefix): string => ($path === $prefix || str_starts_with($path, $prefix . '/')) ? 'active' : '';
$newEnquiries = (int) \App\Core\Database::scalar("SELECT COUNT(*) FROM enquiries WHERE status = 'new'");
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= e(isset($pageTitle) ? $pageTitle . ' | AATech Admin' : 'AATech Admin') ?></title>
    <meta name="robots" content="noindex, nofollow">
    <link rel="icon" href="<?= e(asset('assets/img/favicon.svg')) ?>" type="image/svg+xml">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <link href="<?= e(asset('assets/css/brand.css')) ?>" rel="stylesheet">
</head>
<body class="admin-body">
<aside class="admin-sidebar">
    <a href="<?= e(url('admin')) ?>" class="brand"><img src="<?= e(setting('logo') ? upload_url(setting('logo')) : asset('assets/img/logo-light.svg')) ?>" alt="AATech" style="height:40px"></a>
    <nav>
        <a href="<?= e(url('admin')) ?>" class="<?= $path === 'admin' ? 'active' : '' ?>"><i class="bi bi-speedometer2"></i> Dashboard</a>
        <div class="nav-section">Portfolio</div>
        <a href="<?= e(url('admin/projects')) ?>" class="<?= $active('admin/projects') ?>"><i class="bi bi-kanban"></i> Projects</a>
        <a href="<?= e(url('admin/services')) ?>" class="<?= $active('admin/services') ?>"><i class="bi bi-grid-1x2"></i> Services</a>
        <a href="<?= e(url('admin/categories')) ?>" class="<?= $active('admin/categories') ?>"><i class="bi bi-tags"></i> Categories</a>
        <div class="nav-section">Website</div>
        <a href="<?= e(url('admin/content/homepage')) ?>" class="<?= $active('admin/content/homepage') ?>"><i class="bi bi-house-gear"></i> Homepage</a>
        <a href="<?= e(url('admin/content/company')) ?>" class="<?= $active('admin/content/company') ?>"><i class="bi bi-building"></i> Company Info</a>
        <a href="<?= e(url('admin/content/contact')) ?>" class="<?= $active('admin/content/contact') ?>"><i class="bi bi-telephone"></i> Contact Info</a>
        <a href="<?= e(url('admin/content/social')) ?>" class="<?= $active('admin/content/social') ?>"><i class="bi bi-share"></i> Social Links</a>
        <a href="<?= e(url('admin/content/pages')) ?>" class="<?= $active('admin/content/pages') ?>"><i class="bi bi-file-text"></i> Legal Pages</a>
        <a href="<?= e(url('admin/blog')) ?>" class="<?= $active('admin/blog') ?>"><i class="bi bi-journal-text"></i> Blog &amp; News</a>
        <a href="<?= e(url('admin/testimonials')) ?>" class="<?= $active('admin/testimonials') ?>"><i class="bi bi-chat-quote"></i> Testimonials</a>
        <div class="nav-section">Customers</div>
        <a href="<?= e(url('admin/enquiries')) ?>" class="<?= $active('admin/enquiries') ?>">
            <i class="bi bi-inbox"></i> Enquiries
            <?php if ($newEnquiries > 0): ?><span class="badge bg-danger ms-auto"><?= $newEnquiries ?></span><?php endif; ?>
        </a>
        <?php if ($user && $user['role'] === 'admin'): ?>
            <div class="nav-section">System</div>
            <a href="<?= e(url('admin/users')) ?>" class="<?= $active('admin/users') ?>"><i class="bi bi-people"></i> Administrators</a>
        <?php endif; ?>
    </nav>
</aside>

<div class="admin-main">
    <header class="admin-topbar px-3 px-md-4 py-3 d-flex align-items-center justify-content-between sticky-top">
        <div class="d-flex align-items-center gap-3">
            <button class="btn btn-sm btn-outline-secondary d-lg-none" data-admin-toggle><i class="bi bi-list"></i></button>
            <h1 class="h5 mb-0"><?= e($pageTitle ?? 'Dashboard') ?></h1>
        </div>
        <div class="d-flex align-items-center gap-3">
            <a href="<?= e(url('/')) ?>" target="_blank" class="btn btn-sm btn-outline-secondary d-none d-md-inline-flex"><i class="bi bi-box-arrow-up-right me-1"></i> View site</a>
            <div class="dropdown">
                <button class="btn btn-sm btn-light border dropdown-toggle" data-bs-toggle="dropdown">
                    <i class="bi bi-person-circle me-1"></i> <?= e($user['name'] ?? 'Admin') ?>
                </button>
                <ul class="dropdown-menu dropdown-menu-end">
                    <li><span class="dropdown-item-text small text-muted"><?= e(ucfirst($user['role'] ?? '')) ?></span></li>
                    <li><a class="dropdown-item" href="<?= e(url('admin/profile')) ?>"><i class="bi bi-person-gear me-2"></i>My Profile</a></li>
                    <li><hr class="dropdown-divider"></li>
                    <li>
                        <form method="post" action="<?= e(url('admin/logout')) ?>">
                            <?= csrf_field() ?>
                            <button class="dropdown-item text-danger" type="submit"><i class="bi bi-box-arrow-right me-2"></i>Sign out</button>
                        </form>
                    </li>
                </ul>
            </div>
        </div>
    </header>

    <div class="p-3 p-md-4">
        <?php require BASE_PATH . '/app/views/partials/flash.php'; ?>
        <?= $content ?>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script src="<?= e(asset('assets/js/main.js')) ?>"></script>
</body>
</html>
