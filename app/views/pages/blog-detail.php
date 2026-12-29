<?php /** @var array $post @var array $recent */ ?>
<section class="page-hero">
    <div class="container">
        <nav><ol class="breadcrumb small mb-2">
            <li class="breadcrumb-item"><a href="<?= e(url('/')) ?>">Home</a></li>
            <li class="breadcrumb-item"><a href="<?= e(url('blog')) ?>">Blog</a></li>
            <li class="breadcrumb-item active text-white-50"><?= e($post['title']) ?></li>
        </ol></nav>
        <h1><?= e($post['title']) ?></h1>
        <div class="small mt-2" style="color:rgba(255,255,255,.85)">
            <i class="bi bi-calendar3 me-1"></i><?= e(format_date($post['published_at'] ?? $post['created_at'])) ?>
            <?php if ($post['category_name']): ?> &middot; <i class="bi bi-tag me-1"></i><?= e($post['category_name']) ?><?php endif; ?>
        </div>
    </div>
</section>

<section class="section">
    <div class="container">
        <?php if ($post['is_demo']): ?><div class="alert alert-warning"><i class="bi bi-info-circle me-2"></i>Demonstration article — sample content only.</div><?php endif; ?>
        <div class="row g-5">
            <div class="col-lg-8">
                <?php if (!empty($post['image_path'])): ?>
                    <img src="<?= e(upload_url($post['image_path'])) ?>" class="ratio-media mb-4" alt="<?= e($post['title']) ?>">
                <?php endif; ?>
                <div class="prose"><?= $post['content'] /* trusted admin HTML */ ?></div>
                <hr class="my-4">
                <a href="<?= e(url('blog')) ?>" class="btn btn-outline-brand"><i class="bi bi-arrow-left me-2"></i>Back to blog</a>
            </div>
            <div class="col-lg-4">
                <?php if ($recent): ?>
                    <div class="card-brand p-4">
                        <h6 class="text-navy">Recent articles</h6>
                        <ul class="list-unstyled small mb-0 d-grid gap-3">
                            <?php foreach ($recent as $item): ?>
                                <?php if ((int) $item['id'] === (int) $post['id']) { continue; } ?>
                                <li><a href="<?= e(url('blog/' . $item['slug'])) ?>"><?= e($item['title']) ?></a><div class="text-muted-2"><?= e(format_date($item['published_at'] ?? $item['created_at'])) ?></div></li>
                            <?php endforeach; ?>
                        </ul>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>
</section>
