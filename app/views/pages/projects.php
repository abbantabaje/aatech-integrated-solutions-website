<?php /** @var array $projects @var array $categories @var array $pagination @var ?string $activeCategory @var ?string $search */ ?>
<section class="page-hero">
    <div class="container">
        <nav><ol class="breadcrumb small mb-2"><li class="breadcrumb-item"><a href="<?= e(url('/')) ?>">Home</a></li><li class="breadcrumb-item active text-white-50">Our Projects</li></ol></nav>
        <h1>Our Projects</h1>
        <p class="mb-0" style="color:rgba(255,255,255,.85);max-width:700px">Explore our completed work and demonstration projects across software, networking, security, power and emerging technology.</p>
    </div>
</section>

<section class="section">
    <div class="container">
        <div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-4">
            <div class="d-flex flex-wrap gap-2">
                <a href="<?= e(url('projects')) ?>" class="btn btn-sm <?= !$activeCategory ? 'btn-brand' : 'btn-outline-brand' ?>">All</a>
                <?php foreach ($categories as $cat): ?>
                    <a href="<?= e(url('projects?category=' . $cat['slug'])) ?>" class="btn btn-sm <?= $activeCategory === $cat['slug'] ? 'btn-brand' : 'btn-outline-brand' ?>"><?= e($cat['name']) ?></a>
                <?php endforeach; ?>
            </div>
            <form class="d-flex" method="get" action="<?= e(url('projects')) ?>" style="max-width:320px">
                <?php if ($activeCategory): ?><input type="hidden" name="category" value="<?= e($activeCategory) ?>"><?php endif; ?>
                <input type="search" name="q" value="<?= e((string) $search) ?>" class="form-control form-control-sm" placeholder="Search projects...">
                <button class="btn btn-sm btn-navy ms-2" type="submit"><i class="bi bi-search"></i></button>
            </form>
        </div>

        <?php if (!$projects): ?>
            <div class="text-center py-5">
                <i class="bi bi-inbox" style="font-size:3rem;color:var(--aatech-grey-300)"></i>
                <p class="text-muted-2 mt-3 mb-0">No projects found. Please try a different category or search term.</p>
            </div>
        <?php else: ?>
            <div class="row g-4">
                <?php foreach ($projects as $project): ?>
                    <div class="col-md-6 col-lg-4">
                        <a href="<?= e(url('projects/' . $project['slug'])) ?>" class="text-decoration-none">
                            <div class="card-brand overflow-hidden h-100 d-flex flex-column">
                                <?php if (!empty($project['cover_image'])): ?>
                                    <img src="<?= e(upload_url($project['cover_image'])) ?>" class="project-thumb" alt="<?= e($project['title']) ?>">
                                <?php else: ?>
                                    <div class="placeholder-media" style="border-radius:14px 14px 0 0"><i class="bi bi-diagram-3" style="font-size:2.5rem"></i></div>
                                <?php endif; ?>
                                <div class="p-4 flex-grow-1 d-flex flex-column">
                                    <div class="mb-2">
                                        <?php if ($project['is_demo']): ?><span class="badge badge-demo">Demonstration</span>
                                        <?php elseif ($project['category_name']): ?><span class="badge badge-cat"><?= e($project['category_name']) ?></span><?php endif; ?>
                                    </div>
                                    <h5 class="text-navy"><?= e($project['title']) ?></h5>
                                    <p class="small text-muted-2 flex-grow-1"><?= e($project['short_description']) ?></p>
                                    <div class="small text-muted-2">
                                        <?php if ($project['completion_date']): ?><i class="bi bi-calendar3 me-1"></i><?= e(format_date($project['completion_date'], 'M Y')) ?><?php endif; ?>
                                    </div>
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
