<?php
/** Home page. @var array $services @var array $featuredProjects @var array $testimonials @var array $recentPosts */
$whyChoose    = json_decode((string) setting('why_choose', '[]'), true) ?: [];
$processSteps = json_decode((string) setting('process_steps', '[]'), true) ?: [];
$heroImage    = setting('hero_image')
    ? upload_url(setting('hero_image'))
    : 'https://core-normal.trae.ai/api/ide/v1/text_to_image?prompt=professional%20Nigerian%20technology%20engineers%20installing%20network%20cabling%20and%20CCTV%20systems%20in%20a%20modern%20server%20room%2C%20deep%20navy%20blue%20lighting%2C%20clean%20corporate%20photography%2C%20high%20detail&image_size=landscape_16_9';
?>
<section class="home-hero">
    <div class="hero-bg" style="background-image:url('<?= e($heroImage) ?>')"></div>
    <div class="overlay"></div>
    <div class="container">
        <div class="row align-items-center g-5">
            <div class="col-lg-7">
                <span class="eyebrow mb-3"><?= e(setting('hero_eyebrow', 'Integrated ICT & Engineering Solutions')) ?></span>
                <h1 class="mb-3"><?= e(setting('hero_title', 'Reliable technology solutions for modern organisations')) ?></h1>
                <p class="lead mb-4" style="color:rgba(255,255,255,.88);max-width:640px"><?= e(setting('hero_subtitle', '')) ?></p>
                <div class="d-flex flex-wrap gap-3">
                    <a href="<?= e(url('request-quotation')) ?>" class="btn btn-brand btn-lg">Request a Quotation</a>
                    <a href="<?= e(url('services')) ?>" class="btn btn-outline-light-brand btn-lg">Explore Our Services</a>
                </div>
                <div class="d-flex flex-wrap gap-4 mt-4 pt-2 small" style="color:rgba(255,255,255,.8)">
                    <span><i class="bi bi-patch-check-fill text-info me-2"></i><?= e(setting('company_type', '')) ?></span>
                    <span><i class="bi bi-award-fill text-info me-2"></i><?= e(setting('company_rc', '')) ?></span>
                    <span><i class="bi bi-geo-alt-fill text-info me-2"></i><?= e(setting('company_state', 'Katsina State')) ?>, <?= e(setting('company_country', 'Nigeria')) ?></span>
                </div>
            </div>
            <div class="col-lg-5">
                <div class="card border-0 shadow-lg" style="border-radius:18px">
                    <div class="card-body p-4">
                        <h5 class="mb-3"><i class="bi bi-lightning-charge-fill text-warning me-2"></i>Start your project</h5>
                        <p class="small text-muted-2">Tell us what you need and our team will get back to you with a practical solution and quotation.</p>
                        <div class="d-grid gap-2">
                            <a href="tel:<?= e(preg_replace('/\s+/', '', setting('company_phone', ''))) ?>" class="btn btn-navy"><i class="bi bi-telephone me-2"></i><?= e(setting('company_phone', '')) ?></a>
                            <a href="<?= e(company_whatsapp_link('Hello AATech, I would like to discuss a project.')) ?>" class="btn btn-whatsapp" target="_blank" rel="noopener"><i class="bi bi-whatsapp me-2"></i>Chat on WhatsApp</a>
                            <a href="<?= e(url('contact')) ?>" class="btn btn-outline-brand"><i class="bi bi-envelope me-2"></i>Send an enquiry</a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<section class="py-4 bg-navy">
    <div class="container">
        <div class="row text-center g-4">
            <div class="col-6 col-md-3"><div class="stat-num"><?= e(setting('stat_projects', '120')) ?>+</div><div class="small" style="color:rgba(255,255,255,.7)">Projects delivered</div></div>
            <div class="col-6 col-md-3"><div class="stat-num"><?= e(setting('stat_clients', '80')) ?>+</div><div class="small" style="color:rgba(255,255,255,.7)">Happy clients</div></div>
            <div class="col-6 col-md-3"><div class="stat-num"><?= e(setting('stat_years', '8')) ?>+</div><div class="small" style="color:rgba(255,255,255,.7)">Years of experience</div></div>
            <div class="col-6 col-md-3"><div class="stat-num"><?= e(setting('stat_support', '24/7')) ?></div><div class="small" style="color:rgba(255,255,255,.7)">Technical support</div></div>
        </div>
    </div>
