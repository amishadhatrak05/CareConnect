<?php
/**
 * Doctor Appointments Queue & Status Management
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
            <h2 class="h6 fw-bold mb-0 cc-heading"><i class="bi bi-calendar2-week text-primary me-2"></i>Appointments Queue</h2>
            <div class="small text-muted">Filter consultations or update live statuses</div>
        </div>
        <div class="cc-filter-pills">
            <a href="<?= e(url('/doctor/appointments')) ?>"
               class="cc-filter-pill <?= ($statusFilter === '' && !$todayOnly) ? 'active' : '' ?>">All</a>
            <a href="<?= e(url('/doctor/appointments?scope=today')) ?>"
               class="cc-filter-pill <?= $todayOnly ? 'active' : '' ?>">Today</a>
            <?php foreach (['upcoming', 'in-progress', 'completed'] as $st): ?>
                <a href="<?= e(url('/doctor/appointments?status=' . urlencode($st))) ?>"
                   class="cc-filter-pill text-capitalize <?= $statusFilter === $st ? 'active' : '' ?>">
                    <?= e($st) ?>
                </a>
            <?php endforeach; ?>
        </div>
    </div>

    <?php if (!empty($appointments)): ?>
        <div class="table-responsive">
            <table class="table cc-table align-middle small mb-0">
                <thead>
                    <tr>
                        <th>Date &amp; Time</th>
                        <th>Patient</th>
                        <th>Location / Mode</th>
                        <th>Status</th>
                        <th class="text-end">Update Status &amp; Details</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($appointments as $app): ?>
                        <tr>
                            <td class="fw-semibold text-nowrap cc-tabular">
                                <?= e(date('M d, Y', strtotime($app['appointment_date']))) ?><br>
                                <span class="text-muted fw-normal"><?= e(substr($app['appointment_time'], 0, 5)) ?></span>
                            </td>
                            <td>
                                <div class="d-flex align-items-center gap-2">
                                    <span class="cc-avatar-sm"><?= e(strtoupper(substr($app['patient_name'], 0, 2))) ?></span>
                                    <div>
                                        <div class="fw-semibold text-dark"><?= e($app['patient_name']) ?></div>
                                        <div class="text-muted"><?= e($app['patient_email']) ?></div>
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
                                <button type="button" class="btn btn-sm btn-outline-secondary me-1"
                                        data-bs-toggle="modal" data-bs-target="#docAppModal<?= e((string) $app['id']) ?>">
                                    Details
                                </button>
                                <?php if ($app['status'] !== 'cancelled'): ?>
                                    <form method="POST" action="<?= e(url('/doctor/appointments/status')) ?>" class="d-inline-flex gap-1 align-items-center">
                                        <?= csrfField() ?>
                                        <input type="hidden" name="appointment_id" value="<?= e((string) $app['id']) ?>">
                                        <input type="hidden" name="return_to" value="/doctor/appointments">
                                        <select name="status" class="form-select form-select-sm" style="width: 132px;">
                                            <?php foreach (['upcoming', 'in-progress', 'completed'] as $opt): ?>
                                                <option value="<?= e($opt) ?>" <?= $app['status'] === $opt ? 'selected' : '' ?>><?= e(ucfirst($opt)) ?></option>
                                            <?php endforeach; ?>
                                        </select>
                                        <button type="submit" class="btn btn-sm btn-primary">Save</button>
                                    </form>
                                <?php endif; ?>
                            </td>
                        </tr>

                        <!-- Details Modal -->
                        <div class="modal fade" id="docAppModal<?= e((string) $app['id']) ?>" tabindex="-1" aria-hidden="true">
                            <div class="modal-dialog modal-dialog-centered">
                                <div class="modal-content border-0 shadow">
                                    <div class="modal-header bg-light">
                                        <h5 class="modal-title h6 fw-bold cc-heading">Appointment #<?= e((string) $app['id']) ?></h5>
                                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                    </div>
                                    <div class="modal-body small">
                                        <dl class="row mb-0">
                                            <dt class="col-sm-4 text-muted">Patient</dt>
                                            <dd class="col-sm-8 fw-semibold"><?= e($app['patient_name']) ?> (Blood: <?= e($app['blood_group'] ?: 'N/A') ?>)</dd>
                                            <dt class="col-sm-4 text-muted">Phone</dt>
                                            <dd class="col-sm-8"><?= e($app['patient_phone'] ?: 'Not provided') ?></dd>
                                            <dt class="col-sm-4 text-muted">Date &amp; Time</dt>
                                            <dd class="col-sm-8 cc-tabular"><?= e($app['appointment_date']) ?> at <?= e(substr($app['appointment_time'], 0, 5)) ?></dd>
                                            <dt class="col-sm-4 text-muted">Room / Mode</dt>
                                            <dd class="col-sm-8"><?= e($app['room']) ?> (<?= e(ucfirst($app['mode'])) ?>)</dd>
                                            <dt class="col-sm-4 text-muted">Patient Notes</dt>
                                            <dd class="col-sm-8"><?= e($app['notes'] ?: 'None') ?></dd>
                                        </dl>
                                    </div>
                                    <div class="modal-footer">
                                        <a href="<?= e(url('/doctor/notes?patient_id=' . (int) $app['patient_id'])) ?>" class="btn btn-sm btn-cc-primary">
                                            Write / View Clinical Notes
                                        </a>
                                    </div>
                                </div>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    <?php else: ?>
        <div class="cc-empty-state">
            <i class="bi bi-calendar-x fs-2 d-block mb-2"></i>
            No appointments found for this filter.
        </div>
    <?php endif; ?>
</div>
