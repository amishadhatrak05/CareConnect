<?php
/**
 * Admin Overview Dashboard
 */
$logColors = [
    'info'    => 'text-bg-primary',
    'warning' => 'text-bg-warning',
    'error'   => 'text-bg-danger',
];
$docBadges = [
    'active'   => 'text-bg-success',
    'on-leave' => 'text-bg-warning',
    'inactive' => 'text-bg-secondary',
];
?>

<!-- KPI Cards -->
<div class="row g-3 mb-4">
    <div class="col-12 col-sm-6 col-xl-3">
        <div class="cc-card cc-kpi-card p-3 h-100">
            <div class="d-flex justify-content-between align-items-start">
                <div>
                    <div class="small text-muted fw-medium">Total Doctors</div>
                    <div class="fs-2 fw-bold mt-1"><?= e((string) $totalDoctors) ?></div>
                </div>
                <span class="badge rounded-pill text-bg-primary bg-opacity-10 text-primary p-2"><i class="bi bi-heart-pulse-fill"></i></span>
            </div>
            <div class="small text-muted mt-2">
                <?= e((string) $doctorStatus['active']) ?> active &bull; <?= e((string) $doctorStatus['on-leave']) ?> on-leave &bull; <?= e((string) $doctorStatus['inactive']) ?> inactive
            </div>
        </div>
    </div>

    <div class="col-12 col-sm-6 col-xl-3">
        <div class="cc-card cc-kpi-card p-3 h-100">
            <div class="d-flex justify-content-between align-items-start">
                <div>
                    <div class="small text-muted fw-medium">Total Patients</div>
                    <div class="fs-2 fw-bold mt-1"><?= e((string) $totalPatients) ?></div>
                </div>
                <span class="badge rounded-pill text-bg-success bg-opacity-10 text-success p-2"><i class="bi bi-people-fill"></i></span>
            </div>
            <div class="small text-muted mt-2">Registered patient profiles in MySQL</div>
        </div>
    </div>

    <div class="col-12 col-sm-6 col-xl-3">
        <div class="cc-card cc-kpi-card p-3 h-100">
            <div class="d-flex justify-content-between align-items-start">
                <div>
                    <div class="small text-muted fw-medium">Total Appointments</div>
                    <div class="fs-2 fw-bold mt-1"><?= e((string) $totalAppointments) ?></div>
                </div>
                <span class="badge rounded-pill text-bg-info bg-opacity-10 text-info p-2"><i class="bi bi-calendar2-check-fill"></i></span>
            </div>
            <div class="small text-muted mt-2">
                <?= e((string) $appointmentStatus['upcoming']) ?> upcoming &bull; <?= e((string) $appointmentStatus['completed']) ?> completed
            </div>
        </div>
    </div>

    <div class="col-12 col-sm-6 col-xl-3">
        <div class="cc-card cc-kpi-card p-3 h-100">
            <div class="d-flex justify-content-between align-items-start">
                <div>
                    <div class="small text-muted fw-medium">Audit Warnings &amp; Errors</div>
                    <div class="fs-2 fw-bold text-warning mt-1"><?= e((string) ($logCounts['warning'] + $logCounts['error'])) ?></div>
                </div>
                <span class="badge rounded-pill text-bg-warning bg-opacity-10 text-warning p-2"><i class="bi bi-shield-exclamation"></i></span>
            </div>
            <div class="small text-muted mt-2">
                <?= e((string) $logCounts['info']) ?> info &bull; <?= e((string) $logCounts['warning']) ?> warn &bull; <?= e((string) $logCounts['error']) ?> error
            </div>
        </div>
    </div>
</div>

<!-- Chart + Quick Actions -->
<div class="row g-4 mb-4">
    <div class="col-12 col-lg-5">
        <div class="cc-card p-4 h-100">
            <h2 class="h6 fw-bold mb-1">Appointments Distribution</h2>
            <p class="small text-muted mb-3">Live clinic-wide status breakdown</p>
            <div style="height: 220px;">
                <canvas id="adminAppointmentsChart"></canvas>
            </div>
        </div>
    </div>

    <div class="col-12 col-lg-7">
        <div class="cc-card p-4 h-100">
            <div class="d-flex justify-content-between align-items-center mb-3">
                <h2 class="h6 fw-bold mb-0">Doctors Availability Snapshot</h2>
                <a href="<?= e(url('/admin/doctors')) ?>" class="btn btn-sm btn-cc-primary">Manage Doctors</a>
            </div>
            <?php if (!empty($recentDoctors)): ?>
                <div class="table-responsive">
                    <table class="table cc-table align-middle small mb-0">
                        <thead>
                            <tr>
                                <th>Doctor</th>
                                <th>Specialty</th>
                                <th>Room</th>
                                <th>Status</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($recentDoctors as $doc): ?>
                                <tr>
                                    <td class="fw-semibold"><?= e($doc['full_name']) ?></td>
                                    <td><?= e($doc['specialty']) ?></td>
                                    <td><?= e($doc['room_number']) ?></td>
                                    <td>
                                        <span class="badge rounded-pill <?= e($docBadges[$doc['status']] ?? 'text-bg-secondary') ?> text-capitalize">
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
</div>

<!-- Recent Audit Logs -->
<div class="cc-card p-4">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <div>
            <h2 class="h6 fw-bold mb-0">Recent System Audit Logs</h2>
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
                            <td><span class="badge <?= e($logColors[$log['level']] ?? 'text-bg-secondary') ?> text-uppercase"><?= e($log['level']) ?></span></td>
                            <td class="fw-semibold"><?= e($log['action']) ?></td>
                            <td><?= e($log['message']) ?></td>
                            <td class="text-muted text-nowrap"><?= e($log['created_at']) ?></td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    <?php else: ?>
        <div class="cc-empty-state">No audit logs recorded yet.</div>
    <?php endif; ?>
</div>

<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.3/dist/chart.umd.min.js"></script>
<script>
document.addEventListener('DOMContentLoaded', () => {
    const ctx = document.getElementById('adminAppointmentsChart');
    if (!ctx || typeof Chart === 'undefined') return;
    new Chart(ctx, {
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
                backgroundColor: ['#0B63CE', '#F59E0B', '#0D9488', '#94A3B8']
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: { legend: { position: 'bottom' } }
        }
    });
});
</script>
