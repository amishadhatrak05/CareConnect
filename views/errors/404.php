<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>404 – Page Not Found | CareConnect</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <link href="<?= e(url('/assets/css/careconnect.css')) ?>" rel="stylesheet">
</head>
<body class="d-flex align-items-center justify-content-center min-vh-100 p-3">
    <div class="cc-card p-4 p-md-5 text-center" style="max-width: 480px; width: 100%;">
        <div class="text-primary fs-1 mb-2"><i class="bi bi-compass"></i></div>
        <h1 class="h4 fw-bold">404 – Page Not Found</h1>
        <p class="text-muted small mb-4">The CareConnect page you requested could not be found.</p>
        <a href="<?= e(url('/')) ?>" class="btn btn-cc-primary px-4">Back to Home</a>
    </div>
</body>
</html>
