<?php
/**
 * Doctor Authorized Patients Directory & Detail View
 */
?>
<div class="row g-4">
    <div class="col-12 <?= $selectedPatient ? 'col-lg-6' : '' ?>">
        <div class="cc-card p-4">
            <form method="GET" action="<?= e(url('/doctor/patients')) ?>" class="d-flex gap-2 mb-4">
                <input type="text" name="q" class="form-control form-control-sm" value="<?= e($search) ?>"
                       placeholder="Search authorized patients by name, email, or blood group...">
                <button type="submit" class="btn btn-primary btn-sm px-3">Search</button>
                <?php if ($search !== ''): ?>
                    <a href="<?= e(url('/doctor/patients')) ?>" class="btn btn-outline-secondary btn-sm">Clear</a>
                <?php endif; ?>
            </form>

            <?php if (!empty($patients)): ?>
                <div class="table-responsive">
                    <table class="table cc-table align-middle small mb-0">
                        <thead>
                            <tr>
                                <th>Patient</th>
                                <th>Blood Group</th>
                                <th>Phone</th>
                                <th class="text-end">Details</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($patients as $p): ?>
                                <tr>
                                    <td>
                                        <div class="fw-semibold"><?= e($p['full_name']) ?></div>
                                        <div class="text-muted"><?= e($p['email']) ?></div>
                                    </td>
                                    <td><span class="badge text-bg-light border"><?= e($p['blood_group'] ?: 'N/A') ?></span></td>
                                    <td><?= e($p['phone'] ?: '—') ?></td>
                                    <td class="text-end">
                                        <a href="<?= e(url('/doctor/patients?patient_id=' . (int) $p['id'] . ($search !== '' ? '&q=' . urlencode($search) : ''))) ?>"
                                           class="btn btn-sm btn-outline-primary">View Chart</a>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            <?php else: ?>
                <div class="cc-empty-state">No authorized patients matched your search.</div>
            <?php endif; ?>
        </div>
    </div>

    <?php if ($selectedPatient): ?>
    <div class="col-12 col-lg-6">
        <div class="cc-card p-4">
            <div class="d-flex justify-content-between align-items-start mb-3">
                <div>
                    <h2 class="h6 fw-bold mb-0"><?= e($selectedPatient['full_name']) ?></h2>
                    <div class="small text-muted"><?= e($selectedPatient['email']) ?> &bull; Blood Group: <?= e($selectedPatient['blood_group'] ?: 'N/A') ?></div>
                </div>
                <a href="<?= e(url('/doctor/notes?patient_id=' . (int) $selectedPatient['id'])) ?>" class="btn btn-sm btn-cc-primary">+ Clinical Note</a>
            </div>

            <dl class="row small mb-3">
                <dt class="col-sm-4 text-muted">Date of Birth</dt>
                <dd class="col-sm-8"><?= e($selectedPatient['date_of_birth'] ?: 'Not specified') ?></dd>
                <dt class="col-sm-4 text-muted">Allergies</dt>
                <dd class="col-sm-8 text-danger fw-medium"><?= e($selectedPatient['allergies'] ?: 'None reported') ?></dd>
                <dt class="col-sm-4 text-muted">Emergency Contact</dt>
                <dd class="col-sm-8"><?= e($selectedPatient['emergency_contact_name'] ?: '—') ?> <?= !empty($selectedPatient['emergency_contact_phone']) ? '(' . e($selectedPatient['emergency_contact_phone']) . ')' : '' ?></dd>
            </dl>

            <h3 class="small fw-bold text-uppercase text-muted mb-2">Recent Vitals</h3>
            <?php if (!empty($selectedVitals)): ?>
                <div class="table-responsive mb-3">
                    <table class="table table-sm small mb-0">
                        <thead>
                            <tr><th>Date</th><th>BP</th><th>HR</th><th>Glucose</th><th>SpO2</th></tr>
                        </thead>
                        <tbody>
                            <?php foreach ($selectedVitals as $v): ?>
                                <tr>
                                    <td><?= e(date('M d', strtotime($v['recorded_at']))) ?></td>
                                    <td><?= e((string) $v['systolic_bp']) ?>/<?= e((string) $v['diastolic_bp']) ?></td>
                                    <td><?= e((string) $v['heart_rate']) ?></td>
                                    <td><?= e((string) $v['blood_glucose']) ?></td>
                                    <td><?= e((string) $v['spo2']) ?>%</td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            <?php else: ?>
                <p class="small text-muted">No vitals logged yet.</p>
            <?php endif; ?>

            <h3 class="small fw-bold text-uppercase text-muted mb-2">Your Clinical Notes</h3>
            <?php if (!empty($selectedNotes)): ?>
                <div class="d-flex flex-column gap-2">
                    <?php foreach ($selectedNotes as $n): ?>
                        <div class="p-3 rounded-3 bg-light border small">
                            <div class="fw-semibold"><?= e($n['diagnosis']) ?></div>
                            <div class="text-muted">Treatment: <?= e($n['treatment']) ?></div>
                            <div class="text-muted" style="font-size: 0.75rem;"><?= e(date('M d, Y H:i', strtotime($n['created_at']))) ?></div>
                        </div>
                    <?php endforeach; ?>
                </div>
            <?php else: ?>
                <p class="small text-muted mb-0">No clinical notes recorded for this patient yet.</p>
            <?php endif; ?>
        </div>
    </div>
    <?php endif; ?>
</div>
