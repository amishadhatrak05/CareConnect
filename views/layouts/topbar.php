<?php
/**
 * Sticky Frosted-Glass Top Navigation Bar
 */
$initials = 'CC';
if (!empty($user['full_name'])) {
    $parts = preg_split('/\s+/', trim($user['full_name']));
    $initials = strtoupper(substr($parts[0] ?? 'C', 0, 1) . substr($parts[1] ?? ($parts[0][1] ?? 'C'), 0, 1));
}
$roleBadgeClass = [
    'patient' => 'cc-badge-primary',
    'doctor'  => 'cc-badge-teal',
    'admin'   => 'cc-badge-secondary',
][$user['role'] ?? 'patient'] ?? 'cc-badge-primary';
?>
<header class="cc-topbar px-3 px-md-4 py-3 d-flex align-items-center justify-content-between gap-2">
    <div class="d-flex align-items-center gap-3 min-w-0">
        <button class="btn btn-light border btn-sm d-lg-none" type="button" data-bs-toggle="offcanvas" data-bs-target="#ccMobileSidebar" aria-label="Open navigation menu">
            <i class="bi bi-list fs-5"></i>
        </button>
        <div class="min-w-0">
            <h1 class="h5 fw-bold mb-0 text-truncate cc-heading"><?= e($heading ?? 'Dashboard') ?></h1>
            <?php if (!empty($subheading)): ?>
                <p class="text-muted small mb-0 text-truncate"><?= e($subheading) ?></p>
            <?php endif; ?>
        </div>
    </div>

    <div class="d-flex align-items-center gap-2 gap-md-3 flex-shrink-0">
        <span class="cc-badge cc-badge-secondary d-none d-xl-inline-flex cc-tabular">
            <i class="bi bi-calendar3"></i><?= e(date('D, M d, Y')) ?>
        </span>
        <span class="cc-badge <?= e($roleBadgeClass) ?> text-capitalize d-none d-sm-inline-flex">
            <i class="bi bi-shield-lock"></i><?= e($user['role'] ?? 'user') ?>
        </span>
        <div class="d-flex align-items-center gap-2 ps-md-2 border-md-start">
            <div class="cc-avatar cc-gradient text-white">
                <?= e($initials) ?>
            </div>
            <div class="d-none d-md-block lh-sm">
                <div class="fw-semibold small"><?= e($user['full_name'] ?? '') ?></div>
                <div class="text-muted" style="font-size: 0.74rem;"><?= e($user['email'] ?? '') ?></div>
            </div>
        </div>
    </div>
</header>
