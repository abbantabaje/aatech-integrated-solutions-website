<section class="page-hero">
    <div class="container">
        <nav><ol class="breadcrumb small mb-2"><li class="breadcrumb-item"><a href="<?= e(url('/')) ?>">Home</a></li><li class="breadcrumb-item active text-white-50">About Us</li></ol></nav>
        <h1>About <?= e(setting('company_name', APP_NAME)) ?></h1>
        <p class="mb-0" style="color:rgba(255,255,255,.85);max-width:680px">A Nigerian technology company delivering reliable, affordable and innovative solutions.</p>
    </div>
</section>

<section class="section">
    <div class="container">
        <div class="row g-5">
            <div class="col-lg-7">
                <span class="section-eyebrow">Our Story</span>
                <h2 class="section-title mt-2">Who we are</h2>
                <p class="prose"><?= e(setting('about_intro', '')) ?></p>
                <p class="prose">We serve businesses, healthcare institutions, educational institutions, government organisations and individuals — delivering practical technology solutions that improve productivity, security, connectivity and business operations.</p>
                <div class="row g-3 mt-4">
                    <div class="col-sm-6"><div class="p-3 bg-soft rounded-3"><div class="fw-bold text-navy"><i class="bi bi-bullseye me-2" style="color:var(--aatech-blue)"></i>Our Mission</div><div class="small text-muted-2 mt-1"><?= e(setting('about_mission', '')) ?></div></div></div>
                    <div class="col-sm-6"><div class="p-3 bg-soft rounded-3"><div class="fw-bold text-navy"><i class="bi bi-eye me-2" style="color:var(--aatech-blue)"></i>Our Vision</div><div class="small text-muted-2 mt-1"><?= e(setting('about_vision', '')) ?></div></div></div>
                </div>
            </div>
            <div class="col-lg-5">
                <div class="card-brand p-4">
                    <h5 class="text-navy mb-3">Company registration</h5>
                    <dl class="row small mb-0">
                        <dt class="col-5 text-muted-2">Company name</dt><dd class="col-7"><?= e(setting('company_name', '')) ?></dd>
                        <dt class="col-5 text-muted-2">CAC reg. number</dt><dd class="col-7"><?= e(setting('company_rc', '')) ?></dd>
                        <dt class="col-5 text-muted-2">Company type</dt><dd class="col-7"><?= e(setting('company_type', '')) ?></dd>
                        <dt class="col-5 text-muted-2">Registration date</dt><dd class="col-7"><?= e(format_date(setting('company_reg_date', ''))) ?></dd>
                        <dt class="col-5 text-muted-2">Status</dt><dd class="col-7"><span class="badge bg-success-subtle text-success"><?= e(setting('company_status', '')) ?></span></dd>
                        <dt class="col-5 text-muted-2">Director</dt><dd class="col-7"><?= e(setting('director_name', '')) ?></dd>
                        <dt class="col-5 text-muted-2">State</dt><dd class="col-7"><?= e(setting('company_state', '')) ?>, <?= e(setting('company_country', '')) ?></dd>
                        <dt class="col-5 text-muted-2">Address</dt><dd class="col-7"><?= e(setting('company_address', '')) ?></dd>
                    </dl>
                    <hr>
                    <a href="<?= e(url('contact')) ?>" class="btn btn-brand w-100"><i class="bi bi-envelope me-2"></i>Contact us</a>
                </div>
            </div>
        </div>
    </div>
</section>

<section class="section bg-soft">
    <div class="container">
        <div class="text-center mb-5"><span class="section-eyebrow">Our Values</span><h2 class="section-title mt-2">What drives us</h2></div>
        <div class="row g-4">
            <?php
            $values = [
                ['bi-shield-check', 'Reliability', 'We deliver solutions that work and keep working, backed by dependable support.'],
                ['bi-lightbulb', 'Innovation', 'We adopt practical, modern technology that creates real value for our clients.'],
                ['bi-hand-thumbs-up', 'Integrity', 'We communicate honestly about what is implemented, planned and possible.'],
                ['bi-people', 'Partnership', 'We build long-term relationships and grow alongside the organisations we serve.'],
            ];
            foreach ($values as [$icon, $title, $text]): ?>
                <div class="col-md-6 col-lg-3">
                    <div class="card-brand p-4 h-100">
                        <div class="service-icon mb-3"><i class="bi <?= e($icon) ?>"></i></div>
                        <h5 class="text-navy"><?= e($title) ?></h5>
                        <p class="small text-muted-2 mb-0"><?= e($text) ?></p>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<section class="section">
    <div class="container text-center">
        <h2 class="section-title">Let's build something reliable together</h2>
        <p class="text-muted-2 mb-4">Discuss your project with our team today.</p>
        <div class="d-flex flex-wrap justify-content-center gap-3">
            <a href="<?= e(url('request-quotation')) ?>" class="btn btn-brand btn-lg">Request a Quotation</a>
            <a href="<?= e(url('projects')) ?>" class="btn btn-outline-brand btn-lg">See our projects</a>
        </div>
    </div>
</section>
