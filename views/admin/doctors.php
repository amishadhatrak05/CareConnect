<?php
/**
 * Admin Doctors Management View
 */
$docBadges = [
    'active'   => 'cc-badge-success',
    'on-leave' => 'cc-badge-warning',
    'inactive' => 'cc-badge-secondary',
];
?>
<div class="row g-4">
    <!-- Left: Add Doctor Form -->
    <div class="col-12 col-lg-4">
        <div class="cc-card p-4">
            <div class="cc-card-header">
                <div>
                    <h2 class="h6 fw-bold mb-0 cc-heading"><i class="bi bi-person-plus-fill text-primary me-2"></i>Add New Doctor</h2>
                    <div class="small text-muted">Creates doctor account &amp; clinical profile</div>
                </div>
            </div>

            <form method="POST" action="<?= e(url('/admin/doctors')) ?>" class="needs-validation" novalidate>
                <?= csrfField() ?>

                <div class="mb-2">
                    <label class="form-label small fw-semibold">Full Name</label>
                    <input type="text" name="full_name" class="form-control form-control-sm" value="<?= e(old('full_name')) ?>" placeholder="Dr. Kabir Rao" minlength="2" required>
                </div>
                <div class="mb-2">
                    <label class="form-label small fw-semibold">Email Address</label>
                    <input type="email" name="email" class="form-control form-control-sm" value="<?= e(old('email')) ?>" placeholder="dr.kabir@careconnect.test" required>
                </div>
                <div class="mb-2">
                    <label class="form-label small fw-semibold">Temporary Password (min 8)</label>
                    <input type="password" name="password" class="form-control form-control-sm" minlength="8" required>
                </div>
                <div class="row g-2 mb-2">
                    <div class="col-6">
                        <label class="form-label small fw-semibold">Specialty</label>
                        <input type="text" name="specialty" class="form-control form-control-sm" value="<?= e(old('specialty')) ?>" placeholder="Orthopedics" required>
                    </div>
                    <div class="col-6">
                        <label class="form-label small fw-semibold">License #</label>
                        <input type="text" name="license_number" class="form-control form-control-sm" value="<?= e(old('license_number')) ?>" placeholder="MED-ORT-7102" required>
                    </div>
                </div>
                <div class="row g-2 mb-2">
                    <div class="col-6">
                        <label class="form-label small fw-semibold">Room</label>
                        <input type="text" name="room_number" class="form-control form-control-sm" value="<?= e(old('room_number', 'Room 105')) ?>" required>
                    </div>
                    <div class="col-6">
                        <label class="form-label small fw-semibold">Experience (Yrs)</label>
                        <input type="number" name="experience_years" class="form-control form-control-sm" min="0" max="70" value="<?= e(old('experience_years', '5')) ?>" required>
                    </div>
                </div>
                <div class="row g-2 mb-3">
                    <div class="col-6">
                        <label class="form-label small fw-semibold">Phone</label>
                        <input type="text" name="phone" class="form-control form-control-sm" value="<?= e(old('phone')) ?>">
                    </div>
                    <div class="col-6">
                        <label class="form-label small fw-semibold">Initial Status</label>
                        <select name="status" class="form-select form-select-sm">
                            <option value="active" selected>Active</option>
                            <option value="on-leave">On-Leave</option>
                            <option value="inactive">Inactive</option>
                        </select>
                    </div>
                </div>

                <button type="submit" class="btn btn-cc-primary btn-sm w-100 py-2" data-loading-text="Adding doctor...">
                    <i class="bi bi-plus-circle me-1"></i> Add Doctor
                </button>
            </form>
        </div>
    </div>

    <!-- Right: Search, Filter & Directory -->
    <div class="col-12 col-lg-8">
        <div class="cc-card p-4">
            <div class="cc-card-header">
                <div>
                    <h2 class="h6 fw-bold mb-0 cc-heading"><i class="bi bi-heart-pulse text-primary me-2"></i>Doctors Directory</h2>
                    <div class="small text-muted"><?= e((string) count($doctors)) ?> clinician(s)</div>
                </div>
            </div>

            <form method="GET" action="<?= e(url('/admin/doctors')) ?>" class="row g-2 align-items-end mb-4 p-3 rounded-3 bg-light border">
                <div class="col-12 col-sm-5">
                    <label class="form-label small fw-semibold mb-1">Search Doctors</label>
                    <input type="text" name="q" class="form-control form-control-sm bg-white" value="<?= e($search) ?>" placeholder="Name, email, license...">
                </div>
                <div class="col-6 col-sm-3">
                    <label class="form-label small fw-semibold mb-1">Specialty</label>
                    <select name="specialty" class="form-select form-select-sm bg-white">
                        <option value="">All</option>
                        <?php foreach ($specialties as $sp): ?>
                            <option value="<?= e($sp) ?>" <?= $specialtyFilter === $sp ? 'selected' : '' ?>><?= e($sp) ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="col-6 col-sm-2">
                    <label class="form-label small fw-semibold mb-1">Status</label>
                    <select name="status" class="form-select form-select-sm bg-white">
                        <option value="">All</option>
                        <?php foreach (['active', 'on-leave', 'inactive'] as $st): ?>
                            <option value="<?= e($st) ?>" <?= $statusFilter === $st ? 'selected' : '' ?>><?= e(ucfirst($st)) ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="col-12 col-sm-2 d-flex gap-1">
                    <button type="submit" class="btn btn-primary btn-sm flex-fill">Filter</button>
                    <a href="<?= e(url('/admin/doctors')) ?>" class="btn btn-outline-secondary btn-sm bg-white" title="Reset"><i class="bi bi-arrow-counterclockwise"></i></a>
                </div>
            </form>

            <?php if (!empty($doctors)): ?>
                <div class="table-responsive">
                    <table class="table cc-table align-middle small mb-0">
                        <thead>
                            <tr>
                                <th>Doctor</th>
                                <th>Specialty &amp; Room</th>
                                <th>Status</th>
                                <th class="text-end">Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($doctors as $doc): ?>
                                <tr>
                                    <td>
                                        <div class="d-flex align-items-center gap-2">
                                            <span class="cc-avatar-sm"><?= e(strtoupper(substr($doc['full_name'], 0, 2))) ?></span>
                                            <div>
                                                <div class="fw-semibold text-dark"><?= e($doc['full_name']) ?></div>
                                                <div class="text-muted"><?= e($doc['email']) ?></div>
                                            </div>
                                        </div>
                                    </td>
                                    <td>
                                        <div class="fw-medium"><?= e($doc['specialty']) ?></div>
                                        <div class="text-muted"><?= e($doc['room_number']) ?> &bull; <?= e($doc['license_number']) ?></div>
                                    </td>
                                    <td>
                                        <span class="cc-badge <?= e($docBadges[$doc['status']] ?? 'cc-badge-secondary') ?> text-capitalize">
                                            <?= e($doc['status']) ?>
                                        </span>
                                    </td>
                                    <td class="text-end text-nowrap">
                                        <button type="button" class="btn btn-sm btn-outline-secondary me-1"
                                                data-bs-toggle="modal" data-bs-target="#adminDocModal<?= e((string) $doc['id']) ?>">
                                            Details
                                        </button>
                                        <form method="POST" action="<?= e(url('/admin/doctors/status')) ?>" class="d-inline-flex gap-1 align-items-center">
                                            <?= csrfField() ?>
                                            <input type="hidden" name="doctor_id" value="<?= e((string) $doc['id']) ?>">
                                            <select name="status" class="form-select form-select-sm" style="width: 118px;">
                                                <?php foreach (['active', 'on-leave', 'inactive'] as $opt): ?>
                                                    <option value="<?= e($opt) ?>" <?= $doc['status'] === $opt ? 'selected' : '' ?>><?= e(ucfirst($opt)) ?></option>
                                                <?php endforeach; ?>
                                            </select>
                                            <button type="submit" class="btn btn-sm btn-primary">Save</button>
                                        </form>
                                    </td>
                                </tr>

                                <!-- Doctor Details Modal -->
                                <div class="modal fade" id="adminDocModal<?= e((string) $doc['id']) ?>" tabindex="-1" aria-hidden="true">
                                    <div class="modal-dialog modal-dialog-centered">
                                        <div class="modal-content border-0 shadow">
                                            <div class="modal-header bg-light">
                                                <h5 class="modal-title h6 fw-bold cc-heading"><?= e($doc['full_name']) ?></h5>
                                                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                            </div>
                                            <div class="modal-body small">
                                                <dl class="row mb-0">
                                                    <dt class="col-sm-4 text-muted">Specialty</dt>
                                                    <dd class="col-sm-8"><?= e($doc['specialty']) ?></dd>
                                                    <dt class="col-sm-4 text-muted">License</dt>
                                                    <dd class="col-sm-8"><?= e($doc['license_number']) ?></dd>
                                                    <dt class="col-sm-4 text-muted">Room / Phone</dt>
                                                    <dd class="col-sm-8"><?= e($doc['room_number']) ?> &bull; <?= e($doc['phone'] ?: '—') ?></dd>
                                                    <dt class="col-sm-4 text-muted">Experience</dt>
                                                    <dd class="col-sm-8 cc-tabular"><?= e((string) $doc['experience_years']) ?> year(s)</dd>
                                                    <dt class="col-sm-4 text-muted">Status</dt>
                                                    <dd class="col-sm-8 text-capitalize"><?= e($doc['status']) ?></dd>
                                                    <dt class="col-sm-4 text-muted">Bio</dt>
                                                    <dd class="col-sm-8"><?= e($doc['bio'] ?: 'No bio provided') ?></dd>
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
                <div class="cc-empty-state">No doctors matched your filter criteria.</div>
            <?php endif; ?>
        </div>
    </div>
</div>
