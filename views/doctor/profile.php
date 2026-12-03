<?php
/**
 * Doctor Profile View
 */
?>
<div class="mx-auto" style="max-width: 860px;">
    <div class="cc-card p-4 mb-4">
        <div class="d-flex flex-wrap justify-content-between align-items-center gap-3">
            <div class="d-flex align-items-center gap-3">
                <div class="cc-avatar cc-gradient text-white" style="width: 52px; height: 52px; font-size: 1.1rem;">
                    <?= e(strtoupper(substr($doctor['full_name'] ?? 'DR', 0, 2))) ?>
                </div>
                <div>
                    <h2 class="h5 fw-bold mb-0 cc-heading"><?= e($doctor['full_name'] ?? '') ?></h2>
                    <div class="small text-muted"><?= e($doctor['specialty'] ?? '') ?> &bull; License: <?= e($doctor['license_number'] ?? '') ?></div>
                </div>
            </div>
            <div class="d-flex flex-wrap gap-2">
                <span class="cc-badge cc-badge-teal text-capitalize">Status: <?= e($doctor['status'] ?? 'active') ?></span>
                <span class="cc-badge cc-badge-primary"><?= e($doctor['room_number'] ?? '') ?></span>
            </div>
        </div>
    </div>

    <div class="cc-card p-4">
        <div class="cc-card-header">
            <div>
                <h3 class="h6 fw-bold mb-0 cc-heading">Doctor Profile &amp; Specialty</h3>
                <div class="small text-muted">Keep your specialty, room, and bio updated for patient appointment search</div>
            </div>
        </div>

        <form method="POST" action="<?= e(url('/doctor/profile')) ?>" class="needs-validation" novalidate>
            <?= csrfField() ?>

            <div class="row g-3 mb-3">
                <div class="col-md-6">
                    <label class="form-label small fw-semibold">Full Name</label>
                    <input type="text" name="full_name" class="form-control" value="<?= e($doctor['full_name'] ?? '') ?>" minlength="2" required>
                </div>
                <div class="col-md-6">
                    <label class="form-label small fw-semibold">Email (Read-only)</label>
                    <input type="email" class="form-control bg-light" value="<?= e($doctor['email'] ?? '') ?>" readonly>
                </div>
            </div>

            <div class="row g-3 mb-3">
                <div class="col-md-4">
                    <label class="form-label small fw-semibold">Medical Specialty</label>
                    <input type="text" name="specialty" class="form-control" value="<?= e($doctor['specialty'] ?? '') ?>" required>
                </div>
                <div class="col-md-4">
                    <label class="form-label small fw-semibold">Room Number</label>
                    <input type="text" name="room_number" class="form-control" value="<?= e($doctor['room_number'] ?? '') ?>" required>
                </div>
                <div class="col-md-4">
                    <label class="form-label small fw-semibold">Experience (Years)</label>
                    <input type="number" name="experience_years" class="form-control" min="0" max="70" value="<?= e((string) ($doctor['experience_years'] ?? 1)) ?>" required>
                </div>
            </div>

            <div class="mb-3">
                <label class="form-label small fw-semibold">Phone Number</label>
                <input type="text" name="phone" class="form-control" value="<?= e($doctor['phone'] ?? '') ?>">
            </div>

            <div class="mb-4">
                <label class="form-label small fw-semibold">Professional Bio</label>
                <textarea name="bio" class="form-control" rows="3"><?= e($doctor['bio'] ?? '') ?></textarea>
            </div>

            <button type="submit" class="btn btn-cc-primary px-4 py-2" data-loading-text="Saving profile...">
                <i class="bi bi-check2-circle me-1"></i> Save Doctor Profile
            </button>
        </form>
    </div>
</div>
