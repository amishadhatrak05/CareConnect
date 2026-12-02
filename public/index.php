<?php
/**
 * CareConnect Front Controller & Router (public/index.php)
 */

declare(strict_types=1);

// Allow PHP built-in dev server (php -S) to serve static assets directly
if (PHP_SAPI === 'cli-server') {
    $requestedFile = __DIR__ . parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH);
    if (is_file($requestedFile)) {
        return false;
    }
}

require_once dirname(__DIR__) . DIRECTORY_SEPARATOR . 'config' . DIRECTORY_SEPARATOR . 'app.php';
require_once BASE_PATH . DIRECTORY_SEPARATOR . 'config' . DIRECTORY_SEPARATOR . 'database.php';
require_once BASE_PATH . DIRECTORY_SEPARATOR . 'config' . DIRECTORY_SEPARATOR . 'auth.php';
require_once BASE_PATH . DIRECTORY_SEPARATOR . 'controllers' . DIRECTORY_SEPARATOR . 'AuthController.php';
require_once BASE_PATH . DIRECTORY_SEPARATOR . 'controllers' . DIRECTORY_SEPARATOR . 'PatientController.php';
require_once BASE_PATH . DIRECTORY_SEPARATOR . 'controllers' . DIRECTORY_SEPARATOR . 'AppointmentController.php';
require_once BASE_PATH . DIRECTORY_SEPARATOR . 'controllers' . DIRECTORY_SEPARATOR . 'DoctorController.php';
require_once BASE_PATH . DIRECTORY_SEPARATOR . 'controllers' . DIRECTORY_SEPARATOR . 'AdminController.php';

startSecureSession();

// Normalize request route relative to dynamic basePath()
$rawUri = parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH) ?: '/';
$prefix = basePath();
if ($prefix !== '' && strpos($rawUri, $prefix) === 0) {
    $rawUri = substr($rawUri, strlen($prefix));
}
$route = '/' . trim($rawUri, '/');
if ($route === '') {
    $route = '/';
}

$method = strtoupper($_SERVER['REQUEST_METHOD'] ?? 'GET');
$authController = new AuthController();
$patientController = new PatientController();
$appointmentController = new AppointmentController();
$doctorController = new DoctorController();
$adminController = new AdminController();

switch ($route) {
    case '/':
        $user = currentUser();
        if ($user !== null) {
            redirectToDashboard($user['role']);
        }
        redirect('/login');
        break;

    case '/login':
        if ($method === 'POST') {
            $authController->login();
        } else {
            $authController->showLogin();
        }
        break;

    case '/register':
        if ($method === 'POST') {
            $authController->register();
        } else {
            $authController->showRegister();
        }
        break;

    case '/logout':
        if ($method === 'POST') {
            $authController->logout();
        } else {
            redirect('/login');
        }
        break;

    // Patient Module Routes
    case '/patient/dashboard':
        $patientController->dashboard();
        break;

    case '/patient/appointments':
        $appointmentController->patientIndex();
        break;

    case '/patient/appointments/book':
        if ($method === 'POST') {
            $appointmentController->book();
        } else {
            redirect('/patient/appointments');
        }
        break;

    case '/patient/appointments/cancel':
        if ($method === 'POST') {
            $appointmentController->cancel();
        } else {
            redirect('/patient/appointments');
        }
        break;

    case '/patient/vitals':
        if ($method === 'POST') {
            $patientController->storeVital();
        } else {
            $patientController->vitals();
        }
        break;

    case '/patient/history':
        $patientController->history();
        break;

    case '/patient/prescriptions':
        $patientController->prescriptions();
        break;

    case '/patient/profile':
        if ($method === 'POST') {
            $patientController->updateProfile();
        } else {
            $patientController->profile();
        }
        break;

    // Doctor Module Routes
    case '/doctor/dashboard':
        $doctorController->dashboard();
        break;

    case '/doctor/appointments':
        $doctorController->appointments();
        break;

    case '/doctor/appointments/status':
        if ($method === 'POST') {
            $doctorController->updateAppointmentStatus();
        } else {
            redirect('/doctor/appointments');
        }
        break;

    case '/doctor/patients':
        $doctorController->patients();
        break;

    case '/doctor/notes':
        if ($method === 'POST') {
            $doctorController->storeNote();
        } else {
            $doctorController->notes();
        }
        break;

    case '/doctor/profile':
        if ($method === 'POST') {
            $doctorController->updateProfile();
        } else {
            $doctorController->profile();
        }
        break;

    // Admin Module Routes
    case '/admin/dashboard':
        $adminController->dashboard();
        break;

    case '/admin/doctors':
        if ($method === 'POST') {
            $adminController->storeDoctor();
        } else {
            $adminController->doctors();
        }
        break;

    case '/admin/doctors/status':
        if ($method === 'POST') {
            $adminController->updateDoctorStatus();
        } else {
            redirect('/admin/doctors');
        }
        break;

    case '/admin/patients':
        if ($method === 'POST') {
            $adminController->storePatient();
        } else {
            $adminController->patients();
        }
        break;

    case '/admin/appointments':
        $adminController->appointments();
        break;

    case '/admin/logs':
        $adminController->logs();
        break;

    default:
        http_response_code(404);
        renderView('errors/404', ['pageTitle' => '404 – Not Found'], null);
        break;
}
