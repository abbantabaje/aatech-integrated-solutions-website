<?php /** @var array $project @var array $technologies @var array $related */ ?>
<section class="page-hero">
    <div class="container">
        <nav><ol class="breadcrumb small mb-2">
            <li class="breadcrumb-item"><a href="<?= e(url('/')) ?>">Home</a></li>
            <li class="breadcrumb-item"><a href="<?= e(url('projects')) ?>">Projects</a></li>
            <li class="breadcrumb-item active text-white-50"><?= e($project['title']) ?></li>
        </ol></nav>
        <h1><?= e($project['title']) ?></h1>
        <div class="d-flex flex-wrap gap-2 mt-2">
            <?php if ($project['is_demo']): ?><span class="badge badge-demo">Demonstration project</span><?php endif; ?>
            <?php if ($project['category_name']): ?><span class="badge bg-light text-navy"><?= e($project['category_name']) ?></span><?php endif; ?>
            <?php if ($project['is_featured']): ?><span class="badge bg-warning text-dark">Featured</span><?php endif; ?>
        </div>
    </div>
</section>

<section class="section">
    <div class="container">
        <?php if ($project['is_demo']): ?>
            <div class="alert alert-warning"><i class="bi bi-info-circle me-2"></i>This is a demonstration entry, not a real delivered project. It illustrates how completed work will be presented.</div>
        <?php endif; ?>
        <div class="row g-5">
            <div class="col-lg-8">
                <?php if ($project['images']): ?>
                    <div class="row g-2 mb-4">
                        <?php foreach ($project['images'] as $i => $image): ?>
                            <div class="col-6 <?= $i === 0 ? 'col-md-12' : 'col-md-6' ?>">
                                <img src="<?= e(upload_url($image['file_path'])) ?>" class="ratio-media" alt="<?= e($image['caption'] ?: $project['title']) ?>">
                            </div>
                        <?php endforeach; ?>
                    </div>
                <?php else: ?>
                    <div class="placeholder-media mb-4"><i class="bi bi-images" style="font-size:3rem"></i></div>
                <?php endif; ?>

                <div class="prose"><?= $project['description'] /* trusted admin HTML */ ?></div>

                <?php if ($project['videos']): ?>
                    <h4 class="text-navy mt-4">Project media</h4>
                    <div class="row g-3">
                        <?php foreach ($project['videos'] as $video): ?>
                            <div class="col-md-6">
                                <?php if (!empty($video['file_path'])): ?>
                                    <video class="w-100 rounded-3" controls preload="metadata">
                                        <source src="<?= e(upload_url($video['file_path'])) ?>">
                                    </video>
                                <?php elseif (!empty($video['embed_url'])): ?>
                                    <div class="ratio ratio-16x9 rounded-3 overflow-hidden">
                                        <iframe src="<?= e($video['embed_url']) ?>" title="<?= e($video['title'] ?: 'Project video') ?>" allowfullscreen loading="lazy"></iframe>
                                    </div>
                                <?php endif; ?>
                            </div>
                        <?php endforeach; ?>
                    </div>
                <?php endif; ?>
            </div>

            <div class="col-lg-4">
                <div class="card-brand p-4 mb-4">
                    <h5 class="text-navy mb-3">Project details</h5>
                    <dl class="row small mb-0">
                        <?php if ($project['category_name']): ?><dt class="col-5 text-muted-2">Category</dt><dd class="col-7"><?= e($project['category_name']) ?></dd><?php endif; ?>
                        <?php if ($project['completion_date']): ?><dt class="col-5 text-muted-2">Completed</dt><dd class="col-7"><?= e(format_date($project['completion_date'])) ?></dd><?php endif; ?>
                        <?php if ($project['location']): ?><dt class="col-5 text-muted-2">Location</dt><dd class="col-7"><?= e($project['location']) ?></dd><?php endif; ?>
                        <?php if ($project['client_name'] && $project['client_authorised']): ?><dt class="col-5 text-muted-2">Client</dt><dd class="col-7"><?= e($project['client_name']) ?></dd>
                        <?php elseif ($project['client_name']): ?><dt class="col-5 text-muted-2">Industry</dt><dd class="col-7"><?= e($project['client_name']) ?></dd><?php endif; ?>
                        <dt class="col-5 text-muted-2">Status</dt><dd class="col-7"><span class="badge bg-success-subtle text-success"><?= e(ucfirst($project['status'])) ?></span></dd>
                    </dl>

                    <?php if ($technologies): ?>
                        <hr>
                        <div class="fw-semibold text-navy mb-2 small">Technologies used</div>
                        <div class="d-flex flex-wrap gap-2">
                            <?php foreach ($technologies as $tech): ?><span class="badge badge-cat"><?= e($tech) ?></span><?php endforeach; ?>
                        </div>
                    <?php endif; ?>

                    <?php if ($project['live_url'] || $project['github_url']): ?>
                        <hr>
                        <div class="d-grid gap-2">
                            <?php if ($project['live_url']): ?><a href="<?= e($project['live_url']) ?>" target="_blank" rel="noopener" class="btn btn-brand btn-sm"><i class="bi bi-box-arrow-up-right me-2"></i>View live project</a><?php endif; ?>
                            <?php if ($project['github_url']): ?><a href="<?= e($project['github_url']) ?>" target="_blank" rel="noopener" class="btn btn-navy btn-sm"><i class="bi bi-github me-2"></i>View source code</a><?php endif; ?>
                        </div>
                    <?php endif; ?>
                </div>

                <div class="card-brand p-4">
                    <h6 class="text-navy">Have a similar project?</h6>
                    <p class="small text-muted-2">Request a quotation and we will design a solution for you.</p>
                    <a href="<?= e(url('request-quotation')) ?>" class="btn btn-brand w-100">Request a Quotation</a>
                </div>
            </div>
        </div>

        <?php
        $others = array_values(array_filter($related, static fn ($p) => (int) $p['id'] !== (int) $project['id']));
        if ($others): ?>
            <hr class="my-5">
            <h4 class="text-navy mb-4">More projects</h4>
            <div class="row g-4">
                <?php foreach (array_slice($others, 0, 3) as $other): ?>
                    <div class="col-md-4">
                        <a href="<?= e(url('projects/' . $other['slug'])) ?>" class="text-decoration-none">
                            <div class="card-brand p-4 h-100">
                                <?php if ($other['is_demo']): ?><span class="badge badge-demo mb-2">Demonstration</span><?php endif; ?>
                                <h6 class="text-navy mb-1"><?= e($other['title']) ?></h6>
                                <p class="small text-muted-2 mb-0"><?= e($other['short_description']) ?></p>
                            </div>
                        </a>
                    </div>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>
    </div>
</section>
