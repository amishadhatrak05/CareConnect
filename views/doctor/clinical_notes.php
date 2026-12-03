<?php
/**
 * Doctor Clinical Notes View (Add & View Consultation Notes)
 */
?>
<div class="row g-4">
    <div class="col-12 col-lg-5">
        <div class="cc-card p-4">
            <div class="cc-card-header">
                <div>
                    <h2 class="h6 fw-bold mb-0 cc-heading"><i class="bi bi-journal-medical text-primary me-2"></i>Add Clinical Note</h2>
                    <div class="small text-muted">Saved directly to MySQL for your authorized patient</div>
                </div>
            </div>

            <form method="POST" action="<?= e(url('/doctor/notes')) ?>" class="needs-validation" novalidate>
                <?= csrfField() ?>

                <div class="mb-3">
                    <label for="notePatient" class="form-label small fw-semibold">Patient</label>
                    <select id="notePatient" name="patient_id" class="form-select form-select-sm" required>
                        <option value="">Select authorized patient...</option>
                        <?php $preselect = (int) old('patient_id', (string) $filterPatientId); ?>
                        <?php foreach ($patients as $p): ?>
                            <option value="<?= e((string) $p['id']) ?>" <?= $preselect === (int) $p['id'] ? 'selected' : '' ?>>
                                <?= e($p['full_name']) ?> (<?= e($p['blood_group'] ?: 'N/A') ?>)
                            </option>
                        <?php endforeach; ?>
                    </select>
                    <div class="invalid-feedback">Please choose a patient.</div>
                </div>

                <div class="mb-3">
                    <label for="noteAppointment" class="form-label small fw-semibold">Linked Appointment (Optional)</label>
                    <select id="noteAppointment" name="appointment_id" class="form-select form-select-sm">
                        <option value="">General consultation (unlinked)</option>
                        <?php foreach ($appointments as $a): ?>
                            <option value="<?= e((string) $a['id']) ?>">
                                #<?= e((string) $a['id']) ?> – <?= e($a['patient_name']) ?> (<?= e($a['appointment_date']) ?>)
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <div class="mb-3">
                    <label for="noteDiagnosis" class="form-label small fw-semibold">Diagnosis</label>
                    <textarea id="noteDiagnosis" name="diagnosis" class="form-control form-control-sm" rows="3"
                              placeholder="Primary assessment and clinical findings..." required><?= e(old('diagnosis')) ?></textarea>
                    <div class="invalid-feedback">Diagnosis is required.</div>
                </div>

                <div class="mb-3">
                    <label for="noteTreatment" class="form-label small fw-semibold">Treatment Plan</label>
                    <textarea id="noteTreatment" name="treatment" class="form-control form-control-sm" rows="3"
                              placeholder="Medications, lifestyle recommendations, procedures..." required><?= e(old('treatment')) ?></textarea>
                    <div class="invalid-feedback">Treatment plan is required.</div>
                </div>

                <div class="mb-3">
                    <label for="noteFollowUp" class="form-label small fw-semibold">Follow-Up Instructions</label>
                    <textarea id="noteFollowUp" name="follow_up" class="form-control form-control-sm" rows="2"
                              placeholder="Return in 2 weeks, repeat lab panel..."><?= e(old('follow_up')) ?></textarea>
                </div>

                <button type="submit" class="btn btn-cc-primary btn-sm w-100 py-2" data-loading-text="Saving note...">
                    <i class="bi bi-check2-circle me-1"></i> Save Clinical Note
                </button>
            </form>
        </div>
    </div>

    <div class="col-12 col-lg-7">
        <div class="cc-card p-4">
            <div class="cc-card-header">
                <div>
                    <h3 class="h6 fw-bold mb-0 cc-heading">Recorded Clinical Notes</h3>
                    <div class="small text-muted"><?= e((string) count($notes)) ?> consultation note(s)</div>
                </div>
                <?php if ($filterPatientId > 0): ?>
                    <a href="<?= e(url('/doctor/notes')) ?>" class="btn btn-sm btn-outline-secondary">Show All Patients</a>
                <?php endif; ?>
            </div>

            <?php if (!empty($notes)): ?>
                <div class="cc-timeline">
                    <?php foreach ($notes as $n): ?>
                        <div class="cc-timeline-item">
                            <span class="cc-timeline-dot"></span>
                            <div class="p-3 rounded-3 border bg-light bg-opacity-60 small">
                                <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-2">
                                    <div>
                                        <span class="fw-bold text-primary"><?= e($n['patient_name']) ?></span>
                                        <?php if (!empty($n['appointment_date'])): ?>
                                            <span class="text-muted cc-tabular">&bull; Visit <?= e($n['appointment_date']) ?></span>
                                        <?php endif; ?>
                                    </div>
                                    <div class="d-flex align-items-center gap-2">
                                        <?php if ((int) $n['is_sample'] === 1): ?>
                                            <span class="cc-badge cc-badge-secondary">Sample</span>
                                        <?php endif; ?>
                                        <span class="text-muted cc-tabular"><?= e(date('M d, Y H:i', strtotime($n['created_at']))) ?></span>
                                    </div>
                                </div>
                                <div class="mb-1"><strong>Diagnosis:</strong> <?= e($n['diagnosis']) ?></div>
                                <div class="mb-1"><strong>Treatment:</strong> <?= e($n['treatment']) ?></div>
                                <?php if (!empty($n['follow_up'])): ?>
                                    <div class="text-muted"><strong>Follow-Up:</strong> <?= e($n['follow_up']) ?></div>
                                <?php endif; ?>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
            <?php else: ?>
                <div class="cc-empty-state">No clinical notes found.</div>
            <?php endif; ?>
        </div>
    </div>
</div>
