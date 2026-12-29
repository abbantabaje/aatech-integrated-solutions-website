<?php /** @var array $posts @var array $pagination @var array $categories @var ?string $activeCategory */ ?>
<section class="page-hero">
    <div class="container">
        <nav><ol class="breadcrumb small mb-2"><li class="breadcrumb-item"><a href="<?= e(url('/')) ?>">Home</a></li><li class="breadcrumb-item active text-white-50">Blog &amp; News</li></ol></nav>
        <h1>Blog &amp; News</h1>
        <p class="mb-0" style="color:rgba(255,255,255,.85);max-width:700px">Company updates, announcements and practical technology insights.</p>
    </div>
</section>

<section class="section">
    <div class="container">
        <?php if ($categories): ?>
            <div class="d-flex flex-wrap gap-2 mb-4">
                <a href="<?= e(url('blog')) ?>" class="btn btn-sm <?= !$activeCategory ? 'btn-brand' : 'btn-outline-brand' ?>">All</a>
                <?php foreach ($categories as $cat): ?>
                    <a href="<?= e(url('blog?category=' . $cat['slug'])) ?>" class="btn btn-sm <?= $activeCategory === $cat['slug'] ? 'btn-brand' : 'btn-outline-brand' ?>"><?= e($cat['name']) ?></a>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>

        <?php if (!$posts): ?>
            <div class="text-center py-5"><i class="bi bi-journal-x" style="font-size:3rem;color:var(--aatech-grey-300)"></i><p class="text-muted-2 mt-3">No articles published yet. Please check back soon.</p></div>
        <?php else: ?>
            <div class="row g-4">
                <?php foreach ($posts as $post): ?>
                    <div class="col-md-6 col-lg-4">
                        <a href="<?= e(url('blog/' . $post['slug'])) ?>" class="text-decoration-none">
                            <div class="card-brand overflow-hidden h-100 d-flex flex-column">
                                <?php if (!empty($post['image_path'])): ?>
                                    <img src="<?= e(upload_url($post['image_path'])) ?>" class="project-thumb" alt="<?= e($post['title']) ?>">
                                <?php else: ?>
                                    <div class="placeholder-media" style="border-radius:14px 14px 0 0"><i class="bi bi-journal-text" style="font-size:2.5rem"></i></div>
                                <?php endif; ?>
                                <div class="p-4 flex-grow-1 d-flex flex-column">
                                    <div class="mb-2">
                                        <?php if ($post['is_demo']): ?><span class="badge badge-demo">Demonstration</span>
                                        <?php elseif ($post['category_name']): ?><span class="badge badge-cat"><?= e($post['category_name']) ?></span><?php endif; ?>
                                    </div>
                                    <h5 class="text-navy"><?= e($post['title']) ?></h5>
                                    <p class="small text-muted-2 flex-grow-1"><?= e($post['excerpt'] ?: excerpt($post['content'], 130)) ?></p>
                                    <div class="small text-muted-2"><i class="bi bi-calendar3 me-1"></i><?= e(format_date($post['published_at'] ?? $post['created_at'])) ?></div>
                                </div>
                            </div>
                        </a>
                    </div>
                <?php endforeach; ?>
            </div>
            <?php $pagination = $pagination; require BASE_PATH . '/app/views/partials/pagination.php'; ?>
        <?php endif; ?>
    </div>
</section>
