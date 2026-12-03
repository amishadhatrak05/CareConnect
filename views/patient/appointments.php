<?php
/**
 * Patient Appointments View (Search, Filter, Book, Cancel, View Details)
 */
$statusBadge = [
    'upcoming'    => 'cc-badge-primary',
    'in-progress' => 'cc-badge-warning',
    'completed'   => 'cc-badge-success',
    'cancelled'   => 'cc-badge-secondary',
];
?>

<div class="row g-4">
    <!-- Left: Book New Appointment Form -->
    <div class="col-12 col-lg-4">
        <div class="cc-card p-4">
            <div class="cc-card-header">
                <div>
                    <h2 class="h6 fw-bold mb-0 cc-heading"><i class="bi bi-calendar-plus text-primary me-2"></i>Book New Appointment</h2>
                    <div class="small text-muted">Real-time doctor conflict validation</div>
                </div>
            </div>

            <form method="POST" action="<?= e(url('/patient/appointments/book')) ?>" class="needs-validation" novalidate>
                <?= csrfField() ?>

                <div class="mb-3">
                    <label for="bookDoctor" class="form-label small fw-semibold">Doctor</label>
                    <select class="form-select form-select-sm" id="bookDoctor" name="doctor_id" required>
                        <option value="">Choose an active doctor...</option>
                        <?php foreach ($activeDoctors as $doc): ?>
                            <option value="<?= e((string) $doc['id']) ?>"
                                    data-room="<?= e($doc['room_number']) ?>"
                                    <?= old('doctor_id') === (string) $doc['id'] ? 'selected' : '' ?>>
                                <?= e($doc['full_name']) ?> (<?= e($doc['specialty']) ?>)
                            </option>
                        <?php endforeach; ?>
                    </select>
                    <div class="invalid-feedback">Please select a doctor.</div>
                </div>

                <div class="row g-2 mb-3">
                    <div class="col-6">
                        <label for="bookDate" class="form-label small fw-semibold">Date</label>
                        <input type="date" class="form-control form-control-sm" id="bookDate" name="appointment_date"
                               min="<?= e(date('Y-m-d')) ?>" value="<?= e(old('appointment_date', date('Y-m-d', strtotime('+1 day')))) ?>" required>
                        <div class="invalid-feedback">Select a valid date.</div>
                    </div>
                    <div class="col-6">
                        <label for="bookTime" class="form-label small fw-semibold">Time</label>
                        <input type="time" class="form-control form-control-sm" id="bookTime" name="appointment_time"
                               value="<?= e(old('appointment_time', '10:00')) ?>" required>
                        <div class="invalid-feedback">Select a valid time.</div>
                    </div>
                </div>

                <div class="row g-2 mb-3">
                    <div class="col-6">
                        <label for="bookMode" class="form-label small fw-semibold">Mode</label>
                        <select class="form-select form-select-sm" id="bookMode" name="mode" required>
                            <option value="in-person" <?= old('mode', 'in-person') === 'in-person' ? 'selected' : '' ?>>In-Person</option>
                            <option value="telehealth" <?= old('mode') === 'telehealth' ? 'selected' : '' ?>>Telehealth</option>
                        </select>
                    </div>
                    <div class="col-6">
                        <label for="bookRoom" class="form-label small fw-semibold">Room</label>
                        <input type="text" class="form-control form-control-sm" id="bookRoom" name="room"
                               value="<?= e(old('room', 'Room 101')) ?>" placeholder="Room 204" required>
                    </div>
                </div>

                <div class="mb-3">
                    <label for="bookNotes" class="form-label small fw-semibold">Notes / Reason for Visit</label>
                    <textarea class="form-control form-control-sm" id="bookNotes" name="notes" rows="3"
                              placeholder="Briefly describe symptoms or consultation goal..."><?= e(old('notes')) ?></textarea>
                </div>

                <button type="submit" class="btn btn-cc-primary btn-sm w-100 py-2" data-loading-text="Booking...">
                    <i class="bi bi-check2-circle me-1"></i> Confirm Appointment
                </button>
            </form>
        </div>
    </div>

    <!-- Right: Search, Filter & Appointments List -->
    <div class="col-12 col-lg-8">
        <div class="cc-card p-4">
            <div class="cc-card-header">
                <div>
                    <h2 class="h6 fw-bold mb-0 cc-heading"><i class="bi bi-calendar2-check text-primary me-2"></i>Your Appointments</h2>
                    <div class="small text-muted"><?= e((string) count($appointments)) ?> appointment(s) found</div>
                </div>
            </div>

            <form method="GET" action="<?= e(url('/patient/appointments')) ?>" class="row g-2 align-items-end mb-4 p-3 rounded-3 bg-light border">
                <div class="col-12 col-sm-4">
                    <label class="form-label small fw-semibold mb-1">Search Doctor</label>
                    <input type="text" name="doctor" class="form-control form-control-sm bg-white"
                           value="<?= e($filters['doctor']) ?>" placeholder="e.g., Vance">
                </div>
                <div class="col-6 col-sm-3">
                    <label class="form-label small fw-semibold mb-1">Specialty</label>
                    <input type="text" name="specialty" list="specialtyOptions" class="form-control form-control-sm bg-white"
                           value="<?= e($filters['specialty']) ?>" placeholder="Cardiology">
                    <datalist id="specialtyOptions">
                        <?php foreach ($specialties as $sp): ?>
                            <option value="<?= e($sp) ?>">
                        <?php endforeach; ?>
                    </datalist>
                </div>
                <div class="col-6 col-sm-3">
                    <label class="form-label small fw-semibold mb-1">Status</label>
                    <select name="status" class="form-select form-select-sm bg-white">
                        <option value="">All Statuses</option>
                        <?php foreach (['upcoming', 'in-progress', 'completed', 'cancelled'] as $st): ?>
                            <option value="<?= e($st) ?>" <?= $filters['status'] === $st ? 'selected' : '' ?>><?= e(ucfirst($st)) ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="col-12 col-sm-2 d-flex gap-1">
                    <button type="submit" class="btn btn-primary btn-sm flex-fill">Filter</button>
                    <a href="<?= e(url('/patient/appointments')) ?>" class="btn btn-outline-secondary btn-sm bg-white" title="Reset"><i class="bi bi-arrow-counterclockwise"></i></a>
                </div>
            </form>

            <?php if (!empty($appointments)): ?>
                <div class="table-responsive">
                    <table class="table cc-table align-middle small mb-0">
                        <thead>
                            <tr>
                                <th>Date &amp; Time</th>
                                <th>Doctor &amp; Specialty</th>
                                <th>Room / Mode</th>
                                <th>Status</th>
                                <th class="text-end">Actions</th>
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
                                        <div class="fw-semibold text-dark"><?= e($app['doctor_name']) ?></div>
                                        <div class="text-muted"><?= e($app['doctor_specialty']) ?></div>
                                    </td>
                                    <td>
                                        <div class="fw-medium"><?= e($app['room']) ?></div>
                                        <span class="cc-badge cc-badge-secondary text-capitalize" style="padding: 0.15rem 0.5rem;"><?= e($app['mode']) ?></span>
                                    </td>
                                    <td>
                                        <span class="cc-badge <?= e($statusBadge[$app['status']] ?? 'cc-badge-secondary') ?> text-capitalize">
                                            <?= e($app['status']) ?>
                                        </span>
                                    </td>
                                    <td class="text-end text-nowrap">
                                        <button type="button" class="btn btn-sm btn-outline-primary me-1"
                                                data-bs-toggle="modal" data-bs-target="#appDetailModal<?= e((string) $app['id']) ?>">
                                            Details
                                        </button>
                                        <?php if ($app['status'] === 'upcoming'): ?>
                                            <form method="POST" action="<?= e(url('/patient/appointments/cancel')) ?>" class="d-inline"
                                                  onsubmit="return confirm('Cancel this upcoming appointment?');">
                                                <?= csrfField() ?>
                                                <input type="hidden" name="appointment_id" value="<?= e((string) $app['id']) ?>">
                                                <button type="submit" class="btn btn-sm btn-outline-danger">Cancel</button>
                                            </form>
                                        <?php endif; ?>
                                    </td>
                                </tr>

                                <!-- Appointment Details Modal -->
                                <div class="modal fade" id="appDetailModal<?= e((string) $app['id']) ?>" tabindex="-1" aria-hidden="true">
                                    <div class="modal-dialog modal-dialog-centered">
                                        <div class="modal-content border-0 shadow">
                                            <div class="modal-header bg-light">
                                                <h5 class="modal-title h6 fw-bold cc-heading">Appointment #<?= e((string) $app['id']) ?> Details</h5>
                                                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                            </div>
                                            <div class="modal-body small">
                                                <dl class="row mb-0">
                                                    <dt class="col-sm-4 text-muted">Doctor</dt>
                                                    <dd class="col-sm-8 fw-semibold"><?= e($app['doctor_name']) ?> (<?= e($app['doctor_specialty']) ?>)</dd>
                                                    <dt class="col-sm-4 text-muted">Date &amp; Time</dt>
                                                    <dd class="col-sm-8 cc-tabular"><?= e($app['appointment_date']) ?> at <?= e(substr($app['appointment_time'], 0, 5)) ?></dd>
                                                    <dt class="col-sm-4 text-muted">Location / Mode</dt>
                                                    <dd class="col-sm-8"><?= e($app['room']) ?> (<?= e(ucfirst($app['mode'])) ?>)</dd>
                                                    <dt class="col-sm-4 text-muted">Status</dt>
                                                    <dd class="col-sm-8 text-capitalize"><?= e($app['status']) ?></dd>
                                                    <dt class="col-sm-4 text-muted">Your Notes</dt>
                                                    <dd class="col-sm-8"><?= e($app['notes'] ?: 'None provided') ?></dd>
                                                </dl>
                                                <?php if (!empty($app['clinical_diagnosis'])): ?>
                                                    <hr>
                                                    <div class="p-3 rounded-3 bg-light border">
                                                        <div class="fw-bold text-primary mb-1"><i class="bi bi-journal-medical me-1"></i>Consultation Note</div>
                                                        <div class="mb-1"><strong>Diagnosis:</strong> <?= e($app['clinical_diagnosis']) ?></div>
                                                        <div class="mb-1"><strong>Treatment:</strong> <?= e($app['clinical_treatment']) ?></div>
                                                        <?php if (!empty($app['clinical_follow_up'])): ?>
                                                            <div><strong>Follow-up:</strong> <?= e($app['clinical_follow_up']) ?></div>
                                                        <?php endif; ?>
                                                    </div>
                                                <?php endif; ?>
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
                    No appointments match your current filter.
                </div>
            <?php endif; ?>
        </div>
    </div>
</div>

<script>
const docSelect = document.getElementById('bookDoctor');
const modeSelect = document.getElementById('bookMode');
const roomInput = document.getElementById('bookRoom');
function syncRoom() {
    if (modeSelect.value === 'telehealth') {
        roomInput.value = 'Telehealth';
    } else {
        const opt = docSelect.options[docSelect.selectedIndex];
        roomInput.value = opt?.dataset?.room || 'Room 101';
    }
}
docSelect?.addEventListener('change', syncRoom);
modeSelect?.addEventListener('change', syncRoom);
</script>
