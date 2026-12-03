<?php
/**
 * Doctor Overview Dashboard
 */
$statusPill = [
    'upcoming'    => 'cc-badge-primary',
    'in-progress' => 'cc-badge-warning',
    'completed'   => 'cc-badge-success',
    'cancelled'   => 'cc-badge-secondary',
];
$docAvailability = [
    'active'   => 'cc-badge-success',
    'on-leave' => 'cc-badge-warning',
    'inactive' => 'cc-badge-secondary',
];
?>

<!-- Doctor Hero Welcome Banner -->
<div class="cc-hero-banner cc-hero-doctor text-white p-4 mb-4">
    <div class="position-relative d-flex flex-column flex-lg-row align-items-lg-center justify-content-between gap-3">
        <div>
            <div class="d-flex flex-wrap align-items-center gap-2 small mb-2">
                <span class="cc-hero-pill">
                    <i class="bi bi-heart-pulse"></i><?= e($doctor['specialty'] ?? 'Physician') ?>
                </span>
                <span class="cc-hero-pill">
                    <i class="bi bi-door-open"></i><?= e($doctor['room_number'] ?? '') ?>
                </span>
                <span class="cc-badge <?= e($docAvailability[$doctor['status'] ?? 'active'] ?? 'cc-badge-secondary') ?> text-capitalize">
                    <?= e($doctor['status'] ?? 'active') ?>
                </span>
            </div>
            <h2 class="h4 fw-bold mb-1 cc-heading">Good day, <?= e($user['full_name']) ?></h2>
            <p class="small mb-0" style="color: #DBEAFE;">
                You have <?= e((string) count($todaySchedule)) ?> appointment(s) scheduled today and <?= e((string) $pendingCount) ?> pending consultation(s) in queue.
            </p>
        </div>
        <div class="d-flex flex-wrap gap-2 flex-shrink-0">
            <a href="<?= e(url('/doctor/appointments')) ?>" class="btn btn-light text-primary fw-semibold btn-sm px-3 py-2 shadow-sm">
                <i class="bi bi-calendar2-week me-1"></i> Manage Queue
            </a>
            <a href="<?= e(url('/doctor/notes')) ?>" class="btn btn-outline-light fw-semibold btn-sm px-3 py-2">
                <i class="bi bi-journal-medical me-1"></i> Add Clinical Note
            </a>
        </div>
    </div>
</div>

<!-- KPI Row -->
<div class="row g-3 mb-4">
    <div class="col-12 col-sm-6 col-xl-3">
        <div class="cc-stat-card accent-blue p-3 p-md-4 h-100">
            <div class="d-flex justify-content-between align-items-start">
                <div>
                    <div class="small text-muted fw-semibold">Today's Schedule</div>
                    <div class="fs-2 fw-bold mt-1 cc-tabular"><?= e((string) count($todaySchedule)) ?></div>
                </div>
                <div class="cc-stat-icon cc-icon-blue"><i class="bi bi-calendar-day"></i></div>
            </div>
            <div class="small text-primary mt-2 pt-2 border-top cc-tabular">Consultations for <?= e(date('M d, Y')) ?></div>
        </div>
    </div>
    <div class="col-12 col-sm-6 col-xl-3">
        <div class="cc-stat-card accent-teal p-3 p-md-4 h-100">
            <div class="d-flex justify-content-between align-items-start">
                <div>
                    <div class="small text-muted fw-semibold">Authorized Patients</div>
                    <div class="fs-2 fw-bold mt-1 cc-tabular"><?= e((string) $activePatients) ?></div>
                </div>
                <div class="cc-stat-icon cc-icon-teal"><i class="bi bi-people-fill"></i></div>
            </div>
            <div class="small text-success mt-2 pt-2 border-top">Assigned under your care</div>
        </div>
    </div>
    <div class="col-12 col-sm-6 col-xl-3">
        <div class="cc-stat-card accent-amber p-3 p-md-4 h-100">
            <div class="d-flex justify-content-between align-items-start">
                <div>
                    <div class="small text-muted fw-semibold">Pending Consultations</div>
                    <div class="fs-2 fw-bold text-warning mt-1 cc-tabular"><?= e((string) $pendingCount) ?></div>
                </div>
                <div class="cc-stat-icon cc-icon-amber"><i class="bi bi-hourglass-split"></i></div>
            </div>
            <div class="small text-muted mt-2 pt-2 border-top cc-tabular">
                <?= e((string) $counts['upcoming']) ?> upcoming &bull; <?= e((string) $counts['in-progress']) ?> in-progress
            </div>
        </div>
    </div>
    <div class="col-12 col-sm-6 col-xl-3">
        <div class="cc-stat-card accent-navy p-3 p-md-4 h-100">
            <div class="d-flex justify-content-between align-items-start">
                <div>
                    <div class="small text-muted fw-semibold">Completed Visits</div>
                    <div class="fs-2 fw-bold text-success mt-1 cc-tabular"><?= e((string) $counts['completed']) ?></div>
                </div>
                <div class="cc-stat-icon cc-icon-navy"><i class="bi bi-check2-all"></i></div>
            </div>
            <div class="small text-muted mt-2 pt-2 border-top cc-tabular"><?= e((string) $counts['cancelled']) ?> cancelled</div>
        </div>
    </div>
</div>

