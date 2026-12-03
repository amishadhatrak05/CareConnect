<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= e($pageTitle ?? 'Register – CareConnect') ?></title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Plus+Jakarta+Sans:wght@600;700;800&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <link href="<?= e(url('/assets/css/careconnect.css')) ?>" rel="stylesheet">
</head>
<body class="cc-auth-backdrop d-flex align-items-center py-4 px-3">
<div class="container">
    <div class="cc-auth-card mx-auto" style="max-width: 1040px;">
        <div class="row g-0">
            <!-- Left Brand Panel -->
            <div class="col-lg-5 cc-auth-brand-panel text-white p-4 p-md-5 d-flex flex-column justify-content-between">
                <div class="position-relative">
                    <div class="d-flex align-items-center gap-3 mb-4">
                        <img src="<?= e(url('/assets/images/logo.svg')) ?>" alt="CareConnect Logo" width="46" height="46">
                        <div>
                            <div class="fs-5 fw-bold lh-sm cc-heading">CareConnect</div>
                            <div class="small" style="color: #99F6E4;">Account Onboarding</div>
                        </div>
                    </div>

                    <h2 class="h3 fw-bold mb-3 cc-heading">Create your CareConnect account</h2>
                    <p class="small mb-4" style="color: #CBD5E1; line-height: 1.6;">
                        Patients can register immediately to book consultations and track vitals. Doctor and Admin accounts require clinic provisioning verification.
                    </p>

                    <div class="cc-feature-pill small">
                        <div class="fw-semibold mb-2" style="color: #5EEAD4;">
                            <i class="bi bi-shield-check me-1"></i>Built-In Security Controls
                        </div>
                        <ul class="mb-0 ps-3 d-flex flex-column gap-1" style="color: #E2E8F0;">
                            <li>Passwords hashed using PHP bcrypt</li>
                            <li>Server-side duplicate email protection</li>
                            <li>Provisioning code guard for privileged roles</li>
                        </ul>
                    </div>
                </div>

                <div class="position-relative pt-4 mt-4 border-top border-white border-opacity-10 small" style="color: #94A3B8;">
                    Already registered? Sign in anytime.
                </div>
            </div>

            <!-- Right Form Panel -->
            <div class="col-lg-7 bg-white p-4 p-md-5 d-flex align-items-center">
                <div class="w-100 mx-auto" style="max-width: 450px;">
                    <span class="cc-badge cc-badge-teal mb-2">
                        <i class="bi bi-person-plus"></i> New Member Registration
                    </span>
                    <h1 class="h3 fw-bold mb-1 cc-heading">Register Account</h1>
                    <p class="text-muted small mb-4">Fill in your details below to create your CareConnect profile.</p>

                    <?php require VIEW_PATH . DIRECTORY_SEPARATOR . 'layouts' . DIRECTORY_SEPARATOR . 'alerts.php'; ?>

                    <?php $selectedRole = old('role', 'patient'); ?>

                    <form method="POST" action="<?= e(url('/register')) ?>" class="needs-validation" novalidate>
                        <?= csrfField() ?>

                        <div class="mb-3">
                            <label for="regName" class="form-label small fw-semibold">Full Name</label>
                            <input type="text" class="form-control" id="regName" name="full_name"
                                   value="<?= e(old('full_name')) ?>" placeholder="e.g., Aarav Sharma" minlength="2" required>
                            <div class="invalid-feedback">Please enter your full name (at least 2 characters).</div>
                        </div>

                        <div class="mb-3">
                            <label for="regEmail" class="form-label small fw-semibold">Email Address</label>
                            <input type="email" class="form-control" id="regEmail" name="email"
                                   value="<?= e(old('email')) ?>" placeholder="aarav@example.com" required>
                            <div class="invalid-feedback">Please enter a valid email address.</div>
                        </div>

                        <div class="row g-3 mb-2">
                            <div class="col-sm-6">
                                <label for="regPassword" class="form-label small fw-semibold">Password (min 8)</label>
                                <div class="input-group">
                                    <input type="password" class="form-control" id="regPassword" name="password"
                                           minlength="8" placeholder="Min. 8 chars" required>
                                    <button class="btn btn-outline-secondary" type="button" data-toggle-password="regPassword" aria-label="Toggle password">
                                        <i class="bi bi-eye"></i>
                                    </button>
                                    <div class="invalid-feedback">At least 8 characters required.</div>
                                </div>
                            </div>
                            <div class="col-sm-6">
                                <label for="regConfirm" class="form-label small fw-semibold">Confirm Password</label>
                                <input type="password" class="form-control" id="regConfirm" name="confirm_password"
                                       minlength="8" placeholder="Repeat password" required>
                                <div class="invalid-feedback">Passwords must match.</div>
                            </div>
                        </div>

                        <!-- Password Strength Indicator -->
                        <div class="mb-3">
                            <div class="cc-strength-meter mb-1">
                                <div id="regStrengthFill" class="cc-strength-fill"></div>
                            </div>
                            <div id="regStrengthLabel" class="text-muted" style="font-size: 0.74rem;">Enter at least 8 characters</div>
                        </div>

                        <div class="mb-3">
                            <label for="regRole" class="form-label small fw-semibold">Account Role</label>
                            <select class="form-select" id="regRole" name="role" required>
                                <option value="patient" <?= $selectedRole === 'patient' ? 'selected' : '' ?>>Patient (Standard Self-Registration)</option>
                                <option value="doctor" <?= $selectedRole === 'doctor' ? 'selected' : '' ?>>Doctor (Requires Clinic Provisioning Code)</option>
                                <option value="admin" <?= $selectedRole === 'admin' ? 'selected' : '' ?>>Admin (Requires Admin Provisioning Code)</option>
                            </select>
                        </div>

                        <div id="provisioningSection" class="p-3 rounded-3 bg-warning bg-opacity-10 border border-warning-subtle mb-3 <?= $selectedRole === 'patient' ? 'd-none' : '' ?>">
                            <div class="small fw-semibold text-dark mb-1">
                                <i class="bi bi-key-fill text-warning me-1"></i>Clinic Provisioning Required
                            </div>
                            <p class="small text-muted mb-2">Doctor and Admin accounts require a clinic-issued provisioning code.</p>
                            <div class="mb-2">
                                <label for="provisioningCode" class="form-label small fw-semibold">Provisioning Code</label>
                                <input type="password" class="form-control form-control-sm" id="provisioningCode" name="provisioning_code"
                                       placeholder="Enter clinic provisioning code">
                            </div>
                            <div id="specialtyWrap" class="<?= $selectedRole === 'doctor' ? '' : 'd-none' ?>">
                                <label for="regSpecialty" class="form-label small fw-semibold">Medical Specialty</label>
                                <input type="text" class="form-control form-control-sm" id="regSpecialty" name="specialty"
                                       value="<?= e(old('specialty', 'General Medicine')) ?>" placeholder="e.g., Cardiology">
                            </div>
                        </div>

                        <button type="submit" class="btn btn-cc-primary w-100 py-2" data-loading-text="Creating account...">
                            Create CareConnect Account <i class="bi bi-check2-circle ms-1"></i>
                        </button>
                    </form>

                    <p class="text-center small text-muted mt-4 mb-0">
                        Already have an account?
                        <a href="<?= e(url('/login')) ?>" class="fw-semibold text-decoration-none">Back to Sign In</a>
                    </p>
                </div>
            </div>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script src="<?= e(url('/assets/js/app.js')) ?>"></script>
<script>
const roleSelect = document.getElementById('regRole');
const provSection = document.getElementById('provisioningSection');
const provCode = document.getElementById('provisioningCode');
const specWrap = document.getElementById('specialtyWrap');

function syncRoleFields() {
    const val = roleSelect.value;
    if (val === 'doctor' || val === 'admin') {
        provSection.classList.remove('d-none');
        provCode.required = true;
    } else {
        provSection.classList.add('d-none');
        provCode.required = false;
    }
    if (val === 'doctor') {
        specWrap.classList.remove('d-none');
    } else {
        specWrap.classList.add('d-none');
    }
}
roleSelect?.addEventListener('change', syncRoleFields);
syncRoleFields();
</script>
</body>
</html>
