<?php
/**
 * AdminController
 *
 * Handles Clinic Administration Overview, Doctors Management, Patients
 * Management, All Appointments, and System Audit Logs.
 */

declare(strict_types=1);

require_once BASE_PATH . DIRECTORY_SEPARATOR . 'config' . DIRECTORY_SEPARATOR . 'auth.php';
require_once BASE_PATH . DIRECTORY_SEPARATOR . 'models' . DIRECTORY_SEPARATOR . 'User.php';
require_once BASE_PATH . DIRECTORY_SEPARATOR . 'models' . DIRECTORY_SEPARATOR . 'Doctor.php';
require_once BASE_PATH . DIRECTORY_SEPARATOR . 'models' . DIRECTORY_SEPARATOR . 'Patient.php';
require_once BASE_PATH . DIRECTORY_SEPARATOR . 'models' . DIRECTORY_SEPARATOR . 'Appointment.php';
require_once BASE_PATH . DIRECTORY_SEPARATOR . 'models' . DIRECTORY_SEPARATOR . 'SystemLog.php';

class AdminController
{
    public function dashboard(): void
    {
        $user = requireRole(['admin']);

        $totalDoctors      = Doctor::countAll();
        $totalPatients     = Patient::countAll();
        $totalAppointments = Appointment::countAll();
        $doctorStatus      = Doctor::countByStatus();
        $appointmentStatus = Appointment::countByStatus();
        $logCounts         = SystemLog::countByLevel();
        $recentLogs        = SystemLog::all(null, '', 6);
        $recentDoctors     = array_slice(Doctor::all(), 0, 5);

        renderView('admin/dashboard', [
            'pageTitle'         => 'Admin Overview – CareConnect',
            'heading'           => 'Clinic Administration Overview',
            'subheading'        => 'Live clinic metrics, doctor availability, and security audit trail',
            'activeRoute'       => '/admin/dashboard',
            'user'              => $user,
            'totalDoctors'      => $totalDoctors,
            'totalPatients'     => $totalPatients,
            'totalAppointments' => $totalAppointments,
            'doctorStatus'      => $doctorStatus,
            'appointmentStatus' => $appointmentStatus,
            'logCounts'         => $logCounts,
            'recentLogs'        => $recentLogs,
            'recentDoctors'     => $recentDoctors,
        ]);
    }

    public function doctors(): void
    {
        $user = requireRole(['admin']);

        $status    = trim((string) ($_GET['status'] ?? ''));
        $specialty = trim((string) ($_GET['specialty'] ?? ''));
        $search    = trim((string) ($_GET['q'] ?? ''));

        $validStatus = in_array($status, ['active', 'on-leave', 'inactive'], true) ? $status : null;
        $doctors     = Doctor::all($validStatus, $search, $specialty);
        $specialties = Doctor::specialties();

        renderView('admin/doctors', [
            'pageTitle'       => 'Doctors Management – CareConnect',
            'heading'         => 'Doctors Management',
            'subheading'      => 'Add doctors, filter by specialty/status, and manage availability',
            'activeRoute'     => '/admin/doctors',
            'user'            => $user,
            'doctors'         => $doctors,
            'specialties'     => $specialties,
            'statusFilter'    => $validStatus ?? '',
            'specialtyFilter' => $specialty,
            'search'          => $search,
        ]);
    }

