<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= e($pageTitle ?? 'Sign In – CareConnect') ?></title>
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
                            <div class="small text-white-50">Clinic Management Portal</div>
                        </div>
                    </div>

                    <h2 class="h3 fw-bold mb-3">Connected care for patients, doctors &amp; clinics.</h2>
                    <p class="small text-white-50 mb-4">
                        Manage appointments, health vitals, clinical consultation notes, and prescriptions securely from one unified healthcare platform.
                    </p>

                    <div class="d-flex flex-column gap-2 small">
                        <div class="bg-white bg-opacity-10 rounded-3 px-3 py-2 d-flex align-items-center gap-2">
                            <i class="bi bi-shield-check text-info"></i>
                            <span>Bcrypt passwords &amp; database-verified roles</span>
                        </div>
                        <div class="bg-white bg-opacity-10 rounded-3 px-3 py-2 d-flex align-items-center gap-2">
                            <i class="bi bi-calendar2-check text-info"></i>
                            <span>Server-validated appointment conflict checks</span>
                        </div>
                        <div class="bg-white bg-opacity-10 rounded-3 px-3 py-2 d-flex align-items-center gap-2">
                            <i class="bi bi-heart-pulse text-info"></i>
                            <span>Patient-owned vitals, history &amp; prescriptions</span>
                        </div>
                    </div>
                </div>

                <div class="pt-4 mt-4 border-top border-white border-opacity-25 small text-white-50">
                    CareConnect Healthcare SaaS &bull; Core PHP 8 &amp; MySQL
                </div>
            </div>

            <!-- Right Form Panel -->
            <div class="col-lg-7 bg-white p-4 p-md-5 d-flex align-items-center">
                <div class="w-100 mx-auto" style="max-width: 420px;">
                    <span class="badge rounded-pill text-bg-primary bg-opacity-10 text-primary fw-semibold px-3 py-2 mb-2">
                        Secure Portal Sign In
                    </span>
                    <h1 class="h3 fw-bold mb-1">Welcome back</h1>
                    <p class="text-muted small mb-4">Sign in with your email and password. Your dashboard is selected from your database role.</p>

                    <?php require VIEW_PATH . DIRECTORY_SEPARATOR . 'layouts' . DIRECTORY_SEPARATOR . 'alerts.php'; ?>

                    <form method="POST" action="<?= e(url('/login')) ?>" class="needs-validation" novalidate>
                        <?= csrfField() ?>

                        <div class="mb-3">
                            <label for="loginEmail" class="form-label small fw-semibold">Email Address</label>
                            <input type="email" class="form-control" id="loginEmail" name="email"
                                   value="<?= e(old('email')) ?>" placeholder="you@careconnect.test" required>
                            <div class="invalid-feedback">Please enter a valid email address.</div>
                        </div>

                        <div class="mb-3">
                            <label for="loginPassword" class="form-label small fw-semibold">Password</label>
                            <div class="input-group">
                                <input type="password" class="form-control" id="loginPassword" name="password"
                                       placeholder="Enter your password" minlength="8" required>
                                <button class="btn btn-outline-secondary" type="button" id="toggleLoginPass" aria-label="Toggle password visibility">
                                    <i class="bi bi-eye"></i>
                                </button>
                                <div class="invalid-feedback">Password is required (min. 8 characters).</div>
                            </div>
                        </div>

                        <div class="d-flex justify-content-between align-items-center mb-4 small">
                            <span class="text-muted"><i class="bi bi-lock-fill text-success me-1"></i>CSRF &amp; Session Protected</span>
                        </div>

                        <button type="submit" class="btn btn-cc-primary w-100 py-2" data-loading-text="Signing in...">
                            Sign In to CareConnect
                        </button>
                    </form>

                    <!-- Demo Account Helper Box (Fictional Credentials) -->
                    <div class="mt-4 p-3 rounded-3 bg-light border small">
                        <div class="fw-semibold text-dark mb-2"><i class="bi bi-person-badge me-1 text-primary"></i>Fictional Demo Accounts (Click to Fill)</div>
                        <div class="d-flex flex-wrap gap-2">
                            <button type="button" class="btn btn-sm btn-outline-primary demo-fill"
                                    data-email="patient@careconnect.test" data-pass="Patient@123">Patient</button>
                            <button type="button" class="btn btn-sm btn-outline-success demo-fill"
                                    data-email="doctor@careconnect.test" data-pass="Doctor@123">Doctor</button>
                            <button type="button" class="btn btn-sm btn-outline-dark demo-fill"
                                    data-email="admin@careconnect.test" data-pass="Admin@123">Admin</button>
                        </div>
                    </div>

                    <p class="text-center small text-muted mt-4 mb-0">
                        New to CareConnect?
                        <a href="<?= e(url('/register')) ?>" class="fw-semibold text-decoration-none">Create an account</a>
                    </p>
                </div>
            </div>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script src="<?= e(url('/assets/js/app.js')) ?>"></script>
<script>
document.getElementById('toggleLoginPass')?.addEventListener('click', function () {
    const input = document.getElementById('loginPassword');
    const icon = this.querySelector('i');
    if (input.type === 'password') {
        input.type = 'text';
        icon.className = 'bi bi-eye-slash';
    } else {
        input.type = 'password';
        icon.className = 'bi bi-eye';
    }
});

document.querySelectorAll('.demo-fill').forEach((btn) => {
    btn.addEventListener('click', () => {
        document.getElementById('loginEmail').value = btn.dataset.email;
        document.getElementById('loginPassword').value = btn.dataset.pass;
    });
});
</script>
</body>
</html>
