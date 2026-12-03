<?php
/**
 * Admin Overview Dashboard
 */
$logColors = [
    'info'    => 'cc-badge-primary',
    'warning' => 'cc-badge-warning',
    'error'   => 'cc-badge-danger',
];
$docBadges = [
    'active'   => 'cc-badge-success',
    'on-leave' => 'cc-badge-warning',
    'inactive' => 'cc-badge-secondary',
];
?>

<!-- Admin Executive Welcome Banner -->
<div class="cc-hero-banner cc-hero-admin text-white p-4 mb-4">
    <div class="position-relative d-flex flex-column flex-lg-row align-items-lg-center justify-content-between gap-3">
        <div>
            <div class="d-flex flex-wrap align-items-center gap-2 small mb-2">
                <span class="cc-hero-pill">
                    <i class="bi bi-shield-check"></i>Clinic Administration Console
                </span>
                <span class="badge rounded-pill bg-success bg-opacity-75 text-white px-3 py-1">
                    <i class="bi bi-database-check me-1"></i>MySQL Connected
                </span>
            </div>
            <h2 class="h4 fw-bold mb-1 cc-heading">Clinic Operations &amp; Governance</h2>
            <p class="small mb-0" style="color: #DBEAFE;">Monitor real-time clinic counts, clinician availability, appointments, and security audit logs.</p>
        </div>
        <div class="d-flex flex-wrap gap-2 flex-shrink-0">
            <a href="<?= e(url('/admin/doctors')) ?>" class="btn btn-light text-primary fw-semibold btn-sm px-3 py-2 shadow-sm">
                <i class="bi bi-person-plus me-1"></i> Manage Doctors
            </a>
            <a href="<?= e(url('/admin/patients')) ?>" class="btn btn-outline-light fw-semibold btn-sm px-3 py-2">
                <i class="bi bi-people me-1"></i> Manage Patients
            </a>
            <a href="<?= e(url('/admin/logs')) ?>" class="btn btn-outline-light fw-semibold btn-sm px-3 py-2">
                <i class="bi bi-shield-lock me-1"></i> Audit Logs
            </a>
        </div>
    </div>
</div>

<!-- KPI Cards -->
<div class="row g-3 mb-4">
    <div class="col-12 col-sm-6 col-xl-3">
        <div class="cc-stat-card accent-blue p-3 p-md-4 h-100">
            <div class="d-flex justify-content-between align-items-start">
                <div>
                    <div class="small text-muted fw-semibold">Total Doctors</div>
                    <div class="fs-2 fw-bold mt-1 cc-tabular"><?= e((string) $totalDoctors) ?></div>
                </div>
                <div class="cc-stat-icon cc-icon-blue"><i class="bi bi-heart-pulse-fill"></i></div>
            </div>
            <div class="small text-muted mt-2 pt-2 border-top cc-tabular">
                <?= e((string) $doctorStatus['active']) ?> active &bull; <?= e((string) $doctorStatus['on-leave']) ?> on-leave &bull; <?= e((string) $doctorStatus['inactive']) ?> inactive
            </div>
        </div>
    </div>

    <div class="col-12 col-sm-6 col-xl-3">
        <div class="cc-stat-card accent-teal p-3 p-md-4 h-100">
            <div class="d-flex justify-content-between align-items-start">
                <div>
                    <div class="small text-muted fw-semibold">Total Patients</div>
                    <div class="fs-2 fw-bold mt-1 cc-tabular"><?= e((string) $totalPatients) ?></div>
                </div>
                <div class="cc-stat-icon cc-icon-teal"><i class="bi bi-people-fill"></i></div>
            </div>
            <div class="small text-muted mt-2 pt-2 border-top">Registered patient profiles in MySQL</div>
        </div>
    </div>

    <div class="col-12 col-sm-6 col-xl-3">
        <div class="cc-stat-card accent-navy p-3 p-md-4 h-100">
            <div class="d-flex justify-content-between align-items-start">
                <div>
                    <div class="small text-muted fw-semibold">Total Appointments</div>
                    <div class="fs-2 fw-bold mt-1 cc-tabular"><?= e((string) $totalAppointments) ?></div>
                </div>
                <div class="cc-stat-icon cc-icon-navy"><i class="bi bi-calendar2-check-fill"></i></div>
            </div>
            <div class="small text-muted mt-2 pt-2 border-top cc-tabular">
                <?= e((string) $appointmentStatus['upcoming']) ?> upcoming &bull; <?= e((string) $appointmentStatus['completed']) ?> completed
            </div>
        </div>
    </div>

    <div class="col-12 col-sm-6 col-xl-3">
        <div class="cc-stat-card accent-amber p-3 p-md-4 h-100">
            <div class="d-flex justify-content-between align-items-start">
                <div>
                    <div class="small text-muted fw-semibold">Audit Warnings &amp; Errors</div>
                    <div class="fs-2 fw-bold text-warning mt-1 cc-tabular"><?= e((string) ($logCounts['warning'] + $logCounts['error'])) ?></div>
                </div>
                <div class="cc-stat-icon cc-icon-amber"><i class="bi bi-shield-exclamation"></i></div>
            </div>
            <div class="small text-muted mt-2 pt-2 border-top cc-tabular">
                <?= e((string) $logCounts['info']) ?> info &bull; <?= e((string) $logCounts['warning']) ?> warn &bull; <?= e((string) $logCounts['error']) ?> error
            </div>
        </div>
    </div>
</div>

