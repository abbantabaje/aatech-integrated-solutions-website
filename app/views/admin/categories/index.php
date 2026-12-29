<?php /** @var array $projectCategories @var array $blogCategories */
$renderTable = static function (array $categories, string $type): void { ?>
    <div class="table-responsive">
        <table class="table table-brand align-middle mb-0">
            <thead><tr><th style="width:80px">Order</th><th>Name</th><th>Slug</th><th class="text-end">Actions</th></tr></thead>
            <tbody>
            <?php foreach ($categories as $category): ?>
                <tr>
                    <td class="text-muted-2"><?= (int) $category['sort_order'] ?></td>
                    <td>
                        <form method="post" action="<?= e(url('admin/categories/' . $category['id'])) ?>" class="row g-2 align-items-center">
                            <?= csrf_field() ?>
                            <div class="col-7"><input type="text" name="name" class="form-control form-control-sm" value="<?= e($category['name']) ?>"></div>
                            <div class="col-3"><input type="number" name="sort_order" class="form-control form-control-sm" value="<?= (int) $category['sort_order'] ?>"></div>
                            <div class="col-2 text-end"><button class="btn btn-sm btn-outline-secondary"><i class="bi bi-check-lg"></i></button></div>
                        </form>
                    </td>
                    <td class="small text-muted-2"><?= e($category['slug']) ?></td>
                    <td class="text-end">
                        <?php if (current_user()['role'] === 'admin'): ?>
                        <form method="post" action="<?= e(url('admin/categories/' . $category['id'] . '/delete')) ?>" data-confirm="Delete this category? Items will become uncategorised.">
                            <?= csrf_field() ?>
                            <button class="btn btn-sm btn-outline-danger"><i class="bi bi-trash"></i></button>
                        </form>
                        <?php endif; ?>
                    </td>
                </tr>
            <?php endforeach; ?>
            <?php if (!$categories): ?><tr><td colspan="4" class="text-center text-muted-2 py-3">None yet.</td></tr><?php endif; ?>
            </tbody>
        </table>
    </div>
<?php }; ?>
<div class="row g-3">
    <div class="col-lg-6">
        <div class="admin-card p-3 p-md-4 mb-3">
            <h6 class="mb-3">Add project category</h6>
            <form method="post" action="<?= e(url('admin/categories')) ?>" class="row g-2">
                <?= csrf_field() ?>
                <input type="hidden" name="type" value="project">
                <div class="col-8"><input type="text" name="name" class="form-control" placeholder="Category name" required></div>
                <div class="col-4"><input type="number" name="sort_order" class="form-control" placeholder="Order" value="0"></div>
                <div class="col-12"><button class="btn btn-brand w-100"><i class="bi bi-plus-lg me-1"></i>Add</button></div>
            </form>
        </div>
        <div class="admin-card p-0 overflow-hidden">
            <div class="p-3 pb-0"><h6>Project categories</h6></div>
            <?php $renderTable($projectCategories, 'project'); ?>
        </div>
    </div>

    <div class="col-lg-6">
        <div class="admin-card p-3 p-md-4 mb-3">
            <h6 class="mb-3">Add blog category</h6>
            <form method="post" action="<?= e(url('admin/categories')) ?>" class="row g-2">
                <?= csrf_field() ?>
                <input type="hidden" name="type" value="blog">
                <div class="col-8"><input type="text" name="name" class="form-control" placeholder="Category name" required></div>
                <div class="col-4"><input type="number" name="sort_order" class="form-control" placeholder="Order" value="0"></div>
                <div class="col-12"><button class="btn btn-brand w-100"><i class="bi bi-plus-lg me-1"></i>Add</button></div>
            </form>
        </div>
        <div class="admin-card p-0 overflow-hidden">
            <div class="p-3 pb-0"><h6>Blog categories</h6></div>
            <?php $renderTable($blogCategories, 'blog'); ?>
        </div>
    </div>
</div>
