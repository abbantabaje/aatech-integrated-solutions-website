<?php
/** @var array $services */
$errors = errors();
?>
<section class="page-hero">
    <div class="container">
        <nav><ol class="breadcrumb small mb-2"><li class="breadcrumb-item"><a href="<?= e(url('/')) ?>">Home</a></li><li class="breadcrumb-item active text-white-50">Contact Us</li></ol></nav>
        <h1>Contact Us</h1>
        <p class="mb-0" style="color:rgba(255,255,255,.85);max-width:680px">Speak to our team about your project, installation or support needs. We respond as quickly as possible.</p>
    </div>
</section>

<section class="section">
    <div class="container">
        <div class="row g-5">
            <div class="col-lg-5">
                <span class="section-eyebrow">Get in Touch</span>
                <h2 class="section-title mt-2">We would love to hear from you</h2>
                <div class="d-grid gap-3 mt-3">
                    <div class="d-flex gap-3"><div class="service-icon flex-shrink-0" style="width:46px;height:46px"><i class="bi bi-geo-alt"></i></div><div><div class="fw-semibold text-navy">Address</div><div class="small text-muted-2"><?= e(setting('company_address', '')) ?></div></div></div>
                    <div class="d-flex gap-3"><div class="service-icon flex-shrink-0" style="width:46px;height:46px"><i class="bi bi-envelope"></i></div><div><div class="fw-semibold text-navy">Email</div><a class="small" href="mailto:<?= e(setting('company_email', '')) ?>"><?= e(setting('company_email', '')) ?></a></div></div>
                    <div class="d-flex gap-3"><div class="service-icon flex-shrink-0" style="width:46px;height:46px"><i class="bi bi-telephone"></i></div><div><div class="fw-semibold text-navy">Phone</div><a class="small" href="tel:<?= e(preg_replace('/\s+/', '', setting('company_phone', ''))) ?>"><?= e(setting('company_phone', '')) ?></a></div></div>
                    <div class="d-flex gap-3"><div class="service-icon flex-shrink-0" style="width:46px;height:46px"><i class="bi bi-clock"></i></div><div><div class="fw-semibold text-navy">Working hours</div><div class="small text-muted-2"><?= e(setting('contact_hours', '')) ?></div></div></div>
                </div>
                <a href="<?= e(company_whatsapp_link('Hello AATech, I have an enquiry.')) ?>" class="btn btn-whatsapp mt-4" target="_blank" rel="noopener"><i class="bi bi-whatsapp me-2"></i>Chat on WhatsApp</a>

                <?php if (setting('map_embed')): ?>
                    <div class="mt-4 ratio ratio-4x3 rounded-3 overflow-hidden"><?= setting('map_embed') /* admin-provided embed */ ?></div>
                <?php endif; ?>
            </div>

            <div class="col-lg-7">
                <div class="card-brand p-4 p-md-5">
                    <h4 class="text-navy mb-3">Send us a message</h4>
                    <form method="post" action="<?= e(url('contact')) ?>" novalidate>
                        <?= csrf_field() ?>
                        <input type="text" name="website" class="d-none" tabindex="-1" autocomplete="off">
                        <div class="row g-3">
                            <div class="col-md-6">
                                <label class="form-label">Full name *</label>
                                <input type="text" name="name" class="form-control <?= isset($errors['name']) ? 'is-invalid' : '' ?>" value="<?= e(old('name')) ?>" required>
                                <?= field_error($errors, 'name') ?>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">Email address *</label>
                                <input type="email" name="email" class="form-control <?= isset($errors['email']) ? 'is-invalid' : '' ?>" value="<?= e(old('email')) ?>" required>
                                <?= field_error($errors, 'email') ?>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">Phone number</label>
                                <input type="text" name="phone" class="form-control" value="<?= e(old('phone')) ?>">
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">Company / organisation</label>
                                <input type="text" name="company" class="form-control" value="<?= e(old('company')) ?>">
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">Service of interest</label>
                                <select name="service_id" class="form-select">
                                    <option value="">General enquiry</option>
                                    <?php foreach ($services as $service): ?>
                                        <option value="<?= (int) $service['id'] ?>" <?= (string) old('service_id') === (string) $service['id'] ? 'selected' : '' ?>><?= e($service['title']) ?></option>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">Subject</label>
                                <input type="text" name="subject" class="form-control" value="<?= e(old('subject')) ?>">
                            </div>
                            <div class="col-12">
                                <label class="form-label">Message *</label>
                                <textarea name="message" rows="5" class="form-control <?= isset($errors['message']) ? 'is-invalid' : '' ?>" required><?= e(old('message')) ?></textarea>
                                <?= field_error($errors, 'message') ?>
                            </div>
                            <div class="col-12">
                                <button type="submit" class="btn btn-brand btn-lg"><i class="bi bi-send me-2"></i>Send message</button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</section>
