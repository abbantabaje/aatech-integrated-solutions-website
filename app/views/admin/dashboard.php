<div class="row g-3 mb-4">
    <div class="col-6 col-lg-3">
        <div class="stat-card p-3 h-100"><div class="d-flex justify-content-between"><div class="value"><?= (int) $projectStats['total'] ?></div><i class="bi bi-kanban" style="color:var(--aatech-blue);font-size:1.6rem"></i></div><div class="small text-muted-2">Total projects</div></div>
    </div>
    <div class="col-6 col-lg-3">
        <div class="stat-card p-3 h-100"><div class="d-flex justify-content-between"><div class="value"><?= (int) $projectStats['published'] ?></div><i class="bi bi-check-circle" style="color:#198754;font-size:1.6rem"></i></div><div class="small text-muted-2">Published projects</div></div>
    </div>
    <div class="col-6 col-lg-3">
        <div class="stat-card p-3 h-100"><div class="d-flex justify-content-between"><div class="value"><?= (int) $projectStats['draft'] ?></div><i class="bi bi-pencil-square" style="color:#fd7e14;font-size:1.6rem"></i></div><div class="small text-muted-2">Draft projects</div></div>
    </div>
    <div class="col-6 col-lg-3">
        <div class="stat-card p-3 h-100"><div class="d-flex justify-content-between"><div class="value"><?= (int) $enquiryStats['total'] ?></div><i class="bi bi-inbox" style="color:#6f42c1;font-size:1.6rem"></i></div><div class="small text-muted-2">Total enquiries</div></div>
    </div>
</div>

<div class="row g-3 mb-4">
    <div class="col-6 col-lg-3"><div class="stat-card p-3"><div class="value" style="font-size:1.5rem"><?= (int) $enquiryStats['new'] ?></div><div class="small text-muted-2">New enquiries</div></div></div>
    <div class="col-6 col-lg-3"><div class="stat-card p-3"><div class="value" style="font-size:1.5rem"><?= (int) $enquiryStats['quotations'] ?></div><div class="small text-muted-2">Quotation requests</div></div></div>
    <div class="col-6 col-lg-3"><div class="stat-card p-3"><div class="value" style="font-size:1.5rem"><?= (int) $serviceCount ?></div><div class="small text-muted-2">Services</div></div></div>
    <div class="col-6 col-lg-3"><div class="stat-card p-3"><div class="value" style="font-size:1.5rem"><?= (int) $postCount ?></div><div class="small text-muted-2">Blog articles</div></div></div>
</div>

<div class="row g-3">
    <div class="col-lg-7">
        <div class="admin-card p-3 p-md-4 h-100">
            <div class="d-flex justify-content-between align-items-center mb-3">
                <h6 class="mb-0">Latest uploads</h6>
                <a href="<?= e(url('admin/projects')) ?>" class="small">View all</a>
            </div>
            <?php if (!$recentPosts): ?>
                <p class="text-muted small mb-0">No projects yet. <a href="<?= e(url('admin/projects/create')) ?>">Add your first project</a>.</p>
            <?php else: ?>
                <div class="table-responsive">
                    <table class="table table-brand align-middle mb-0">
                        <thead><tr><th>Project</th><th>Status</th><th></th></tr></thead>
                        <tbody>
                        <?php foreach ($recentPosts as $p): ?>
                            <tr>
                                <td><div class="fw-semibold text-navy"><?= e($p['title']) ?></div><div class="small text-muted-2"><?= e(format_date($p['created_at'])) ?></div></td>
                                <td><span class="badge <?= $p['status'] === 'published' ? 'bg-success' : 'bg-secondary' ?>"><?= e(ucfirst($p['status'])) ?></span></td>
                                <td class="text-end"><a class="btn btn-sm btn-outline-secondary" href="<?= e(url('admin/projects/' . $p['id'] . '/edit')) ?>"><i class="bi bi-pencil"></i></a></td>
                            </tr>
                        <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            <?php endif; ?>
        </div>
    </div>

    <div class="col-lg-5">
        <div class="admin-card p-3 p-md-4 mb-3">
            <div class="d-flex justify-content-between align-items-center mb-3">
                <h6 class="mb-0">Recent enquiries</h6>
                <a href="<?= e(url('admin/enquiries')) ?>" class="small">View all</a>
            </div>
            <?php if (!$recentEnquiries): ?>
                <p class="text-muted small mb-0">No enquiries received yet.</p>
            <?php else: ?>
                <ul class="list-unstyled mb-0 d-grid gap-3">
                    <?php foreach ($recentEnquiries as $enq): ?>
                        <li class="d-flex justify-content-between gap-2">
                            <div>
                                <a href="<?= e(url('admin/enquiries/' . $enq['id'])) ?>" class="fw-semibold"><?= e($enq['name']) ?></a>
                                <div class="small text-muted-2"><?= e($enq['subject'] ?: ucfirst($enq['type'])) ?> &middot; <?= e(format_date($enq['created_at'])) ?></div>
                            </div>
                            <span class="badge align-self-start <?= $enq['status'] === 'new' ? 'bg-danger' : 'bg-secondary' ?>"><?= e($enq['status']) ?></span>
                        </li>
                    <?php endforeach; ?>
                </ul>
            <?php endif; ?>
        </div>

        <div class="admin-card p-3 p-md-4">
            <h6 class="mb-3">Recent activity</h6>
            <ul class="list-unstyled mb-0 d-grid gap-2 small">
                <?php foreach ($activities as $activity): ?>
                    <li class="d-flex gap-2">
                        <i class="bi bi-dot"></i>
                        <span><span class="text-navy fw-semibold"><?= e($activity['user_name'] ?? 'System') ?></span> <?= e($activity['description'] ?: $activity['action']) ?><br><span class="text-muted-2"><?= e(format_date($activity['created_at'], 'd M Y H:i')) ?></span></span>
                    </li>
                <?php endforeach; ?>
                <?php if (!$activities): ?><li class="text-muted-2">No activity recorded yet.</li><?php endif; ?>
            </ul>
        </div>
    </div>
</div>
