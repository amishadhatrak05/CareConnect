<?php
/**
 * Admin All Appointments View
 */
$statusPill = [
    'upcoming'    => 'cc-badge-primary',
    'in-progress' => 'cc-badge-warning',
    'completed'   => 'cc-badge-success',
    'cancelled'   => 'cc-badge-secondary',
];
?>
<div class="cc-card p-4">
    <div class="cc-card-header">
        <div>
            <h2 class="h6 fw-bold mb-0 cc-heading"><i class="bi bi-calendar-range text-primary me-2"></i>All Clinic Appointments</h2>
            <div class="small text-muted"><?= e((string) count($appointments)) ?> appointment(s) matching filters</div>
        </div>
    </div>

    <form method="GET" action="<?= e(url('/admin/appointments')) ?>" class="row g-2 align-items-end mb-4 p-3 rounded-3 bg-light border">
        <div class="col-12 col-sm-6">
            <label class="form-label small fw-semibold mb-1">Search Appointments</label>
            <input type="text" name="q" class="form-control form-control-sm bg-white" value="<?= e($search) ?>"
                   placeholder="Search by patient, doctor, specialty, or room...">
        </div>
        <div class="col-6 col-sm-3">
            <label class="form-label small fw-semibold mb-1">Status</label>
            <select name="status" class="form-select form-select-sm bg-white">
                <option value="">All Statuses</option>
                <?php foreach (['upcoming', 'in-progress', 'completed', 'cancelled'] as $st): ?>
                    <option value="<?= e($st) ?>" <?= $statusFilter === $st ? 'selected' : '' ?>><?= e(ucfirst($st)) ?></option>
                <?php endforeach; ?>
            </select>
        </div>
        <div class="col-6 col-sm-3 d-flex gap-2">
            <button type="submit" class="btn btn-primary btn-sm flex-fill">Apply</button>
            <a href="<?= e(url('/admin/appointments')) ?>" class="btn btn-outline-secondary btn-sm bg-white">Reset</a>
        </div>
    </form>

    <?php if (!empty($appointments)): ?>
        <div class="table-responsive">
            <table class="table cc-table align-middle small mb-0">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Date &amp; Time</th>
                        <th>Patient</th>
                        <th>Doctor</th>
                        <th>Room / Mode</th>
                        <th>Status</th>
                        <th class="text-end">Details</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($appointments as $app): ?>
                        <tr>
                            <td class="text-muted cc-tabular">#<?= e((string) $app['id']) ?></td>
                            <td class="fw-semibold text-nowrap cc-tabular">
                                <?= e(date('M d, Y', strtotime($app['appointment_date']))) ?><br>
                                <span class="text-muted fw-normal"><?= e(substr($app['appointment_time'], 0, 5)) ?></span>
                            </td>
                            <td class="fw-semibold text-dark"><?= e($app['patient_name']) ?></td>
                            <td>
                                <div class="fw-semibold"><?= e($app['doctor_name']) ?></div>
                                <div class="text-muted"><?= e($app['doctor_specialty']) ?></div>
                            </td>
                            <td><?= e($app['room']) ?> &bull; <span class="text-capitalize"><?= e($app['mode']) ?></span></td>
                            <td>
                                <span class="cc-badge <?= e($statusPill[$app['status']] ?? 'cc-badge-secondary') ?> text-capitalize">
                                    <?= e($app['status']) ?>
                                </span>
                            </td>
                            <td class="text-end">
                                <button type="button" class="btn btn-sm btn-outline-primary"
                                        data-bs-toggle="modal" data-bs-target="#adminAppModal<?= e((string) $app['id']) ?>">
                                    View
                                </button>
                            </td>
                        </tr>

                        <div class="modal fade" id="adminAppModal<?= e((string) $app['id']) ?>" tabindex="-1" aria-hidden="true">
                            <div class="modal-dialog modal-dialog-centered">
                                <div class="modal-content border-0 shadow">
                                    <div class="modal-header bg-light">
                                        <h5 class="modal-title h6 fw-bold cc-heading">Appointment #<?= e((string) $app['id']) ?></h5>
                                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                    </div>
                                    <div class="modal-body small">
                                        <dl class="row mb-0">
                                            <dt class="col-sm-4 text-muted">Patient</dt>
                                            <dd class="col-sm-8 fw-semibold"><?= e($app['patient_name']) ?></dd>
                                            <dt class="col-sm-4 text-muted">Doctor</dt>
                                            <dd class="col-sm-8"><?= e($app['doctor_name']) ?> (<?= e($app['doctor_specialty']) ?>)</dd>
                                            <dt class="col-sm-4 text-muted">Schedule</dt>
                                            <dd class="col-sm-8 cc-tabular"><?= e($app['appointment_date']) ?> at <?= e(substr($app['appointment_time'], 0, 5)) ?></dd>
                                            <dt class="col-sm-4 text-muted">Room / Mode</dt>
                                            <dd class="col-sm-8"><?= e($app['room']) ?> (<?= e(ucfirst($app['mode'])) ?>)</dd>
                                            <dt class="col-sm-4 text-muted">Status</dt>
                                            <dd class="col-sm-8 text-capitalize"><?= e($app['status']) ?></dd>
                                            <dt class="col-sm-4 text-muted">Notes</dt>
                                            <dd class="col-sm-8"><?= e($app['notes'] ?: 'None') ?></dd>
                                        </dl>
                                    </div>
                                </div>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    <?php else: ?>
        <div class="cc-empty-state">No appointments matched your filters.</div>
    <?php endif; ?>
</div>
