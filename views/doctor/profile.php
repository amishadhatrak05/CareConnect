<?php
/**
 * Doctor Profile View
 */
?>
<div class="cc-card p-4 mx-auto" style="max-width: 820px;">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <div>
            <h2 class="h6 fw-bold mb-0">Doctor Profile &amp; Specialty</h2>
            <div class="small text-muted">License: <?= e($doctor['license_number'] ?? '') ?></div>
        </div>
        <span class="badge rounded-pill text-bg-info bg-opacity-10 text-info text-capitalize px-3 py-2">
            Status: <?= e($doctor['status'] ?? 'active') ?>
        </span>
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
            Save Doctor Profile
        </button>
    </form>
</div>
