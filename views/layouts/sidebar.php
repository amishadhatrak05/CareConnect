<?php
/**
 * Role-Aware Navy SaaS Sidebar & Mobile Offcanvas Navigation
 */
$role = $user['role'] ?? 'patient';
$currentRoute = $activeRoute ?? '';

$navMap = [
    'patient' => [
        ['label' => 'Overview',        'path' => '/patient/dashboard',     'icon' => 'bi-grid-1x2-fill'],
        ['label' => 'Appointments',    'path' => '/patient/appointments',  'icon' => 'bi-calendar2-check'],
        ['label' => 'Health Vitals',   'path' => '/patient/vitals',        'icon' => 'bi-heart-pulse'],
        ['label' => 'Medical History', 'path' => '/patient/history',       'icon' => 'bi-clock-history'],
        ['label' => 'Prescriptions',   'path' => '/patient/prescriptions', 'icon' => 'bi-capsule'],
        ['label' => 'My Profile',      'path' => '/patient/profile',       'icon' => 'bi-person-circle'],
    ],
    'doctor' => [
        ['label' => 'Overview',        'path' => '/doctor/dashboard',      'icon' => 'bi-grid-1x2-fill'],
        ['label' => 'Appointments',    'path' => '/doctor/appointments',   'icon' => 'bi-calendar2-week'],
        ['label' => 'Patients',        'path' => '/doctor/patients',       'icon' => 'bi-people'],
        ['label' => 'Clinical Notes',  'path' => '/doctor/notes',          'icon' => 'bi-journal-medical'],
        ['label' => 'My Profile',      'path' => '/doctor/profile',        'icon' => 'bi-person-badge'],
    ],
    'admin' => [
        ['label' => 'Overview',        'path' => '/admin/dashboard',       'icon' => 'bi-speedometer2'],
        ['label' => 'Doctors',         'path' => '/admin/doctors',         'icon' => 'bi-heart-pulse-fill'],
        ['label' => 'Patients',        'path' => '/admin/patients',        'icon' => 'bi-people-fill'],
        ['label' => 'Appointments',    'path' => '/admin/appointments',    'icon' => 'bi-calendar-range'],
        ['label' => 'Audit Logs',      'path' => '/admin/logs',            'icon' => 'bi-shield-check'],
    ],
];

$portalLabels = [
    'patient' => 'Patient Portal',
    'doctor'  => 'Doctor Workspace',
    'admin'   => 'Admin Console',
];

$links = $navMap[$role] ?? [];
$portalLabel = $portalLabels[$role] ?? 'CareConnect';
?>

<!-- Desktop Sidebar -->
<aside class="cc-sidebar d-none d-lg-flex flex-column justify-content-between p-3">
    <div>
        <a href="<?= e(url('/' . $role . '/dashboard')) ?>" class="cc-sidebar-brand d-flex align-items-center gap-2 text-decoration-none px-1">
            <img src="<?= e(url('/assets/images/logo.svg')) ?>" alt="CareConnect" width="40" height="40">
            <div class="min-w-0">
                <div class="fw-bold text-white fs-6 lh-sm cc-heading">CareConnect</div>
                <div class="small" style="color: #5EEAD4; font-size: 0.75rem; font-weight: 600;"><?= e($portalLabel) ?></div>
            </div>
        </a>

        <div class="cc-sidebar-section-label">Navigation</div>
        <nav class="d-flex flex-column gap-1">
            <?php foreach ($links as $item): ?>
                <?php $isActive = ($currentRoute === $item['path']); ?>
                <a href="<?= e(url($item['path'])) ?>" class="cc-nav-link <?= $isActive ? 'active' : '' ?>">
                    <i class="bi <?= e($item['icon']) ?>"></i>
                    <span><?= e($item['label']) ?></span>
                </a>
            <?php endforeach; ?>
        </nav>
    </div>

    <div class="pt-3 mt-4 border-top border-white border-opacity-10">
        <div class="cc-sidebar-footer-card mb-3">
            <div class="small fw-semibold text-white text-truncate"><?= e($user['full_name'] ?? 'User') ?></div>
            <div class="text-truncate" style="font-size: 0.74rem; color: #94A3B8;"><?= e($user['email'] ?? '') ?></div>
        </div>
        <form method="POST" action="<?= e(url('/logout')) ?>">
            <?= csrfField() ?>
            <button type="submit" class="btn btn-outline-light btn-sm w-100 d-flex align-items-center justify-content-center gap-2 border-opacity-25">
                <i class="bi bi-box-arrow-right"></i>
                <span>Sign Out</span>
            </button>
        </form>
    </div>
</aside>

<!-- Mobile Offcanvas Sidebar -->
<div class="offcanvas offcanvas-start cc-mobile-drawer d-lg-none" tabindex="-1" id="ccMobileSidebar" aria-labelledby="ccMobileSidebarLabel">
    <div class="offcanvas-header border-bottom border-white border-opacity-10">
        <div class="d-flex align-items-center gap-2" id="ccMobileSidebarLabel">
            <img src="<?= e(url('/assets/images/logo.svg')) ?>" alt="CareConnect" width="36" height="36">
            <div>
                <div class="fw-bold text-white lh-sm cc-heading">CareConnect</div>
                <div class="small" style="color: #5EEAD4; font-size: 0.75rem;"><?= e($portalLabel) ?></div>
            </div>
        </div>
        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="offcanvas" aria-label="Close"></button>
    </div>
    <div class="offcanvas-body d-flex flex-column justify-content-between">
        <div>
            <div class="cc-sidebar-section-label">Navigation</div>
            <nav class="d-flex flex-column gap-1">
                <?php foreach ($links as $item): ?>
                    <?php $isActive = ($currentRoute === $item['path']); ?>
                    <a href="<?= e(url($item['path'])) ?>" class="cc-nav-link <?= $isActive ? 'active' : '' ?>">
                        <i class="bi <?= e($item['icon']) ?>"></i>
                        <span><?= e($item['label']) ?></span>
                    </a>
                <?php endforeach; ?>
            </nav>
        </div>

        <div class="pt-3 border-top border-white border-opacity-10">
            <div class="cc-sidebar-footer-card mb-3">
                <div class="small fw-semibold text-white text-truncate"><?= e($user['full_name'] ?? 'User') ?></div>
                <div class="text-truncate" style="font-size: 0.74rem; color: #94A3B8;"><?= e($user['email'] ?? '') ?></div>
            </div>
            <form method="POST" action="<?= e(url('/logout')) ?>">
                <?= csrfField() ?>
                <button type="submit" class="btn btn-outline-light w-100">
                    <i class="bi bi-box-arrow-right me-1"></i> Sign Out
                </button>
            </form>
        </div>
    </div>
</div>
