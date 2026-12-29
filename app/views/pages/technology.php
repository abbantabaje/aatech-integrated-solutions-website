<section class="page-hero">
    <div class="container">
        <nav><ol class="breadcrumb small mb-2"><li class="breadcrumb-item"><a href="<?= e(url('/')) ?>">Home</a></li><li class="breadcrumb-item active text-white-50">Our Technology</li></ol></nav>
        <h1>Our Technology</h1>
        <p class="mb-0" style="color:rgba(255,255,255,.85);max-width:700px">The platforms, tools and standards we use to build reliable, maintainable solutions.</p>
    </div>
</section>

<section class="section">
    <div class="container">
        <div class="row g-5">
            <div class="col-lg-6">
                <span class="section-eyebrow">Technology Stack</span>
                <h2 class="section-title mt-2">Built on proven, maintainable technology</h2>
                <p class="text-muted-2">We choose technologies that are stable, widely supported and easy to maintain — so your systems keep working and remain easy to extend.</p>
                <?php
                $stack = [
                    ['Frontend', ['HTML5', 'CSS3', 'JavaScript', 'Bootstrap']],
                    ['Backend', ['PHP', 'MySQL', 'REST APIs']],
                    ['Networking', ['MikroTik', 'CAT6 structured cabling', 'Starlink', 'Wi-Fi / Hotspots']],
                    ['Security & Power', ['IP / Analogue CCTV', 'NVR & DVR', 'Solar panels', 'Inverters & batteries']],
                    ['Emerging', ['Drone / Pixhawk', 'QGroundControl', 'AI integration', 'Automation']],
                ];
                foreach ($stack as [$group, $items]): ?>
                    <div class="mb-3">
                        <div class="fw-bold text-navy mb-2"><?= e($group) ?></div>
                        <div class="d-flex flex-wrap gap-2">
                            <?php foreach ($items as $item): ?><span class="badge badge-cat px-3 py-2"><?= e($item) ?></span><?php endforeach; ?>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
            <div class="col-lg-6">
                <div class="p-4 p-md-5 rounded-4 text-white h-100" style="background:var(--aatech-gradient)">
                    <h4 class="text-white mb-3">Our engineering principles</h4>
                    <ul class="list-unstyled d-grid gap-3 mb-0">
                        <?php
                        $principles = [
                            ['Clean, reusable code', 'We write maintainable code with clear structure and documentation.'],
                            ['Security by default', 'Hashed passwords, CSRF protection, secure uploads and prepared statements.'],
                            ['Performance aware', 'Fast-loading pages, optimised assets and efficient database queries.'],
                            ['Scalable foundations', 'Architectures that grow with your organisation and its data.'],
                        ];
                        foreach ($principles as [$t, $d]): ?>
                            <li class="d-flex gap-3"><i class="bi bi-check-circle-fill text-info mt-1"></i><div><div class="fw-semibold text-white"><?= e($t) ?></div><div class="small" style="color:rgba(255,255,255,.78)"><?= e($d) ?></div></div></li>
                        <?php endforeach; ?>
                    </ul>
                </div>
            </div>
        </div>
    </div>
</section>

<section class="section bg-soft">
    <div class="container">
        <div class="text-center mb-5"><span class="section-eyebrow">Capabilities</span><h2 class="section-title mt-2">Technology applied across our services</h2></div>
        <div class="row g-4">
            <?php foreach ($services as $service): ?>
                <div class="col-md-6 col-lg-4">
                    <div class="card-brand p-4 h-100">
                        <div class="service-icon mb-3"><i class="bi bi-<?= e($service['icon'] ?: 'gear') ?>"></i></div>
                        <h5 class="text-navy"><?= e($service['title']) ?></h5>
                        <p class="small text-muted-2 mb-0"><?= e($service['short_description']) ?></p>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>
