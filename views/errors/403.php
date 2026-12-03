<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>403 – Access Denied | CareConnect</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Plus+Jakarta+Sans:wght@600;700;800&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <link href="<?= e(url('/assets/css/careconnect.css')) ?>" rel="stylesheet">
</head>
<body class="cc-auth-backdrop d-flex align-items-center justify-content-center p-3">
    <div class="cc-card p-4 p-md-5 text-center" style="max-width: 480px; width: 100%;">
        <div class="cc-stat-icon cc-icon-rose mx-auto mb-3" style="width: 58px; height: 58px; font-size: 1.6rem;">
            <i class="bi bi-shield-exclamation"></i>
        </div>
        <h1 class="h4 fw-bold cc-heading">403 – Access Denied</h1>
        <p class="text-muted small mb-4">
            <?= e($errorMessage ?? 'You do not have permission to access this resource. This attempt has been recorded in the clinic audit log.') ?>
        </p>
        <?php if (!empty($user['role'])): ?>
            <a href="<?= e(url('/' . $user['role'] . '/dashboard')) ?>" class="btn btn-cc-primary px-4 py-2">
                Return to My Dashboard
            </a>
        <?php else: ?>
            <a href="<?= e(url('/login')) ?>" class="btn btn-cc-primary px-4 py-2">Go to Sign In</a>
        <?php endif; ?>
    </div>
</body>
</html>
