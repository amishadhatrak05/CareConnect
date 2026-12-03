<?php
/**
 * Flash Alert Component
 */
$flashes = getFlashes();
foreach ($flashes as $flash):
    $type = $flash['type'] ?? 'info';
    $iconMap = [
        'success' => 'bi-check-circle-fill',
        'danger'  => 'bi-exclamation-triangle-fill',
        'warning' => 'bi-exclamation-circle-fill',
        'info'    => 'bi-info-circle-fill',
    ];
    $icon = $iconMap[$type] ?? 'bi-info-circle-fill';
?>
<div class="alert alert-<?= e($type) ?> alert-dismissible fade show d-flex align-items-center gap-2 rounded-3 shadow-sm border-0 mb-4" role="alert" data-auto-dismiss="true">
    <i class="bi <?= e($icon) ?> fs-5"></i>
    <div class="flex-grow-1 small fw-medium"><?= e($flash['message'] ?? '') ?></div>
    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
</div>
<?php endforeach; ?>
