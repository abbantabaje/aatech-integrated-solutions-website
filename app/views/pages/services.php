<section class="page-hero">
    <div class="container">
        <nav><ol class="breadcrumb small mb-2"><li class="breadcrumb-item"><a href="<?= e(url('/')) ?>">Home</a></li><li class="breadcrumb-item active text-white-50">Our Services</li></ol></nav>
        <h1>Our Services</h1>
        <p class="mb-0" style="color:rgba(255,255,255,.85);max-width:700px">Software, networking, security, power, IT support, drone technology and artificial intelligence — delivered by one accountable team.</p>
    </div>
</section>

<section class="section">
    <div class="container">
        <div class="row g-4">
            <?php foreach ($services as $service): ?>
                <div class="col-md-6">
                    <div class="card-brand p-4 h-100 d-flex flex-column">
                        <div class="d-flex align-items-start gap-3">
                            <div class="service-icon flex-shrink-0"><i class="bi bi-<?= e($service['icon'] ?: 'gear') ?>"></i></div>
                            <div>
                                <h4 class="text-navy mb-1"><?= e($service['title']) ?></h4>
                                <p class="small text-muted-2 mb-0"><?= e($service['short_description']) ?></p>
                            </div>
                        </div>
                        <div class="mt-3 flex-grow-1">
                            <a href="<?= e(url('services/' . $service['slug'])) ?>" class="btn btn-sm btn-outline-brand">View details <i class="bi bi-arrow-right"></i></a>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<section class="section bg-soft">
    <div class="container text-center">
        <h2 class="section-title">Need a tailored solution?</h2>
        <p class="text-muted-2 mb-4">Tell us your requirements and we will design the right solution for you.</p>
        <a href="<?= e(url('request-quotation')) ?>" class="btn btn-brand btn-lg">Request a Quotation</a>
    </div>
</section>