</section>

<section class="section">
    <div class="container">
        <div class="row align-items-center g-5">
            <div class="col-lg-6">
                <span class="section-eyebrow">Who We Are</span>
                <h2 class="section-title mt-2">A trusted technology partner in Nigeria</h2>
                <p><?= e(setting('about_intro', '')) ?></p>
                <div class="row g-3 mt-2">
                    <div class="col-sm-6"><div class="p-3 bg-soft rounded-3 h-100"><i class="bi bi-bullseye text-brand" style="color:var(--aatech-blue)"></i><div class="fw-bold text-navy mt-2">Our Mission</div><div class="small text-muted-2"><?= e(setting('about_mission', '')) ?></div></div></div>
                    <div class="col-sm-6"><div class="p-3 bg-soft rounded-3 h-100"><i class="bi bi-eye" style="color:var(--aatech-blue)"></i><div class="fw-bold text-navy mt-2">Our Vision</div><div class="small text-muted-2"><?= e(setting('about_vision', '')) ?></div></div></div>
                </div>
                <a href="<?= e(url('about')) ?>" class="btn btn-outline-brand mt-4">Learn more about us</a>
            </div>
            <div class="col-lg-6">
                <img src="<?= e(asset('assets/img/logo.svg')) ?>" alt="" class="d-none">
                <div class="p-4 p-md-5 rounded-4 text-white" style="background:var(--aatech-gradient)">
                    <h4 class="text-white">Why organisations choose AATech</h4>
                    <div class="row g-3 mt-3">
                        <?php foreach ($whyChoose as $item): ?>
                            <div class="col-sm-6">
                                <div class="d-flex gap-2"><i class="bi bi-check-circle-fill text-info mt-1"></i>
                                    <div><div class="fw-semibold text-white"><?= e($item['title'] ?? '') ?></div><div class="small" style="color:rgba(255,255,255,.78)"><?= e($item['text'] ?? '') ?></div></div>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<section class="section bg-soft">
    <div class="container">
        <div class="text-center mb-5">
            <span class="section-eyebrow">Our Services</span>
            <h2 class="section-title mt-2">Integrated technology solutions</h2>
            <p class="text-muted-2 mx-auto" style="max-width:640px">From software and networking to security, power and emerging technology — we deliver everything your organisation needs under one accountable partner.</p>
        </div>
        <div class="row g-4">
            <?php foreach ($services as $service): ?>
                <div class="col-md-6 col-lg-4">
                    <a href="<?= e(url('services/' . $service['slug'])) ?>" class="text-decoration-none">
                        <div class="card-brand p-4">
                            <div class="service-icon mb-3"><i class="bi bi-<?= e($service['icon'] ?: 'gear') ?>"></i></div>
                            <h5 class="text-navy"><?= e($service['title']) ?></h5>
                            <p class="small text-muted-2 mb-3"><?= e($service['short_description']) ?></p>
                            <span class="fw-semibold" style="color:var(--aatech-blue)">Learn more <i class="bi bi-arrow-right"></i></span>
                        </div>
                    </a>
                </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<?php if ($featuredProjects): ?>
<section class="section">
    <div class="container">
        <div class="d-flex flex-wrap justify-content-between align-items-end mb-4 gap-3">
            <div>
                <span class="section-eyebrow">Our Work</span>
                <h2 class="section-title mt-2 mb-0">Featured projects</h2>
            </div>
            <a href="<?= e(url('projects')) ?>" class="btn btn-outline-brand">View all projects</a>
        </div>
        <div class="row g-4">
            <?php foreach ($featuredProjects as $project): ?>
                <div class="col-md-6 col-lg-4">
                    <a href="<?= e(url('projects/' . $project['slug'])) ?>" class="text-decoration-none">
                        <div class="card-brand overflow-hidden">
                            <?php if (!empty($project['cover_image'])): ?>
                                <img src="<?= e(upload_url($project['cover_image'])) ?>" class="project-thumb" alt="<?= e($project['title']) ?>">
                            <?php else: ?>
                                <div class="placeholder-media" style="border-radius:14px 14px 0 0"><i class="bi bi-<?= e($project['category_slug'] === 'software-development' ? 'code-slash' : 'diagram-3') ?>" style="font-size:2.5rem"></i></div>
                            <?php endif; ?>
                            <div class="p-4">
                                <?php if ($project['is_demo']): ?><span class="badge badge-demo mb-2">Demonstration</span>
                                <?php elseif ($project['category_name']): ?><span class="badge badge-cat mb-2"><?= e($project['category_name']) ?></span><?php endif; ?>
                                <h5 class="text-navy mb-2"><?= e($project['title']) ?></h5>
                                <p class="small text-muted-2 mb-0"><?= e($project['short_description']) ?></p>
                            </div>
                        </div>
                    </a>
                </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>
