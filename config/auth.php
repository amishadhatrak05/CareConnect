<?php
/**
 * CareConnect Authentication, Session Hardening, CSRF & Role Guard Middleware
 */

declare(strict_types=1);

require_once __DIR__ . DIRECTORY_SEPARATOR . 'app.php';
require_once BASE_PATH . DIRECTORY_SEPARATOR . 'models' . DIRECTORY_SEPARATOR . 'SystemLog.php';

/**
 * Start a hardened PHP session using HttpOnly, SameSite=Lax cookies and strict mode.
 */
function startSecureSession(): void
{
    if (session_status() === PHP_SESSION_ACTIVE) {
        return;
    }

    if (!headers_sent()) {
        ini_set('session.use_strict_mode', '1');
        ini_set('session.use_only_cookies', '1');

        $isHttps = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off')
            || (($_SERVER['SERVER_PORT'] ?? '') === '443');

        session_name('CARECONNECT_SESSID');
        session_set_cookie_params([
            'lifetime' => 0,
            'path'     => '/',
            'domain'   => '',
            'secure'   => $isHttps,
            'httponly' => true,
            'samesite' => 'Lax',
        ]);
    }

    session_start();
}

/**
 * Prevent browser caching of authenticated pages (protects back-button after logout).
 */
function sendNoCacheHeaders(): void
{
    if (!headers_sent()) {
        header('Cache-Control: no-store, no-cache, must-revalidate, max-age=0');
        header('Pragma: no-cache');
        header('Expires: Thu, 01 Jan 1970 00:00:00 GMT');
    }
}

/**
 * Return or generate the per-session CSRF token.
 */
