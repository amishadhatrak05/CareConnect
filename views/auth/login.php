<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= e($pageTitle ?? 'Sign In – CareConnect') ?></title>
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
            <!-- Left Healthcare Brand Panel -->
            <div class="col-lg-5 cc-auth-brand-panel text-white p-4 p-md-5 d-flex flex-column justify-content-between">
                <div class="position-relative">
                    <div class="d-flex align-items-center gap-3 mb-4">
                        <img src="<?= e(url('/assets/images/logo.svg')) ?>" alt="CareConnect Logo" width="46" height="46">
                        <div>
                            <div class="fs-5 fw-bold lh-sm cc-heading">CareConnect</div>
                            <div class="small" style="color: #99F6E4;">Clinic Management Portal</div>
                        </div>
                    </div>

                    <span class="badge rounded-pill mb-3 px-3 py-2" style="background: rgba(20, 184, 166, 0.2); color: #99F6E4; border: 1px solid rgba(94, 234, 212, 0.3);">
                        <i class="bi bi-hospital me-1"></i> Unified Clinical Workspace
                    </span>

                    <h2 class="h3 fw-bold mb-3 cc-heading">Connected care for patients, doctors &amp; clinics.</h2>
                    <p class="small mb-4" style="color: #CBD5E1; line-height: 1.6;">
                        Streamline appointment scheduling, vital signs tracking, clinical consultation notes, and clinic operations in one secure portal.
                    </p>

                    <div class="d-flex flex-column gap-2 small">
                        <div class="cc-feature-pill d-flex align-items-center gap-2">
                            <i class="bi bi-shield-check fs-5" style="color: #5EEAD4;"></i>
                            <span>Bcrypt credentials &amp; database-verified roles</span>
                        </div>
                        <div class="cc-feature-pill d-flex align-items-center gap-2">
                            <i class="bi bi-calendar2-check fs-5" style="color: #5EEAD4;"></i>
                            <span>Real-time appointment slot conflict protection</span>
                        </div>
                        <div class="cc-feature-pill d-flex align-items-center gap-2">
                            <i class="bi bi-heart-pulse fs-5" style="color: #5EEAD4;"></i>
                            <span>Patient-owned vitals, timeline &amp; prescriptions</span>
                        </div>
                    </div>
                </div>

                <div class="position-relative pt-4 mt-4 border-top border-white border-opacity-10 d-flex justify-content-between align-items-center small" style="color: #94A3B8;">
                    <span>CareConnect SaaS</span>
                    <span>PHP 8 &bull; MySQL PDO</span>
                </div>
            </div>

            <!-- Right Form Panel -->
            <div class="col-lg-7 bg-white p-4 p-md-5 d-flex align-items-center">
                <div class="w-100 mx-auto" style="max-width: 430px;">
                    <span class="cc-badge cc-badge-primary mb-2">
                        <i class="bi bi-lock-fill"></i> Secure Portal Sign In
                    </span>
                    <h1 class="h3 fw-bold mb-1 cc-heading">Welcome back</h1>
                    <p class="text-muted small mb-4">Enter your credentials below. Your workspace is matched automatically from your database role.</p>

                    <?php require VIEW_PATH . DIRECTORY_SEPARATOR . 'layouts' . DIRECTORY_SEPARATOR . 'alerts.php'; ?>

                    <form method="POST" action="<?= e(url('/login')) ?>" class="needs-validation" novalidate>
                        <?= csrfField() ?>

                        <div class="mb-3">
                            <label for="loginEmail" class="form-label small fw-semibold">Email Address</label>
                            <div class="input-group">
                                <span class="input-group-text bg-light border-end-0 text-muted"><i class="bi bi-envelope"></i></span>
                                <input type="email" class="form-control border-start-0" id="loginEmail" name="email"
                                       value="<?= e(old('email')) ?>" placeholder="you@careconnect.test" required>
                                <div class="invalid-feedback">Please enter a valid email address.</div>
                            </div>
                        </div>

                        <div class="mb-3">
                            <div class="d-flex justify-content-between align-items-center mb-1">
                                <label for="loginPassword" class="form-label small fw-semibold mb-0">Password</label>
                                <span class="text-muted" style="font-size: 0.75rem;">Min. 8 characters</span>
                            </div>
                            <div class="input-group">
                                <span class="input-group-text bg-light border-end-0 text-muted"><i class="bi bi-key"></i></span>
                                <input type="password" class="form-control border-start-0" id="loginPassword" name="password"
                                       placeholder="Enter your password" minlength="8" required>
                                <button class="btn btn-outline-secondary" type="button" id="toggleLoginPass" data-toggle-password="loginPassword" aria-label="Toggle password visibility">
                                    <i class="bi bi-eye"></i>
                                </button>
                                <div class="invalid-feedback">Password is required (min. 8 characters).</div>
                            </div>
                        </div>

                        <div class="d-flex justify-content-between align-items-center mb-4 small">
                            <span class="text-muted"><i class="bi bi-shield-lock-fill text-success me-1"></i>CSRF &amp; Session Hardened</span>
                        </div>

                        <button type="submit" class="btn btn-cc-primary w-100 py-2" data-loading-text="Signing in...">
                            Sign In to CareConnect <i class="bi bi-arrow-right ms-1"></i>
                        </button>
                    </form>

                    <!-- Fictional Demo Accounts Quick-Fill -->
                    <div class="mt-4 p-3 rounded-3 border bg-light small">
                        <div class="fw-semibold text-dark mb-2">
                            <i class="bi bi-person-badge text-primary me-1"></i>Fictional Demo Accounts <span class="text-muted fw-normal">(Click to fill)</span>
                        </div>
                        <div class="row g-2">
                            <div class="col-12 col-sm-4">
                                <button type="button" class="btn btn-sm btn-outline-primary w-100 demo-fill"
                                        data-email="patient@careconnect.test" data-pass="Patient@123">
                                    <i class="bi bi-person me-1"></i>Patient
                                </button>
                            </div>
                            <div class="col-6 col-sm-4">
                                <button type="button" class="btn btn-sm btn-outline-success w-100 demo-fill"
                                        data-email="doctor@careconnect.test" data-pass="Doctor@123">
                                    <i class="bi bi-heart-pulse me-1"></i>Doctor
                                </button>
                            </div>
                            <div class="col-6 col-sm-4">
                                <button type="button" class="btn btn-sm btn-outline-dark w-100 demo-fill"
                                        data-email="admin@careconnect.test" data-pass="Admin@123">
                                    <i class="bi bi-shield-check me-1"></i>Admin
                                </button>
                            </div>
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
document.querySelectorAll('.demo-fill').forEach((btn) => {
    btn.addEventListener('click', () => {
        document.getElementById('loginEmail').value = btn.dataset.email;
        document.getElementById('loginPassword').value = btn.dataset.pass;
    });
});
</script>
</body>
</html>
