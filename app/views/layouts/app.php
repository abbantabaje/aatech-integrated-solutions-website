<?php
/** @var string $content */
$companyName = setting('company_name', APP_NAME);
$logo        = setting('logo') ? upload_url(setting('logo')) : asset('assets/img/logo.svg');
$phone       = setting('company_phone', '+2348101014911');
$email       = setting('company_email', 'aatechsolutionltd@gmail.com');
$address     = setting('company_address', 'No. 10, Amadi Kurti Road, Rimi, Katsina State, Nigeria.');
$nav = [
    ['Home', ''],
    ['About Us', 'about'],
    ['Our Services', 'services'],
    ['Our Projects', 'projects'],
    ['Our Technology', 'technology'],
    ['Blog & News', 'blog'],
    ['Contact Us', 'contact'],
];
$title = isset($pageTitle) ? $pageTitle . ' | ' . $companyName : $companyName;
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= e($title) ?></title>
    <meta name="description" content="<?= e($metaDescription ?? setting('meta_description', '')) ?>">
    <meta name="keywords" content="<?= e(setting('meta_keywords', '')) ?>">
    <meta name="theme-color" content="#0a1f44">
    <meta property="og:title" content="<?= e($title) ?>">
    <meta property="og:description" content="<?= e($metaDescription ?? setting('meta_description', '')) ?>">
    <meta property="og:type" content="website">
    <meta property="og:url" content="<?= e(APP_URL . ($_SERVER['REQUEST_URI'] ?? '/')) ?>">
    <link rel="icon" href="<?= e(asset('assets/img/favicon.svg')) ?>" type="image/svg+xml">
    <link rel="canonical" href="<?= e(APP_URL . ($_SERVER['REQUEST_URI'] ?? '/')) ?>">
    <link rel="preconnect" href="https://cdn.jsdelivr.net">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <link href="<?= e(asset('assets/css/brand.css')) ?>" rel="stylesheet">
</head>
<body>
<nav class="navbar navbar-expand-lg site-nav sticky-top py-2">
    <div class="container">
        <a class="navbar-brand" href="<?= e(url('/')) ?>">
            <img src="<?= e($logo) ?>" alt="<?= e($companyName) ?>">
        </a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#mainNav" aria-label="Toggle navigation">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="mainNav">
            <ul class="navbar-nav ms-auto align-items-lg-center">
                <?php foreach ($nav as [$label, $path]): ?>
                    <li class="nav-item">
                        <a class="nav-link <?= is_active_path($path) ?>" href="<?= e(url($path)) ?>"><?= e($label) ?></a>
                    </li>
                <?php endforeach; ?>
                <li class="nav-item ms-lg-2 mt-2 mt-lg-0">
                    <a class="btn btn-brand px-3" href="<?= e(url('request-quotation')) ?>">Request a Quotation</a>
                </li>
            </ul>
        </div>
    </div>
</nav>

<main>
    <?php require BASE_PATH . '/app/views/partials/flash.php'; ?>
    <?= $content ?>
</main>