    public function storeDoctor(): void
    {
        $user = requireRole(['admin']);
        verifyCsrf();

        $fullName   = trim((string) ($_POST['full_name'] ?? ''));
        $email      = strtolower(trim((string) ($_POST['email'] ?? '')));
        $password   = (string) ($_POST['password'] ?? '');
        $specialty  = trim((string) ($_POST['specialty'] ?? ''));
        $license    = trim((string) ($_POST['license_number'] ?? ''));
        $phone      = trim((string) ($_POST['phone'] ?? ''));
        $roomNumber = trim((string) ($_POST['room_number'] ?? 'Room 101'));
        $expYears   = filter_var($_POST['experience_years'] ?? 1, FILTER_VALIDATE_INT);
        $status     = trim((string) ($_POST['status'] ?? 'active'));

        setOldInput($_POST);

        $errors = [];
        if (mb_strlen($fullName) < 2 || mb_strlen($fullName) > 120) {
            $errors[] = 'Doctor name must be between 2 and 120 characters.';
        }
        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $errors[] = 'Valid email address is required.';
        }
        if (strlen($password) < 8) {
            $errors[] = 'Temporary password must be at least 8 characters.';
        }
        if ($specialty === '') {
            $errors[] = 'Medical specialty is required.';
        }
        if ($license === '') {
            $errors[] = 'License number is required.';
        }
        if (!in_array($status, ['active', 'on-leave', 'inactive'], true)) {
            $errors[] = 'Invalid doctor status.';
        }
        if ($expYears === false || $expYears < 0 || $expYears > 70) {
            $errors[] = 'Experience years must be between 0 and 70.';
        }
        if (empty($errors) && User::emailExists($email)) {
            $errors[] = 'A user with this email already exists.';
        }

        if (!empty($errors)) {
            setFlash('danger', implode(' ', $errors));
            redirect('/admin/doctors');
        }

        try {
            User::register($fullName, $email, $password, 'doctor', [
                'specialty'        => $specialty,
                'license_number'   => $license,
                'phone'            => $phone !== '' ? $phone : null,
                'room_number'      => $roomNumber !== '' ? $roomNumber : 'Room 101',
                'experience_years' => $expYears,
                'status'           => $status,
            ]);
            SystemLog::record(
                (int) $user['id'],
                'info',
                'ADMIN_DOCTOR_ADDED',
                sprintf('Admin added doctor %s (%s).', $fullName, $specialty)
            );
            clearOldInput();
            setFlash('success', 'Doctor account created successfully.');
        } catch (Throwable $ex) {
            appLog('error', 'Admin add doctor failed: ' . $ex->getMessage());
            setFlash('danger', 'Unable to add doctor (ensure license number and email are unique).');
        }