function csrfToken(): string
{
    startSecureSession();
    if (empty($_SESSION['csrf_token'])) {
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['csrf_token'];
}

/**
 * Render a hidden CSRF input field for HTML forms.
 */
function csrfField(): string
{
    return '<input type="hidden" name="csrf_token" value="' . e(csrfToken()) . '">';
}

/**
 * Validate the submitted CSRF token on state-changing POST requests.
 */
function verifyCsrf(): void
{
    startSecureSession();
    $sessionToken = $_SESSION['csrf_token'] ?? '';
    $postedToken  = $_POST['csrf_token'] ?? '';

    if ($sessionToken === '' || !is_string($postedToken) || !hash_equals($sessionToken, $postedToken)) {
        $user = currentUser();
        SystemLog::record(
            $user['id'] ?? null,
            'warning',
            'CSRF_VALIDATION_FAILED',
            'Rejected form submission due to missing or invalid CSRF token on ' . ($_SERVER['REQUEST_URI'] ?? '/')
        );
        http_response_code(403);
        renderView('errors/403', [
            'pageTitle'    => '403 – Security Validation Failed',
            'user'         => $user,
            'errorMessage' => 'Security validation failed (invalid or expired CSRF token). Please go back, refresh the page, and try again.',
        ], null);
        exit;
    }
}

/**
 * Queue a one-time flash notification in the session.
 */
function setFlash(string $type, string $message): void
{
    startSecureSession();
    if (!isset($_SESSION['flashes']) || !is_array($_SESSION['flashes'])) {
        $_SESSION['flashes'] = [];
    }
    $_SESSION['flashes'][] = [
        'type'    => $type,
        'message' => $message,
    ];
}

/**
 * Pop and return all queued flash messages.
 */
function getFlashes(): array
{
    startSecureSession();
    $flashes = $_SESSION['flashes'] ?? [];
    unset($_SESSION['flashes']);
    return is_array($flashes) ? $flashes : [];
}

/**
 * Persist old form input across validation redirects (excluding passwords).
 */
function setOldInput(array $input): void
{
    startSecureSession();
    unset($input['password'], $input['confirm_password'], $input['csrf_token']);
    $_SESSION['old_input'] = $input;
}

/**
 * Retrieve and clear previously flashed form input.
 */
function old(string $key, string $default = ''): string
{
    startSecureSession();
    $val = $_SESSION['old_input'][$key] ?? $default;
    return (string) $val;
}

function clearOldInput(): void
{
    startSecureSession();
    unset($_SESSION['old_input']);
}

/**
 * Establish an authenticated session after credential verification.
 * Regenerates the session ID to block session fixation attacks.
 */
function loginUser(array $user): void
{
    startSecureSession();
    session_regenerate_id(true);

    // Rotate CSRF token on privilege/session change
    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    $_SESSION['user'] = [
        'id'         => (int) $user['id'],
        'full_name'  => (string) $user['full_name'],
        'email'      => (string) $user['email'],
        'role'       => (string) $user['role'],
        'patient_id' => isset($user['patient_id']) && $user['patient_id'] !== null ? (int) $user['patient_id'] : null,
        'doctor_id'  => isset($user['doctor_id']) && $user['doctor_id'] !== null ? (int) $user['doctor_id'] : null,
    ];
}

/**
 * Return the currently authenticated user payload, or null if guest.
 */
function currentUser(): ?array
{
    startSecureSession();
    if (empty($_SESSION['user']) || !is_array($_SESSION['user'])) {
        return null;
    }
    return $_SESSION['user'];
}

function isAuthenticated(): bool
{
    return currentUser() !== null;
}

/**
 * Server-side authentication guard for all protected routes and endpoints.
 */
function requireAuth(): array
{
    sendNoCacheHeaders();
    $user = currentUser();
    if ($user === null) {
        SystemLog::record(
            null,
            'warning',
            'UNAUTHENTICATED_ACCESS',
            'Redirected unauthenticated request to ' . ($_SERVER['REQUEST_URI'] ?? '/')
        );
        setFlash('warning', 'Please sign in to access your CareConnect portal.');
        redirect('/login');
    }

    return $user;
}

/**
 * Server-side role authorization guard.
 * Never relies on hidden UI links; enforces strict role checks per route.
 */
function requireRole(array $allowedRoles): array
{
    $user = requireAuth();

    if (!in_array($user['role'], $allowedRoles, true)) {
        SystemLog::record(
            $user['id'],
            'error',
            'ACCESS_DENIED',
            sprintf(
                'Blocked role "%s" from accessing %s (allowed: %s).',
                $user['role'],
                $_SERVER['REQUEST_URI'] ?? '/',
                implode(', ', $allowedRoles)
            )
        );
        http_response_code(403);
        renderView('errors/403', [
            'pageTitle' => '403 – Access Denied',
            'user'      => $user,
        ], null);
        exit;
    }

    return $user;
}

/**
 * Redirect an authenticated user to their authoritative role dashboard.
 */
function redirectToDashboard(string $role): void
{
    switch ($role) {
        case 'admin':
            redirect('/admin/dashboard');
            break;
        case 'doctor':
            redirect('/doctor/dashboard');
            break;
        case 'patient':
        default:
            redirect('/patient/dashboard');
            break;
    }
}

/**
 * Destroy session data and expire the session cookie securely.
 */
function logoutUser(): void
{
    startSecureSession();
    $_SESSION = [];

    if (ini_get('session.use_cookies') && !headers_sent()) {
        $params = session_get_cookie_params();
        setcookie(
            session_name(),
            '',
            time() - 42000,
            $params['path'] ?? '/',
            $params['domain'] ?? '',
            (bool) ($params['secure'] ?? false),
            (bool) ($params['httponly'] ?? true)
        );
    }

    session_destroy();
}

/**
 * Render a PHP view template, optionally wrapped in the shared dashboard shell.
 */
function renderView(string $viewName, array $data = [], ?string $layout = 'app'): void
{
    $viewFile = VIEW_PATH . DIRECTORY_SEPARATOR . str_replace('/', DIRECTORY_SEPARATOR, $viewName) . '.php';
    if (!is_file($viewFile)) {
        http_response_code(500);
        echo 'View not found.';
        exit;
    }

    extract($data, EXTR_SKIP);

    if ($layout === 'app') {
        $user = $user ?? currentUser();
        require VIEW_PATH . DIRECTORY_SEPARATOR . 'layouts' . DIRECTORY_SEPARATOR . 'header.php';
        require VIEW_PATH . DIRECTORY_SEPARATOR . 'layouts' . DIRECTORY_SEPARATOR . 'sidebar.php';
        echo '<div class="flex-grow-1 d-flex flex-column min-w-0">';
        require VIEW_PATH . DIRECTORY_SEPARATOR . 'layouts' . DIRECTORY_SEPARATOR . 'topbar.php';
        echo '<main class="p-3 p-md-4 flex-grow-1">';
        require VIEW_PATH . DIRECTORY_SEPARATOR . 'layouts' . DIRECTORY_SEPARATOR . 'alerts.php';
        require $viewFile;
        echo '</main></div>';
        require VIEW_PATH . DIRECTORY_SEPARATOR . 'layouts' . DIRECTORY_SEPARATOR . 'footer.php';
    } else {
        require $viewFile;
    }

    clearOldInput();
}
