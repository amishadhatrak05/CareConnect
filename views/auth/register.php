<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= e($pageTitle ?? 'Register – CareConnect') ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <link href="<?= e(url('/assets/css/careconnect.css')) ?>" rel="stylesheet">
</head>
<body class="min-vh-100 d-flex align-items-center py-4 px-3">
<div class="container">
    <div class="cc-card overflow-hidden mx-auto" style="max-width: 1000px;">
        <div class="row g-0">
            <!-- Left Brand Panel -->
            <div class="col-lg-5 cc-gradient text-white p-4 p-md-5 d-flex flex-column justify-content-between">
                <div>
                    <div class="d-flex align-items-center gap-3 mb-4">
                        <img src="<?= e(url('/assets/images/logo.svg')) ?>" alt="CareConnect Logo" width="44" height="44">
                        <div>
                            <div class="fs-5 fw-bold lh-sm">CareConnect</div>
                            <div class="small text-white-50">Account Onboarding</div>
                        </div>
                    </div>

                    <h2 class="h3 fw-bold mb-3">Create your CareConnect account</h2>
                    <p class="small text-white-50 mb-4">
                        Patients can register immediately to book appointments and track vitals. Doctor and Admin registration requires a verified clinic provisioning code.
                    </p>

                    <div class="bg-white bg-opacity-10 rounded-3 p-3 small">
                        <div class="fw-semibold mb-2">Security Safeguards</div>
                        <ul class="mb-0 ps-3 text-white-50">
                            <li>Minimum 8-character password hashed with bcrypt</li>
                            <li>Duplicate email verification on server</li>
                            <li>Protected Doctor/Admin role provisioning</li>
                        </ul>
                    </div>
                </div>

                <div class="pt-4 mt-4 border-top border-white border-opacity-25 small text-white-50">
                    Already registered? Sign in anytime.
                </div>
            </div>

            <!-- Right Form Panel -->
            <div class="col-lg-7 bg-white p-4 p-md-5 d-flex align-items-center">
                <div class="w-100 mx-auto" style="max-width: 440px;">
                    <h1 class="h3 fw-bold mb-1">Register Account</h1>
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

                        <div class="row g-3 mb-3">
                            <div class="col-sm-6">
                                <label for="regPassword" class="form-label small fw-semibold">Password (min 8)</label>
                                <input type="password" class="form-control" id="regPassword" name="password"
                                       minlength="8" placeholder="Min. 8 characters" required>
                                <div class="invalid-feedback">At least 8 characters required.</div>
                            </div>
                            <div class="col-sm-6">
                                <label for="regConfirm" class="form-label small fw-semibold">Confirm Password</label>
                                <input type="password" class="form-control" id="regConfirm" name="confirm_password"
                                       minlength="8" placeholder="Repeat password" required>
                                <div class="invalid-feedback">Please confirm your password.</div>
                            </div>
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
                            Create CareConnect Account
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