        redirect('/admin/doctors');
    }

    public function updateDoctorStatus(): void
    {
        $user = requireRole(['admin']);
        verifyCsrf();

        $doctorId = (int) ($_POST['doctor_id'] ?? 0);
        $status   = trim((string) ($_POST['status'] ?? ''));

        if ($doctorId <= 0 || !in_array($status, ['active', 'on-leave', 'inactive'], true)) {
            setFlash('danger', 'Invalid doctor status request.');
            redirect('/admin/doctors');
        }

        $doctor = Doctor::findById($doctorId);
        if (!$doctor) {
            setFlash('danger', 'Doctor record not found.');
            redirect('/admin/doctors');
        }

        if (Doctor::updateStatus($doctorId, $status)) {
            SystemLog::record(
                (int) $user['id'],
                'info',
                'DOCTOR_STATUS_UPDATE',
                sprintf('Updated %s (Doctor #%d) status to %s.', $doctor['full_name'], $doctorId, $status)
            );
            setFlash('success', $doctor['full_name'] . ' status updated to "' . $status . '".');
        } else {
            setFlash('danger', 'Failed to update doctor status.');
        }

        redirect('/admin/doctors');
    }

    public function patients(): void
    {
        $user = requireRole(['admin']);

        $search   = trim((string) ($_GET['q'] ?? ''));
        $patients = Patient::all($search);

        renderView('admin/patients', [
            'pageTitle'   => 'Patients Management – CareConnect',
            'heading'     => 'Patients Management',
            'subheading'  => 'Add patients and inspect registered patient profiles',
            'activeRoute' => '/admin/patients',
            'user'        => $user,
            'patients'    => $patients,
            'search'      => $search,
        ]);
    }

    public function storePatient(): void
    {
        $user = requireRole(['admin']);
        verifyCsrf();

        $fullName   = trim((string) ($_POST['full_name'] ?? ''));
        $email      = strtolower(trim((string) ($_POST['email'] ?? '')));
        $password   = (string) ($_POST['password'] ?? '');
        $phone      = trim((string) ($_POST['phone'] ?? ''));
        $bloodGroup = trim((string) ($_POST['blood_group'] ?? ''));
        $gender     = trim((string) ($_POST['gender'] ?? ''));
        $dob        = trim((string) ($_POST['date_of_birth'] ?? ''));

        setOldInput($_POST);

        $errors = [];
        if (mb_strlen($fullName) < 2 || mb_strlen($fullName) > 120) {
            $errors[] = 'Patient name must be between 2 and 120 characters.';
        }
        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $errors[] = 'Valid email address is required.';
        }
        if (strlen($password) < 8) {
            $errors[] = 'Temporary password must be at least 8 characters.';
        }
        if (empty($errors) && User::emailExists($email)) {
            $errors[] = 'A user with this email already exists.';
        }

        if (!empty($errors)) {
            setFlash('danger', implode(' ', $errors));
            redirect('/admin/patients');
        }

        try {
            User::register($fullName, $email, $password, 'patient', [
                'phone'         => $phone !== '' ? $phone : null,
                'blood_group'   => $bloodGroup !== '' ? $bloodGroup : null,
                'gender'        => in_array($gender, ['male', 'female', 'other'], true) ? $gender : null,
                'date_of_birth' => preg_match('/^\d{4}-\d{2}-\d{2}$/', $dob) ? $dob : null,
            ]);
            SystemLog::record(
                (int) $user['id'],
                'info',
                'ADMIN_PATIENT_ADDED',
                sprintf('Admin registered patient %s (%s).', $fullName, $email)
            );
            clearOldInput();
            setFlash('success', 'Patient account created successfully.');
        } catch (Throwable $ex) {
            appLog('error', 'Admin add patient failed: ' . $ex->getMessage());
            setFlash('danger', 'Unable to create patient account right now.');
        }

        redirect('/admin/patients');
    }

    public function appointments(): void
    {
        $user = requireRole(['admin']);

        $status = trim((string) ($_GET['status'] ?? ''));
        $search = trim((string) ($_GET['q'] ?? ''));
        $validStatus = in_array($status, ['upcoming', 'in-progress', 'completed', 'cancelled'], true) ? $status : null;

        $appointments = Appointment::allForAdmin($validStatus, $search);

        renderView('admin/appointments', [
            'pageTitle'    => 'All Appointments – CareConnect',
            'heading'      => 'Clinic Appointments',
            'subheading'   => 'Monitor all appointments across doctors and patients',
            'activeRoute'  => '/admin/appointments',
            'user'         => $user,
            'appointments' => $appointments,
            'statusFilter' => $validStatus ?? '',
            'search'       => $search,
        ]);
    }

    public function logs(): void
    {
        $user = requireRole(['admin']);

        $level  = trim((string) ($_GET['level'] ?? ''));
        $search = trim((string) ($_GET['q'] ?? ''));
        $validLevel = in_array($level, ['info', 'warning', 'error'], true) ? $level : null;

        $logs      = SystemLog::all($validLevel, $search, 200);
        $logCounts = SystemLog::countByLevel();

        renderView('admin/audit_logs', [
            'pageTitle'   => 'Audit Logs – CareConnect',
            'heading'     => 'System Audit Logs',
            'subheading'  => 'Security events, authentication activity, and administrative actions',
            'activeRoute' => '/admin/logs',
            'user'        => $user,
            'logs'        => $logs,
            'logCounts'   => $logCounts,
            'levelFilter' => $validLevel ?? '',
            'search'      => $search,
        ]);
    }
}
