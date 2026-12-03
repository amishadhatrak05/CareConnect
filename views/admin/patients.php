<?php
/**
 * Admin Patients Management View
 */
?>
<div class="row g-4">
    <div class="col-12 col-lg-4">
        <div class="cc-card p-4">
            <div class="cc-card-header">
                <div>
                    <h2 class="h6 fw-bold mb-0 cc-heading"><i class="bi bi-person-plus text-primary me-2"></i>Add New Patient</h2>
                    <div class="small text-muted">Register a patient account from clinic desk</div>
                </div>
            </div>

            <form method="POST" action="<?= e(url('/admin/patients')) ?>" class="needs-validation" novalidate>
                <?= csrfField() ?>

                <div class="mb-2">
                    <label class="form-label small fw-semibold">Full Name</label>
                    <input type="text" name="full_name" class="form-control form-control-sm" value="<?= e(old('full_name')) ?>" minlength="2" required>
                </div>
                <div class="mb-2">
                    <label class="form-label small fw-semibold">Email Address</label>
                    <input type="email" name="email" class="form-control form-control-sm" value="<?= e(old('email')) ?>" required>
                </div>
                <div class="mb-2">
                    <label class="form-label small fw-semibold">Temporary Password (min 8)</label>
                    <input type="password" name="password" class="form-control form-control-sm" minlength="8" required>
                </div>
                <div class="row g-2 mb-2">
                    <div class="col-6">
                        <label class="form-label small fw-semibold">Blood Group</label>
                        <select name="blood_group" class="form-select form-select-sm">
                            <option value="">Unspecified</option>
                            <?php foreach (['A+', 'A-', 'B+', 'B-', 'AB+', 'AB-', 'O+', 'O-'] as $bg): ?>
                                <option value="<?= e($bg) ?>"><?= e($bg) ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="col-6">
                        <label class="form-label small fw-semibold">Gender</label>
                        <select name="gender" class="form-select form-select-sm">
                            <option value="">Unspecified</option>
                            <option value="female">Female</option>
                            <option value="male">Male</option>
                            <option value="other">Other</option>
                        </select>
                    </div>
                </div>
                <div class="row g-2 mb-3">
                    <div class="col-6">
                        <label class="form-label small fw-semibold">Date of Birth</label>
                        <input type="date" name="date_of_birth" class="form-control form-control-sm">
                    </div>
                    <div class="col-6">
                        <label class="form-label small fw-semibold">Phone</label>
                        <input type="text" name="phone" class="form-control form-control-sm">
                    </div>
                </div>

                <button type="submit" class="btn btn-cc-primary btn-sm w-100 py-2" data-loading-text="Adding patient...">
                    <i class="bi bi-plus-circle me-1"></i> Add Patient
                </button>
            </form>
        </div>
    </div>

    <div class="col-12 col-lg-8">
        <div class="cc-card p-4">
            <div class="cc-card-header">
                <div>
                    <h2 class="h6 fw-bold mb-0 cc-heading"><i class="bi bi-people-fill text-primary me-2"></i>Patients Directory</h2>
                    <div class="small text-muted"><?= e((string) count($patients)) ?> patient(s)</div>
                </div>
            </div>

            <form method="GET" action="<?= e(url('/admin/patients')) ?>" class="d-flex gap-2 mb-4">
                <input type="text" name="q" class="form-control form-control-sm" value="<?= e($search) ?>"
                       placeholder="Search patients by name, email, phone, or blood group...">
                <button type="submit" class="btn btn-primary btn-sm px-3">Search</button>
                <?php if ($search !== ''): ?>
                    <a href="<?= e(url('/admin/patients')) ?>" class="btn btn-outline-secondary btn-sm">Clear</a>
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
                                <th>Registered</th>
                                <th class="text-end">Details</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($patients as $p): ?>
                                <tr>
                                    <td>
                                        <div class="d-flex align-items-center gap-2">
                                            <span class="cc-avatar-sm"><?= e(strtoupper(substr($p['full_name'], 0, 2))) ?></span>
                                            <div>
                                                <div class="fw-semibold text-dark"><?= e($p['full_name']) ?></div>
                                                <div class="text-muted"><?= e($p['email']) ?></div>
                                            </div>
                                        </div>
                                    </td>
                                    <td><span class="cc-badge cc-badge-primary"><?= e($p['blood_group'] ?: 'N/A') ?></span></td>
                                    <td class="cc-tabular"><?= e($p['phone'] ?: '—') ?></td>
                                    <td class="text-muted text-nowrap cc-tabular"><?= e(date('M d, Y', strtotime($p['registered_at']))) ?></td>
                                    <td class="text-end">
                                        <button type="button" class="btn btn-sm btn-outline-primary"
                                                data-bs-toggle="modal" data-bs-target="#adminPatModal<?= e((string) $p['id']) ?>">
                                            View
                                        </button>
                                    </td>
                                </tr>

                                <div class="modal fade" id="adminPatModal<?= e((string) $p['id']) ?>" tabindex="-1" aria-hidden="true">
                                    <div class="modal-dialog modal-dialog-centered">
                                        <div class="modal-content border-0 shadow">
                                            <div class="modal-header bg-light">
                                                <h5 class="modal-title h6 fw-bold cc-heading"><?= e($p['full_name']) ?></h5>
                                                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                            </div>
                                            <div class="modal-body small">
                                                <dl class="row mb-0">
                                                    <dt class="col-sm-4 text-muted">Email</dt>
                                                    <dd class="col-sm-8"><?= e($p['email']) ?></dd>
                                                    <dt class="col-sm-4 text-muted">DOB / Gender</dt>
                                                    <dd class="col-sm-8 cc-tabular"><?= e($p['date_of_birth'] ?: '—') ?> &bull; <?= e(ucfirst((string) ($p['gender'] ?: '—'))) ?></dd>
                                                    <dt class="col-sm-4 text-muted">Blood Group</dt>
                                                    <dd class="col-sm-8"><?= e($p['blood_group'] ?: 'N/A') ?></dd>
                                                    <dt class="col-sm-4 text-muted">Allergies</dt>
                                                    <dd class="col-sm-8"><?= e($p['allergies'] ?: 'None reported') ?></dd>
                                                    <dt class="col-sm-4 text-muted">Emergency Contact</dt>
                                                    <dd class="col-sm-8"><?= e($p['emergency_contact_name'] ?: '—') ?> <?= !empty($p['emergency_contact_phone']) ? '(' . e($p['emergency_contact_phone']) . ')' : '' ?></dd>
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
                <div class="cc-empty-state">No patients found.</div>
            <?php endif; ?>
        </div>
    </div>
</div>