<?php endif; ?>

<section class="section bg-soft">
    <div class="container">
        <div class="text-center mb-5">
            <span class="section-eyebrow">How We Work</span>
            <h2 class="section-title mt-2">Our working process</h2>
        </div>
        <div class="row g-4">
            <?php foreach ($processSteps as $i => $step): ?>
                <div class="col-md-6 col-lg-3">
                    <div class="process-step">
                        <div class="num"><?= $i + 1 ?></div>
                        <h5 class="text-navy"><?= e($step['title'] ?? '') ?></h5>
                        <p class="small text-muted-2 mb-0"><?= e($step['text'] ?? '') ?></p>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<?php if ($testimonials): ?>
<section class="section">
    <div class="container">
        <div class="text-center mb-5">
            <span class="section-eyebrow">Testimonials</span>
            <h2 class="section-title mt-2">What our clients say</h2>
        </div>
        <div class="row g-4">
            <?php foreach ($testimonials as $t): ?>
                <div class="col-md-4">
                    <div class="card-brand p-4">
                        <div class="mb-2" style="color:#f5a623">
                            <?php for ($s = 0; $s < (int) $t['rating']; $s++): ?><i class="bi bi-star-fill"></i><?php endfor; ?>
                        </div>
                        <p class="small">“<?= e($t['content']) ?>”</p>
                        <div class="fw-semibold text-navy"><?= e($t['client_name']) ?></div>
                        <div class="small text-muted-2"><?= e(trim(($t['position'] ?? '') . ($t['company'] ? ', ' . $t['company'] : ''), ', ')) ?></div>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>
<?php endif; ?>

<?php if ($recentPosts): ?>
<section class="section bg-soft">
    <div class="container">
        <div class="d-flex flex-wrap justify-content-between align-items-end mb-4 gap-3">
            <div><span class="section-eyebrow">Insights</span><h2 class="section-title mt-2 mb-0">Latest from our blog</h2></div>
            <a href="<?= e(url('blog')) ?>" class="btn btn-outline-brand">Visit the blog</a>
        </div>
        <div class="row g-4">
            <?php foreach ($recentPosts as $post): ?>
                <div class="col-md-4">
                    <a href="<?= e(url('blog/' . $post['slug'])) ?>" class="text-decoration-none">
                        <div class="card-brand h-100 d-flex flex-column p-4">
                            <?php if ($post['is_demo']): ?><span class="badge badge-demo mb-2 align-self-start">Demonstration</span><?php endif; ?>
                            <h5 class="text-navy"><?= e($post['title']) ?></h5>
                            <p class="small text-muted-2 flex-grow-1"><?= e($post['excerpt'] ?: excerpt($post['content'], 120)) ?></p>
                            <span class="small text-muted-2"><i class="bi bi-calendar3 me-1"></i><?= e(format_date($post['published_at'] ?? $post['created_at'])) ?></span>
                        </div>
                    </a>
                </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>
<?php endif; ?>

<section class="section">
    <div class="container">
        <div class="p-4 p-md-5 rounded-4 text-white text-center" style="background:var(--aatech-gradient)">
            <h2 class="text-white mb-2">Ready to start your project?</h2>
            <p class="mb-4" style="color:rgba(255,255,255,.85);max-width:640px;margin:0 auto">Request a quotation today and let our team design the right solution for your organisation.</p>
            <div class="d-flex flex-wrap justify-content-center gap-3">
                <a href="<?= e(url('request-quotation')) ?>" class="btn btn-light btn-lg text-navy">Request a Quotation</a>
                <a href="<?= e(company_whatsapp_link('Hello AATech, I would like a quotation.')) ?>" class="btn btn-whatsapp btn-lg" target="_blank" rel="noopener"><i class="bi bi-whatsapp me-2"></i>WhatsApp Us</a>
            </div>
        </div>
    </div>
</section>
