<?php
/** @var array $result @var ?string $type @var ?string $status */
$link = static function (array $overrides) use ($type, $status): string {
    $q = array_filter([
        'type'   => $overrides['type']   ?? $type,
        'status' => $overrides['status'] ?? $status,
    ], static fn ($v) => $v !== null && $v !== '');
    return url('admin/enquiries') . ($q ? '?' . http_build_query($q) : '');
};
$tab = static fn (bool $active): string => $active ? 'btn-brand' : 'btn-outline-secondary';
?>
<div class="row g-2 mb-3">
    <div class="col-auto">
        <div class="btn-group">
            <a href="<?= e($link(['type' => null, 'status' => null])) ?>" class="btn btn-sm <?= $tab($type === null && $status === null) ?>">All</a>
            <a href="<?= e($link(['type' => 'contact', 'status' => null])) ?>" class="btn btn-sm <?= $tab($type === 'contact') ?>">Contact</a>
            <a href="<?= e($link(['type' => 'quotation', 'status' => null])) ?>" class="btn btn-sm <?= $tab($type === 'quotation') ?>">Quotations</a>
        </div>
    </div>
    <div class="col-auto">
        <div class="btn-group">
            <?php foreach (['new', 'in_progress', 'replied', 'closed'] as $s): ?>
                <a href="<?= e($link(['status' => $s])) ?>" class="btn btn-sm <?= $tab($status === $s) ?>"><?= e(ucwords(str_replace('_', ' ', $s))) ?></a>
            <?php endforeach; ?>
        </div>
    </div>
</div>

<div class="admin-card p-0 overflow-hidden">
    <div class="table-responsive">
        <table class="table table-brand align-middle mb-0">
            <thead><tr><th>From</th><th>Subject</th><th>Type</th><th>Status</th><th>Received</th><th class="text-end"></th></tr></thead>
            <tbody>
            <?php foreach ($result['items'] as $enquiry): ?>
                <tr>
                    <td>
                        <div class="fw-semibold text-navy"><?= e($enquiry['name']) ?></div>
                        <div class="small text-muted-2"><?= e($enquiry['email']) ?></div>
                    </td>
                    <td class="small"><?= e($enquiry['subject'] ?: ($enquiry['service_title'] ?: '—')) ?></td>
                    <td><span class="badge bg-light text-dark border"><?= e(ucfirst($enquiry['type'])) ?></span></td>
                    <td><span class="badge <?= $enquiry['status'] === 'new' ? 'bg-danger' : ($enquiry['status'] === 'closed' ? 'bg-secondary' : 'bg-primary') ?>"><?= e(ucwords(str_replace('_', ' ', $enquiry['status']))) ?></span></td>
                    <td class="small text-muted-2"><?= e(format_date($enquiry['created_at'], 'd M Y H:i')) ?></td>
                    <td class="text-end"><a href="<?= e(url('admin/enquiries/' . $enquiry['id'])) ?>" class="btn btn-sm btn-outline-secondary"><i class="bi bi-envelope-open me-1"></i>Open</a></td>
                </tr>
            <?php endforeach; ?>
            <?php if (!$result['items']): ?>
                <tr><td colspan="6" class="text-center text-muted-2 py-4">No enquiries found.</td></tr>
            <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>
<?php $pagination = $result; ?>
<div class="mt-3"><?php require BASE_PATH . '/app/views/partials/pagination.php'; ?></div>
