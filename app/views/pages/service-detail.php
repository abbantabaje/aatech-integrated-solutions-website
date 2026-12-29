<?php /** @var array $service @var array $features @var array $otherServices */ ?>
<section class="page-hero">
    <div class="container">
        <nav><ol class="breadcrumb small mb-2">
            <li class="breadcrumb-item"><a href="<?= e(url('/')) ?>">Home</a></li>
            <li class="breadcrumb-item"><a href="<?= e(url('services')) ?>">Services</a></li>
            <li class="breadcrumb-item active text-white-50"><?= e($service['title']) ?></li>
        </ol></nav>
        <h1><?= e($service['title']) ?></h1>
        <p class="mb-0" style="color:rgba(255,255,255,.85);max-width:680px"><?= e($service['short_description']) ?></p>
    </div>
</section>

<section class="section">
    <div class="container">
        <div class="row g-5">
            <div class="col-lg-7">
                <?php if (!empty($service['image_path'])): ?>
                    <img src="<?= e(upload_url($service['image_path'])) ?>" class="ratio-media mb-4" alt="<?= e($service['title']) ?>">
                <?php endif; ?>
                <div class="prose"><?= $service['description'] /* trusted HTML authored by admins */ ?></div>

                <?php if ($features): ?>
                    <h4 class="text-navy mt-4 mb-3">What we offer</h4>
                    <div class="row g-2">
                        <?php foreach ($features as $feature): ?>
                            <div class="col-md-6">
                                <div class="d-flex align-items-start gap-2 small">
                                    <i class="bi bi-check-circle-fill mt-1" style="color:var(--aatech-blue)"></i>
                                    <span><?= e($feature['feature']) ?></span>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    </div>
                <?php endif; ?>
            </div>
            <div class="col-lg-5">
                <div class="card-brand p-4 mb-4">
                    <h5 class="text-navy">Request this service</h5>
                    <p class="small text-muted-2">Get a tailored quotation for <?= e($service['title']) ?>.</p>
                    <a href="<?= e(url('request-quotation')) ?>" class="btn btn-brand w-100 mb-2">Request a Quotation</a>
                    <a href="<?= e(company_whatsapp_link('Hello AATech, I am interested in ' . $service['title'] . '.')) ?>" class="btn btn-whatsapp w-100" target="_blank" rel="noopener"><i class="bi bi-whatsapp me-2"></i>WhatsApp Us</a>
                    <hr>
                    <div class="small"><i class="bi bi-telephone-fill me-2" style="color:var(--aatech-blue)"></i><?= e(setting('company_phone', '')) ?></div>
                    <div class="small mt-2"><i class="bi bi-envelope-fill me-2" style="color:var(--aatech-blue)"></i><?= e(setting('company_email', '')) ?></div>
                </div>
                <?php if ($otherServices): ?>
                    <div class="card-brand p-4">
                        <h6 class="text-navy">Other services</h6>
                        <ul class="list-unstyled small mb-0 d-grid gap-2">
                            <?php foreach (array_slice($otherServices, 0, 6) as $other): ?>
                                <li><a href="<?= e(url('services/' . $other['slug'])) ?>"><i class="bi bi-chevron-right small me-1"></i><?= e($other['title']) ?></a></li>
                            <?php endforeach; ?>
                        </ul>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>
</section>
