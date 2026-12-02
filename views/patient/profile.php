<?php
/**
 * Patient Profile View
 */
$bloodGroups = ['A+', 'A-', 'B+', 'B-', 'AB+', 'AB-', 'O+', 'O-'];
?>
<div class="cc-card p-4 mx-auto" style="max-width: 820px;">
    <h2 class="h6 fw-bold mb-1">Personal &amp; Medical Profile</h2>
    <p class="small text-muted mb-4">Only you and authorized clinicians treating you can view your emergency details.</p>

    <form method="POST" action="<?= e(url('/patient/profile')) ?>" class="needs-validation" novalidate>
        <?= csrfField() ?>

        <div class="row g-3 mb-3">
            <div class="col-md-6">
                <label class="form-label small fw-semibold">Full Name</label>
                <input type="text" name="full_name" class="form-control" value="<?= e($patient['full_name'] ?? '') ?>" minlength="2" required>
            </div>
            <div class="col-md-6">
                <label class="form-label small fw-semibold">Email Address (Read-only)</label>
                <input type="email" class="form-control bg-light" value="<?= e($patient['email'] ?? '') ?>" readonly>
            </div>
        </div>

        <div class="row g-3 mb-3">
            <div class="col-md-4">
                <label class="form-label small fw-semibold">Date of Birth</label>
                <input type="date" name="date_of_birth" class="form-control" value="<?= e($patient['date_of_birth'] ?? '') ?>">
            </div>
            <div class="col-md-4">
                <label class="form-label small fw-semibold">Gender</label>
                <select name="gender" class="form-select">
                    <option value="">Prefer not to say</option>
                    <?php foreach (['female' => 'Female', 'male' => 'Male', 'other' => 'Other'] as $val => $lbl): ?>
                        <option value="<?= e($val) ?>" <?= ($patient['gender'] ?? '') === $val ? 'selected' : '' ?>><?= e($lbl) ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="col-md-4">
                <label class="form-label small fw-semibold">Blood Group</label>
                <select name="blood_group" class="form-select">
                    <option value="">Select blood group</option>
                    <?php foreach ($bloodGroups as $bg): ?>
                        <option value="<?= e($bg) ?>" <?= ($patient['blood_group'] ?? '') === $bg ? 'selected' : '' ?>><?= e($bg) ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
        </div>

        <div class="row g-3 mb-3">
            <div class="col-md-4">
                <label class="form-label small fw-semibold">Phone Number</label>
                <input type="text" name="phone" class="form-control" value="<?= e($patient['phone'] ?? '') ?>" placeholder="+91-98000-00000">
            </div>
            <div class="col-md-4">
                <label class="form-label small fw-semibold">Emergency Contact Name</label>
                <input type="text" name="emergency_contact_name" class="form-control" value="<?= e($patient['emergency_contact_name'] ?? '') ?>">
            </div>
            <div class="col-md-4">
                <label class="form-label small fw-semibold">Emergency Contact Phone</label>
                <input type="text" name="emergency_contact_phone" class="form-control" value="<?= e($patient['emergency_contact_phone'] ?? '') ?>">
            </div>
        </div>

        <div class="mb-4">
            <label class="form-label small fw-semibold">Known Allergies</label>
            <textarea name="allergies" class="form-control" rows="3" placeholder="e.g., Penicillin, Peanuts, Pollen (or None reported)"><?= e($patient['allergies'] ?? '') ?></textarea>
        </div>

        <button type="submit" class="btn btn-cc-primary px-4 py-2" data-loading-text="Saving profile...">
            Save Profile Changes
        </button>
    </form>
</div>
