<?php
/** Flash messages + validation summary. */
$flashMap = ['success' => 'success', 'error' => 'danger', 'warning' => 'warning', 'info' => 'info'];
foreach (flashes() as $f) {
    $type = $flashMap[$f['type']] ?? 'info';
    echo '<div class="alert alert-' . e($type) . ' alert-dismissible fade show alert-autohide" role="alert">'
        . e($f['message'])
        . '<button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button></div>';
}
