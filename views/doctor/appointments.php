<?php
/**
 * Doctor Appointments Queue & Status Management
 */
$statusPill = [
    'upcoming'    => 'text-bg-primary',
    'in-progress' => 'text-bg-warning',
    'completed'   => 'text-bg-success',
    'cancelled'   => 'text-bg-secondary',
];
?>
<div class="cc-card p-4">
    <div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-4">
        <div>
            <h2 class="h6 fw-bold mb-0">Appointments Queue</h2>
            <div class="small text-muted">Filter by status or focus on today's consultations</div>
        </div>
        <div class="d-flex flex-wrap gap-2">
            <a href="<?= e(url('/doctor/appointments')) ?>"
               class="btn btn-sm <?= ($statusFilter === '' && !$todayOnly) ? 'btn-primary' : 'btn-outline-secondary' ?>">All</a>
            <a href="<?= e(url('/doctor/appointments?scope=today')) ?>"
               class="btn btn-sm <?= $todayOnly ? 'btn-primary' : 'btn-outline-secondary' ?>">Today</a>
            <?php foreach (['upcoming', 'in-progress', 'completed'] as $st): ?>
                <a href="<?= e(url('/doctor/appointments?status=' . urlencode($st))) ?>"
                   class="btn btn-sm text-capitalize <?= $statusFilter === $st ? 'btn-primary' : 'btn-outline-secondary' ?>">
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
                            <td class="fw-semibold text-nowrap">
                                <?= e(date('M d, Y', strtotime($app['appointment_date']))) ?><br>
                                <span class="text-muted fw-normal"><?= e(substr($app['appointment_time'], 0, 5)) ?></span>
                            </td>
                            <td>
                                <div class="fw-semibold"><?= e($app['patient_name']) ?></div>
                                <div class="text-muted"><?= e($app['patient_email']) ?></div>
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
                                <button type="button" class="btn btn-sm btn-outline-secondary me-1"
                                        data-bs-toggle="modal" data-bs-target="#docAppModal<?= e((string) $app['id']) ?>">
                                    Details
                                </button>
                                <?php if ($app['status'] !== 'cancelled'): ?>
                                    <form method="POST" action="<?= e(url('/doctor/appointments/status')) ?>" class="d-inline-flex gap-1 align-items-center">
                                        <?= csrfField() ?>
                                        <input type="hidden" name="appointment_id" value="<?= e((string) $app['id']) ?>">
                                        <input type="hidden" name="return_to" value="/doctor/appointments">
                                        <select name="status" class="form-select form-select-sm" style="width: 130px;">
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
                                <div class="modal-content">
                                    <div class="modal-header">
                                        <h5 class="modal-title h6 fw-bold">Appointment #<?= e((string) $app['id']) ?></h5>
                                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                    </div>
                                    <div class="modal-body small">
                                        <dl class="row mb-0">
                                            <dt class="col-sm-4 text-muted">Patient</dt>
                                            <dd class="col-sm-8 fw-semibold"><?= e($app['patient_name']) ?> (Blood: <?= e($app['blood_group'] ?: 'N/A') ?>)</dd>
                                            <dt class="col-sm-4 text-muted">Phone</dt>
                                            <dd class="col-sm-8"><?= e($app['patient_phone'] ?: 'Not provided') ?></dd>
                                            <dt class="col-sm-4 text-muted">Date &amp; Time</dt>
                                            <dd class="col-sm-8"><?= e($app['appointment_date']) ?> at <?= e(substr($app['appointment_time'], 0, 5)) ?></dd>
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
