<?php
/**
 * Top Navigation Bar
 */
$initials = 'CC';
if (!empty($user['full_name'])) {
    $parts = preg_split('/\s+/', trim($user['full_name']));
    $initials = strtoupper(substr($parts[0] ?? 'C', 0, 1) . substr($parts[1] ?? ($parts[0][1] ?? 'C'), 0, 1));
}
?>
<header class="bg-white border-bottom px-3 px-md-4 py-3 d-flex align-items-center justify-content-between gap-2">
    <div class="d-flex align-items-center gap-3 min-w-0">
        <button class="btn btn-outline-secondary btn-sm d-lg-none" type="button" data-bs-toggle="offcanvas" data-bs-target="#ccMobileSidebar" aria-label="Open menu">
            <i class="bi bi-list fs-5"></i>
        </button>
        <div class="min-w-0">
            <h1 class="h5 fw-bold mb-0 text-truncate"><?= e($heading ?? 'Dashboard') ?></h1>
            <?php if (!empty($subheading)): ?>
                <p class="text-muted small mb-0 text-truncate"><?= e($subheading) ?></p>
            <?php endif; ?>
        </div>
    </div>

    <div class="d-flex align-items-center gap-3 flex-shrink-0">
        <span class="badge rounded-pill text-bg-light border text-capitalize px-3 py-2 d-none d-sm-inline">
            <i class="bi bi-shield-lock text-primary me-1"></i><?= e($user['role'] ?? 'user') ?>
        </span>
        <div class="d-flex align-items-center gap-2">
            <div class="cc-gradient text-white rounded-circle d-flex align-items-center justify-content-center fw-bold small" style="width: 38px; height: 38px;">
                <?= e($initials) ?>
            </div>
            <div class="d-none d-md-block lh-sm">
                <div class="fw-semibold small"><?= e($user['full_name'] ?? '') ?></div>
                <div class="text-muted" style="font-size: 0.75rem;"><?= e($user['email'] ?? '') ?></div>
            </div>
        </div>
    </div>
</header>
