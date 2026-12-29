<?php
/** @var array $services */
$errors = errors();
?>
<section class="page-hero">
    <div class="container">
        <nav><ol class="breadcrumb small mb-2"><li class="breadcrumb-item"><a href="<?= e(url('/')) ?>">Home</a></li><li class="breadcrumb-item active text-white-50">Request a Quotation</li></ol></nav>
        <h1>Request a Quotation</h1>
        <p class="mb-0" style="color:rgba(255,255,255,.85);max-width:680px">Tell us about your requirements and we will prepare a clear, itemised quotation for your project.</p>
    </div>
</section>

<section class="section">
    <div class="container">
        <div class="row g-5">
            <div class="col-lg-4">
                <span class="section-eyebrow">Why request a quote</span>
                <h2 class="section-title mt-2">A quotation built around your needs</h2>
                <ul class="list-unstyled d-grid gap-3 mt-3">
                    <li class="d-flex gap-2"><i class="bi bi-check-circle-fill mt-1" style="color:var(--aatech-blue)"></i><span class="small">Clear, itemised pricing with no hidden costs.</span></li>
                    <li class="d-flex gap-2"><i class="bi bi-check-circle-fill mt-1" style="color:var(--aatech-blue)"></i><span class="small">Solutions sized to your requirements and budget.</span></li>
                    <li class="d-flex gap-2"><i class="bi bi-check-circle-fill mt-1" style="color:var(--aatech-blue)"></i><span class="small">Options for installation, support and maintenance.</span></li>
                    <li class="d-flex gap-2"><i class="bi bi-check-circle-fill mt-1" style="color:var(--aatech-blue)"></i><span class="small">Response from a qualified engineer, not a call centre.</span></li>
                </ul>
                <div class="p-3 bg-soft rounded-3 mt-4 small">
                    <i class="bi bi-telephone-fill me-2" style="color:var(--aatech-blue)"></i><?= e(setting('company_phone', '')) ?><br>
                    <i class="bi bi-envelope-fill me-2 mt-2" style="color:var(--aatech-blue)"></i><?= e(setting('company_email', '')) ?>
                </div>
            </div>

            <div class="col-lg-8">
                <div class="card-brand p-4 p-md-5">
                    <h4 class="text-navy mb-3">Quotation request form</h4>
                    <form method="post" action="<?= e(url('request-quotation')) ?>" novalidate>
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
                                <label class="form-label">Phone number *</label>
                                <input type="text" name="phone" class="form-control <?= isset($errors['phone']) ? 'is-invalid' : '' ?>" value="<?= e(old('phone')) ?>" required>
                                <?= field_error($errors, 'phone') ?>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">Company / organisation</label>
                                <input type="text" name="company" class="form-control" value="<?= e(old('company')) ?>">
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">Service required</label>
                                <select name="service_id" class="form-select">
                                    <option value="">Select a service</option>
                                    <?php foreach ($services as $service): ?>
                                        <option value="<?= (int) $service['id'] ?>" <?= (string) old('service_id') === (string) $service['id'] ? 'selected' : '' ?>><?= e($service['title']) ?></option>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">Estimated budget</label>
                                <select name="budget" class="form-select">
                                    <option value="">Prefer not to say</option>
                                    <?php foreach (['Under ₦500,000', '₦500,000 - ₦2,000,000', '₦2,000,000 - ₦10,000,000', 'Above ₦10,000,000'] as $band): ?>
                                        <option value="<?= e($band) ?>" <?= old('budget') === $band ? 'selected' : '' ?>><?= e($band) ?></option>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">Timeline</label>
                                <select name="timeline" class="form-select">
                                    <option value="">Not sure yet</option>
                                    <?php foreach (['Immediately', 'Within 1 month', '1 - 3 months', '3+ months'] as $opt): ?>
                                        <option value="<?= e($opt) ?>" <?= old('timeline') === $opt ? 'selected' : '' ?>><?= e($opt) ?></option>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                            <div class="col-12">
                                <label class="form-label">Project details *</label>
                                <textarea name="message" rows="6" class="form-control <?= isset($errors['message']) ? 'is-invalid' : '' ?>" placeholder="Describe your requirements, site and any relevant details..." required><?= e(old('message')) ?></textarea>
                                <?= field_error($errors, 'message') ?>
                            </div>
                            <div class="col-12">
                                <button type="submit" class="btn btn-brand btn-lg"><i class="bi bi-file-earmark-text me-2"></i>Submit quotation request</button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</section>