<!-- Today's Schedule + Consultation Chart -->
<div class="row g-4">
    <div class="col-12 col-xl-8">
        <div class="cc-card p-4 h-100">
            <div class="cc-card-header">
                <div>
                    <h3 class="h6 fw-bold mb-0 cc-heading"><i class="bi bi-calendar2-week text-primary me-2"></i>Today's Schedule</h3>
                    <div class="small text-muted">Update consultation status directly from your queue</div>
                </div>
                <a href="<?= e(url('/doctor/appointments')) ?>" class="btn btn-sm btn-outline-primary rounded-3">View All Appointments</a>
            </div>

            <?php if (!empty($todaySchedule)): ?>
                <div class="table-responsive">
                    <table class="table cc-table align-middle small mb-0">
                        <thead>
                            <tr>
                                <th>Time</th>
                                <th>Patient</th>
                                <th>Room / Mode</th>
                                <th>Status</th>
                                <th class="text-end">Update Status</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($todaySchedule as $app): ?>
                                <tr>
                                    <td class="fw-bold text-nowrap cc-tabular"><?= e(substr($app['appointment_time'], 0, 5)) ?></td>
                                    <td>
                                        <div class="d-flex align-items-center gap-2">
                                            <span class="cc-avatar-sm"><?= e(strtoupper(substr($app['patient_name'], 0, 2))) ?></span>
                                            <div>
                                                <div class="fw-semibold text-dark"><?= e($app['patient_name']) ?></div>
                                                <div class="text-muted">Blood: <?= e($app['blood_group'] ?: 'N/A') ?></div>
                                            </div>
                                        </div>
                                    </td>
                                    <td>
                                        <div class="fw-medium"><?= e($app['room']) ?></div>
                                        <span class="cc-badge cc-badge-secondary text-capitalize" style="padding: 0.15rem 0.5rem;"><?= e($app['mode']) ?></span>
                                    </td>
                                    <td>
                                        <span class="cc-badge <?= e($statusPill[$app['status']] ?? 'cc-badge-secondary') ?> text-capitalize">
                                            <?= e($app['status']) ?>
                                        </span>
                                    </td>
                                    <td class="text-end text-nowrap">
                                        <?php if ($app['status'] !== 'cancelled'): ?>
                                            <form method="POST" action="<?= e(url('/doctor/appointments/status')) ?>" class="d-inline-flex gap-1 align-items-center">
                                                <?= csrfField() ?>
                                                <input type="hidden" name="appointment_id" value="<?= e((string) $app['id']) ?>">
                                                <input type="hidden" name="return_to" value="/doctor/dashboard">
                                                <select name="status" class="form-select form-select-sm" style="width: 132px;">
                                                    <?php foreach (['upcoming', 'in-progress', 'completed'] as $opt): ?>
                                                        <option value="<?= e($opt) ?>" <?= $app['status'] === $opt ? 'selected' : '' ?>><?= e(ucfirst($opt)) ?></option>
                                                    <?php endforeach; ?>
                                                </select>
                                                <button type="submit" class="btn btn-sm btn-primary">Save</button>
                                            </form>
                                        <?php else: ?>
                                            <span class="text-muted">Cancelled</span>
                                        <?php endif; ?>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            <?php else: ?>
                <div class="cc-empty-state">
                    <i class="bi bi-calendar2-check fs-2 d-block mb-2 text-primary"></i>
                    No appointments scheduled for today. Check <a href="<?= e(url('/doctor/appointments')) ?>" class="fw-semibold">all upcoming appointments</a>.
                </div>
            <?php endif; ?>
        </div>
    </div>

    <div class="col-12 col-xl-4 d-flex flex-column gap-4">
        <div class="cc-card p-4">
            <div class="cc-card-header">
                <div>
                    <h3 class="h6 fw-bold mb-0 cc-heading"><i class="bi bi-pie-chart text-primary me-2"></i>Consultation Summary</h3>
                    <div class="small text-muted">Status distribution across your caseload</div>
                </div>
            </div>
            <div style="height: 220px;">
                <canvas id="doctorConsultChart"></canvas>
            </div>
        </div>

        <div class="cc-card p-4">
            <h3 class="h6 fw-bold mb-3 cc-heading">Quick Actions</h3>
            <div class="d-flex flex-column gap-2">
                <a href="<?= e(url('/doctor/patients')) ?>" class="cc-quick-action">
                    <div class="cc-stat-icon cc-icon-teal"><i class="bi bi-people"></i></div>
                    <div>
                        <div class="fw-semibold small">Authorized Patients</div>
                        <div class="text-muted" style="font-size: 0.75rem;">View charts, allergies &amp; vitals</div>
                    </div>
                </a>
                <a href="<?= e(url('/doctor/profile')) ?>" class="cc-quick-action">
                    <div class="cc-stat-icon cc-icon-blue"><i class="bi bi-person-badge"></i></div>
                    <div>
                        <div class="fw-semibold small">Specialty &amp; Profile</div>
                        <div class="text-muted" style="font-size: 0.75rem;">Update consultation room &amp; bio</div>
                    </div>
                </a>
            </div>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.3/dist/chart.umd.min.js"></script>
<script>
document.addEventListener('DOMContentLoaded', () => {
    const ctx = document.getElementById('doctorConsultChart');
    if (!ctx || typeof Chart === 'undefined') return;
    new Chart(ctx, {
        type: 'doughnut',
        data: {
            labels: ['Upcoming', 'In-Progress', 'Completed', 'Cancelled'],
            datasets: [{
                data: [
                    <?= (int) $counts['upcoming'] ?>,
                    <?= (int) $counts['in-progress'] ?>,
                    <?= (int) $counts['completed'] ?>,
                    <?= (int) $counts['cancelled'] ?>
                ],
                backgroundColor: ['#0B63CE', '#F59E0B', '#0D9488', '#94A3B8'],
                borderWidth: 0
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            cutout: '66%',
            plugins: { legend: { position: 'bottom', labels: { usePointStyle: true } } }
        }
    });
});
</script>
