<?php /** @var string $title @var string $body @var ?string $updatedAt */ ?>
<section class="page-hero">
    <div class="container">
        <nav><ol class="breadcrumb small mb-2"><li class="breadcrumb-item"><a href="<?= e(url('/')) ?>">Home</a></li><li class="breadcrumb-item active text-white-50"><?= e($title) ?></li></ol></nav>
        <h1><?= e($title) ?></h1>
        <?php if (!empty($updatedAt)): ?><p class="mb-0 small" style="color:rgba(255,255,255,.8)">Last updated: <?= e(format_date($updatedAt, 'd M Y')) ?></p><?php endif; ?>
    </div>
</section>

<section class="section">
    <div class="container" style="max-width:860px">
        <div class="card-brand p-4 p-md-5">
            <div class="prose"><?= $body /* trusted admin HTML */ ?></div>
        </div>
    </div>
</section>