<footer class="site-footer">
    <div class="container">
        <div class="row g-4">
            <div class="col-lg-4">
                <img src="<?= e(setting('logo') ? upload_url(setting('logo')) : asset('assets/img/logo-light.svg')) ?>" alt="<?= e($companyName) ?>" style="height:46px" class="mb-3">
                <p class="small"><?= e(setting('about_intro', '')) ?></p>
                <p class="small mb-1"><i class="bi bi-patch-check-fill text-info me-2"></i><?= e(setting('company_type', '')) ?> &middot; <?= e(setting('company_rc', '')) ?></p>
                <div class="d-flex gap-2 mt-3">
                    <?php foreach (['social_facebook' => 'facebook', 'social_twitter' => 'twitter-x', 'social_linkedin' => 'linkedin', 'social_instagram' => 'instagram', 'social_github' => 'github'] as $key => $icon): ?>
                        <?php if (setting($key)): ?>
                            <a href="<?= e(setting($key)) ?>" class="btn btn-sm btn-outline-light-brand" target="_blank" rel="noopener"><i class="bi bi-<?= e($icon) ?>"></i></a>
                        <?php endif; ?>
                    <?php endforeach; ?>
                </div>
            </div>
            <div class="col-6 col-lg-2">
                <h6 class="mb-3">Company</h6>
                <ul class="list-unstyled small d-grid gap-2">
                    <li><a href="<?= e(url('about')) ?>">About Us</a></li>
                    <li><a href="<?= e(url('services')) ?>">Our Services</a></li>
                    <li><a href="<?= e(url('projects')) ?>">Our Projects</a></li>
                    <li><a href="<?= e(url('technology')) ?>">Our Technology</a></li>
                    <li><a href="<?= e(url('blog')) ?>">Blog &amp; News</a></li>
                </ul>
            </div>
            <div class="col-6 col-lg-3">
                <h6 class="mb-3">Get in Touch</h6>
                <ul class="list-unstyled small d-grid gap-2">
                    <li><a href="<?= e(url('contact')) ?>">Contact Us</a></li>
                    <li><a href="<?= e(url('request-quotation')) ?>">Request a Quotation</a></li>
                    <li><a href="<?= e(url('privacy-policy')) ?>">Privacy Policy</a></li>
                    <li><a href="<?= e(url('terms-and-conditions')) ?>">Terms &amp; Conditions</a></li>
                </ul>
            </div>
            <div class="col-lg-3">
                <h6 class="mb-3">Official Contact</h6>
                <ul class="list-unstyled small d-grid gap-3">
                    <li><i class="bi bi-geo-alt-fill text-info me-2"></i><?= e($address) ?></li>
                    <li><i class="bi bi-envelope-fill text-info me-2"></i><a href="mailto:<?= e($email) ?>"><?= e($email) ?></a></li>
                    <li><i class="bi bi-telephone-fill text-info me-2"></i><a href="tel:<?= e(preg_replace('/\s+/', '', $phone)) ?>"><?= e($phone) ?></a></li>
                    <li><i class="bi bi-clock-fill text-info me-2"></i><?= e(setting('contact_hours', 'Mon - Sat: 8:00 AM - 6:00 PM')) ?></li>
                </ul>
            </div>
        </div>
        <div class="footer-bottom d-flex flex-column flex-md-row justify-content-between gap-2">
            <span>&copy; <?= date('Y') ?> <?= e($companyName) ?>. All rights reserved. <?= e(setting('company_tagline', '')) ?></span>
            <span>Reg. <?= e(setting('company_rc', '')) ?> &middot; <?= e(setting('company_state', 'Katsina State')) ?>, <?= e(setting('company_country', 'Nigeria')) ?></span>
        </div>
    </div>
</footer>

<a class="whatsapp-float" href="<?= e(company_whatsapp_link('Hello AATech, I would like to make an enquiry.')) ?>" target="_blank" rel="noopener" aria-label="Chat on WhatsApp">
    <svg viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51l-.57-.01c-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347m-5.421 7.403h-.004a9.87 9.87 0 01-5.031-1.378l-.361-.214-3.741.982.998-3.648-.235-.374a9.86 9.86 0 01-1.51-5.26c.001-5.45 4.436-9.884 9.888-9.884 2.64 0 5.122 1.03 6.988 2.898a9.825 9.825 0 012.893 6.994c-.003 5.45-4.437 9.884-9.885 9.884m8.413-18.297A11.815 11.815 0 0012.05 0C5.495 0 .16 5.335.157 11.892c0 2.096.547 4.142 1.588 5.945L.057 24l6.305-1.654a11.882 11.882 0 005.683 1.448h.005c6.554 0 11.89-5.335 11.893-11.893a11.821 11.821 0 00-3.48-8.413z"/></svg>
</a>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script src="<?= e(asset('assets/js/main.js')) ?>"></script>
</body>
</html>
