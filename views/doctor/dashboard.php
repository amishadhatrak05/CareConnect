<?php
/**
 * Doctor Overview Dashboard
 */
$statusPill = [
    'upcoming'    => 'text-bg-primary',
    'in-progress' => 'text-bg-warning',
    'completed'   => 'text-bg-success',
    'cancelled'   => 'text-bg-secondary',
];
$docAvailability = [
    'active'   => 'text-bg-success',
    'on-leave' => 'text-bg-warning',
    'inactive' => 'text-bg-secondary',
];
?>

<!-- Doctor Welcome Banner -->
<div class="cc-card cc-gradient text-white p-4 mb-4">
    <div class="d-flex flex-column flex-md-row align-items-md-center justify-content-between gap-3">
        <div>
            <div class="small text-white-50 mb-1">
                <?= e($doctor['specialty'] ?? 'Physician') ?> &bull; <?= e($doctor['room_number'] ?? '') ?>
                &bull; Status: <span class="badge <?= e($docAvailability[$doctor['status'] ?? 'active'] ?? 'text-bg-light') ?> text-capitalize"><?= e($doctor['status'] ?? 'active') ?></span>
            </div>
            <h2 class="h4 fw-bold mb-1">Good day, <?= e($user['full_name']) ?></h2>
            <p class="small text-white-50 mb-0">You have <?= e((string) count($todaySchedule)) ?> appointment(s) scheduled today and <?= e((string) $pendingCount) ?> pending consultation(s) overall.</p>
        </div>
        <div class="d-flex flex-wrap gap-2">
            <a href="<?= e(url('/doctor/appointments')) ?>" class="btn btn-light text-primary fw-semibold btn-sm px-3 py-2">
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
        <div class="cc-card cc-kpi-card p-3 h-100">
            <div class="small text-muted fw-medium">Today's Schedule</div>
            <div class="fs-3 fw-bold mt-1"><?= e((string) count($todaySchedule)) ?></div>
            <div class="small text-primary mt-1">Consultations for <?= e(date('M d, Y')) ?></div>
        </div>
    </div>
    <div class="col-12 col-sm-6 col-xl-3">
        <div class="cc-card cc-kpi-card p-3 h-100">
            <div class="small text-muted fw-medium">Authorized Patients</div>
            <div class="fs-3 fw-bold mt-1"><?= e((string) $activePatients) ?></div>
            <div class="small text-success mt-1">Patients under your care</div>
        </div>
    </div>
    <div class="col-12 col-sm-6 col-xl-3">
        <div class="cc-card cc-kpi-card p-3 h-100">
            <div class="small text-muted fw-medium">Pending Consultations</div>
            <div class="fs-3 fw-bold text-warning mt-1"><?= e((string) $pendingCount) ?></div>
            <div class="small text-muted mt-1"><?= e((string) $counts['upcoming']) ?> upcoming &bull; <?= e((string) $counts['in-progress']) ?> in-progress</div>
        </div>
    </div>
    <div class="col-12 col-sm-6 col-xl-3">
        <div class="cc-card cc-kpi-card p-3 h-100">
            <div class="small text-muted fw-medium">Completed Visits</div>
            <div class="fs-3 fw-bold text-success mt-1"><?= e((string) $counts['completed']) ?></div>
            <div class="small text-muted mt-1"><?= e((string) $counts['cancelled']) ?> cancelled</div>
        </div>
    </div>
</div>

<!-- Today's Schedule Table -->
<div class="cc-card p-4">
    <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
        <div>
            <h3 class="h6 fw-bold mb-0">Today's Schedule</h3>
            <div class="small text-muted">Update consultation status directly from your queue</div>
        </div>
        <a href="<?= e(url('/doctor/appointments')) ?>" class="btn btn-sm btn-outline-primary">View All Appointments</a>
    </div>

    <?php if (!empty($todaySchedule)): ?>
        <div class="table-responsive">
            <table class="table cc-table align-middle small mb-0">
                <thead>
                    <tr>
                        <th>Time</th>
                        <th>Patient</th>
                        <th>Mode / Room</th>
                        <th>Status</th>
                        <th class="text-end">Update Status</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($todaySchedule as $app): ?>
                        <tr>
                            <td class="fw-semibold text-nowrap"><?= e(substr($app['appointment_time'], 0, 5)) ?></td>
                            <td>
                                <div class="fw-semibold"><?= e($app['patient_name']) ?></div>
                                <div class="text-muted">Blood: <?= e($app['blood_group'] ?: 'N/A') ?></div>
                            </td>
                            <td>
                                <div><?= e($app['room']) ?></div>
                                <span class="badge text-bg-light border text-capitalize"><?= e($app['mode']) ?></span>
                            </td>
                            <td>
                                <span class="badge rounded-pill <?= e($statusPill[$app['status']] ?? 'text-bg-secondary') ?> text-capitalize">
                                    <?= e($app['status']) ?>
                                </span>
                            </td>
                            <td class="text-end text-nowrap">
                                <?php if ($app['status'] !== 'cancelled'): ?>
                                    <form method="POST" action="<?= e(url('/doctor/appointments/status')) ?>" class="d-inline-flex gap-1 align-items-center">
                                        <?= csrfField() ?>
                                        <input type="hidden" name="appointment_id" value="<?= e((string) $app['id']) ?>">
                                        <input type="hidden" name="return_to" value="/doctor/dashboard">
                                        <select name="status" class="form-select form-select-sm" style="width: 130px;">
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
            <i class="bi bi-calendar2-check fs-2 d-block mb-2"></i>
            No appointments scheduled for today. Check <a href="<?= e(url('/doctor/appointments')) ?>">all upcoming appointments</a>.
        </div>
    <?php endif; ?>
</div>
