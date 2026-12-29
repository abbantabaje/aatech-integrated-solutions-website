<?php
/** @var array $pagination */
$query = $_GET;
unset($query['page']);
$pagination = $pagination ?? ['pages' => 1, 'page' => 1];
if (($pagination['pages'] ?? 1) <= 1) {
    return;
}
$base = url(trim(parse_url($_SERVER['REQUEST_URI'] ?? '', PHP_URL_PATH) ?? '', '/'));
$link = function (int $p) use ($base, $query): string {
    $query['page'] = $p;
    return $base . '?' . http_build_query($query);
};
?>
<nav class="mt-4" aria-label="Pagination">
    <ul class="pagination justify-content-center">
        <li class="page-item <?= (int) $pagination['page'] <= 1 ? 'disabled' : '' ?>">
            <a class="page-link" href="<?= e($link(max(1, (int) $pagination['page'] - 1))) ?>">Previous</a>
        </li>
        <?php for ($p = 1; $p <= (int) $pagination['pages']; $p++): ?>
            <li class="page-item <?= $p === (int) $pagination['page'] ? 'active' : '' ?>">
                <a class="page-link" href="<?= e($link($p)) ?>"><?= $p ?></a>
            </li>
        <?php endfor; ?>
        <li class="page-item <?= (int) $pagination['page'] >= (int) $pagination['pages'] ? 'disabled' : '' ?>">
            <a class="page-link" href="<?= e($link(min((int) $pagination['pages'], (int) $pagination['page'] + 1))) ?>">Next</a>
        </li>
    </ul>
</nav>