<!-- Charts Row -->
<div class="row g-4 mb-4">
    <div class="col-12 col-lg-5">
        <div class="cc-card p-4 h-100">
            <div class="cc-card-header">
                <div>
                    <h2 class="h6 fw-bold mb-0 cc-heading"><i class="bi bi-pie-chart text-primary me-2"></i>Appointments Distribution</h2>
                    <div class="small text-muted">Live clinic-wide status breakdown</div>
                </div>
            </div>
            <div style="height: 230px;">
                <canvas id="adminAppointmentsChart"></canvas>
            </div>
        </div>
    </div>

    <div class="col-12 col-lg-7">
        <div class="cc-card p-4 h-100">
            <div class="cc-card-header">
                <div>
                    <h2 class="h6 fw-bold mb-0 cc-heading"><i class="bi bi-bar-chart text-primary me-2"></i>Doctors Roster Availability</h2>
                    <div class="small text-muted">Active, on-leave, and inactive clinicians</div>
                </div>
                <a href="<?= e(url('/admin/doctors')) ?>" class="btn btn-sm btn-outline-primary rounded-3">Doctors Directory</a>
            </div>
            <div style="height: 230px;">
                <canvas id="adminRosterChart"></canvas>
            </div>
        </div>
    </div>
</div>

<!-- Doctors Snapshot + Recent Audit Logs -->
<div class="row g-4">
    <div class="col-12 col-xl-5">
        <div class="cc-card p-4 h-100">
            <div class="cc-card-header">
                <div>
                    <h2 class="h6 fw-bold mb-0 cc-heading">Doctors Availability Snapshot</h2>
                    <div class="small text-muted">Current roster status</div>
                </div>
                <a href="<?= e(url('/admin/doctors')) ?>" class="btn btn-sm btn-cc-primary">Manage</a>
            </div>
            <?php if (!empty($recentDoctors)): ?>
                <div class="table-responsive">
                    <table class="table cc-table align-middle small mb-0">
                        <thead>
                            <tr>
                                <th>Doctor</th>
                                <th>Specialty</th>
                                <th>Status</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($recentDoctors as $doc): ?>
                                <tr>
                                    <td>
                                        <div class="d-flex align-items-center gap-2">
                                            <span class="cc-avatar-sm"><?= e(strtoupper(substr($doc['full_name'], 0, 2))) ?></span>
                                            <div>
                                                <div class="fw-semibold text-dark"><?= e($doc['full_name']) ?></div>
                                                <div class="text-muted"><?= e($doc['room_number']) ?></div>
                                            </div>
                                        </div>
                                    </td>
                                    <td><?= e($doc['specialty']) ?></td>
                                    <td>
                                        <span class="cc-badge <?= e($docBadges[$doc['status']] ?? 'cc-badge-secondary') ?> text-capitalize">
                                            <?= e($doc['status']) ?>
                                        </span>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            <?php else: ?>
                <div class="cc-empty-state">No doctors found.</div>
            <?php endif; ?>
        </div>
    </div>

    <div class="col-12 col-xl-7">
        <div class="cc-card p-4 h-100">
            <div class="cc-card-header">
                <div>
                    <h2 class="h6 fw-bold mb-0 cc-heading">Recent System Audit Logs</h2>
                    <div class="small text-muted">Latest security &amp; administrative events recorded in MySQL</div>
                </div>
                <a href="<?= e(url('/admin/logs')) ?>" class="btn btn-sm btn-outline-primary">View Full Logs</a>
            </div>

            <?php if (!empty($recentLogs)): ?>
                <div class="table-responsive">
                    <table class="table cc-table align-middle small mb-0">
                        <thead>
                            <tr>
                                <th>Level</th>
                                <th>Action</th>
                                <th>Message</th>
                                <th>Timestamp</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($recentLogs as $log): ?>
                                <tr>
                                    <td><span class="cc-badge <?= e($logColors[$log['level']] ?? 'cc-badge-secondary') ?> text-uppercase"><?= e($log['level']) ?></span></td>
                                    <td class="fw-semibold text-nowrap"><?= e($log['action']) ?></td>
                                    <td><?= e($log['message']) ?></td>
                                    <td class="text-muted text-nowrap cc-tabular"><?= e($log['created_at']) ?></td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            <?php else: ?>
                <div class="cc-empty-state">No audit logs recorded yet.</div>
            <?php endif; ?>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.3/dist/chart.umd.min.js"></script>
<script>
document.addEventListener('DOMContentLoaded', () => {
    const appCtx = document.getElementById('adminAppointmentsChart');
    if (appCtx && typeof Chart !== 'undefined') {
        new Chart(appCtx, {
            type: 'doughnut',
            data: {
                labels: ['Upcoming', 'In-Progress', 'Completed', 'Cancelled'],
                datasets: [{
                    data: [
                        <?= (int) $appointmentStatus['upcoming'] ?>,
                        <?= (int) $appointmentStatus['in-progress'] ?>,
                        <?= (int) $appointmentStatus['completed'] ?>,
                        <?= (int) $appointmentStatus['cancelled'] ?>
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
    }

    const rosterCtx = document.getElementById('adminRosterChart');
    if (rosterCtx && typeof Chart !== 'undefined') {
        new Chart(rosterCtx, {
            type: 'bar',
            data: {
                labels: ['Active', 'On-Leave', 'Inactive'],
                datasets: [{
                    label: 'Doctors',
                    data: [
                        <?= (int) $doctorStatus['active'] ?>,
                        <?= (int) $doctorStatus['on-leave'] ?>,
                        <?= (int) $doctorStatus['inactive'] ?>
                    ],
                    backgroundColor: ['#0D9488', '#F59E0B', '#94A3B8'],
                    borderRadius: 10,
                    maxBarThickness: 56
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: { legend: { display: false } },
                scales: {
                    y: { beginAtZero: true, ticks: { stepSize: 1, precision: 0 }, grid: { color: '#F1F5F9' } },
                    x: { grid: { display: false } }
                }
            }
        });
    }
});
</script>
