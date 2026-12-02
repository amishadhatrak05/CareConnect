<?php
/**
 * DoctorController
 *
 * Handles Doctor Overview, Appointments & status updates, Authorized Patients,
 * Clinical Notes, and Doctor Profile.
 */

declare(strict_types=1);

require_once BASE_PATH . DIRECTORY_SEPARATOR . 'config' . DIRECTORY_SEPARATOR . 'auth.php';
require_once BASE_PATH . DIRECTORY_SEPARATOR . 'models' . DIRECTORY_SEPARATOR . 'Doctor.php';
require_once BASE_PATH . DIRECTORY_SEPARATOR . 'models' . DIRECTORY_SEPARATOR . 'Patient.php';
require_once BASE_PATH . DIRECTORY_SEPARATOR . 'models' . DIRECTORY_SEPARATOR . 'Appointment.php';
require_once BASE_PATH . DIRECTORY_SEPARATOR . 'models' . DIRECTORY_SEPARATOR . 'ClinicalNote.php';
require_once BASE_PATH . DIRECTORY_SEPARATOR . 'models' . DIRECTORY_SEPARATOR . 'Vital.php';
require_once BASE_PATH . DIRECTORY_SEPARATOR . 'models' . DIRECTORY_SEPARATOR . 'SystemLog.php';

class DoctorController
{
    private function authorizedDoctor(): array
    {
        $user = requireRole(['doctor']);
        $doctorId = (int) ($user['doctor_id'] ?? 0);
        if ($doctorId <= 0) {
            setFlash('danger', 'Doctor profile is missing. Please contact the administrator.');
            redirect('/login');
        }
        return [$user, $doctorId];
    }

    public function dashboard(): void
    {
        [$user, $doctorId] = $this->authorizedDoctor();

        $doctor          = Doctor::findById($doctorId);
        $todaySchedule   = Appointment::forDoctor($doctorId, null, true);
        $allAppointments = Appointment::forDoctor($doctorId);
        $patients        = Patient::forDoctor($doctorId);

        $counts = ['upcoming' => 0, 'in-progress' => 0, 'completed' => 0, 'cancelled' => 0];
        foreach ($allAppointments as $app) {
            if (isset($counts[$app['status']])) {
                $counts[$app['status']]++;
            }
        }
        $pendingCount = $counts['upcoming'] + $counts['in-progress'];

        renderView('doctor/dashboard', [
            'pageTitle'      => 'Doctor Overview – CareConnect',
            'heading'        => $user['full_name'],
            'subheading'     => ($doctor['specialty'] ?? 'Clinic Physician') . ' • Today\'s Clinical Overview',
            'activeRoute'    => '/doctor/dashboard',
            'user'           => $user,
            'doctor'         => $doctor,
            'todaySchedule'  => $todaySchedule,
            'activePatients' => count($patients),
            'pendingCount'   => $pendingCount,
            'counts'         => $counts,
        ]);
    }

    public function appointments(): void
    {
        [$user, $doctorId] = $this->authorizedDoctor();

        $status    = trim((string) ($_GET['status'] ?? ''));
        $todayOnly = ($_GET['scope'] ?? '') === 'today';
        $validStatus = in_array($status, ['upcoming', 'in-progress', 'completed', 'cancelled'], true) ? $status : null;

        $appointments = Appointment::forDoctor($doctorId, $validStatus, $todayOnly);

        renderView('doctor/appointments', [
            'pageTitle'    => 'Doctor Appointments – CareConnect',
            'heading'      => 'Appointments Queue',
            'subheading'   => 'Filter consultations and update live appointment statuses',
            'activeRoute'  => '/doctor/appointments',
            'user'         => $user,
            'appointments' => $appointments,
            'statusFilter' => $validStatus ?? '',
            'todayOnly'    => $todayOnly,
        ]);
    }

    public function updateAppointmentStatus(): void
    {
        [$user, $doctorId] = $this->authorizedDoctor();
        verifyCsrf();

        $appointmentId = (int) ($_POST['appointment_id'] ?? 0);
        $newStatus     = trim((string) ($_POST['status'] ?? ''));
        $returnTo      = trim((string) ($_POST['return_to'] ?? '/doctor/appointments'));

        if (!in_array($newStatus, ['upcoming', 'in-progress', 'completed'], true) || $appointmentId <= 0) {
            setFlash('danger', 'Invalid appointment status transition requested.');
            redirect('/doctor/appointments');
        }

        if (Appointment::updateStatusForDoctor($appointmentId, $doctorId, $newStatus)) {
            SystemLog::record(
                (int) $user['id'],
                'info',
                'APPOINTMENT_STATUS_UPDATED',
                sprintf('Doctor #%d set appointment #%d status to %s.', $doctorId, $appointmentId, $newStatus)
            );
            setFlash('success', 'Appointment #' . $appointmentId . ' updated to "' . $newStatus . '".');
        } else {
            SystemLog::record(
                (int) $user['id'],
                'warning',
                'UNAUTHORIZED_APPOINTMENT_UPDATE',
                sprintf('Doctor #%d attempted unauthorized or invalid update on appointment #%d.', $doctorId, $appointmentId)
            );
            setFlash('danger', 'Unable to update that appointment.');
        }

        $safeRedirect = ($returnTo === '/doctor/dashboard') ? '/doctor/dashboard' : '/doctor/appointments';
        redirect($safeRedirect);
    }

    public function patients(): void
    {
        [$user, $doctorId] = $this->authorizedDoctor();

        $search   = trim((string) ($_GET['q'] ?? ''));
        $patients = Patient::forDoctor($doctorId, $search);

        $selectedPatient = null;
        $selectedVitals  = [];
        $selectedNotes   = [];
        $viewPatientId   = (int) ($_GET['patient_id'] ?? 0);

        if ($viewPatientId > 0) {
            if (!Patient::isAuthorizedForDoctor($viewPatientId, $doctorId)) {
                SystemLog::record(
                    (int) $user['id'],
                    'error',
                    'UNAUTHORIZED_PATIENT_ACCESS',
                    sprintf('Doctor #%d blocked from viewing unauthorized Patient #%d.', $doctorId, $viewPatientId)
                );
                http_response_code(403);
                renderView('errors/403', ['pageTitle' => '403 – Access Denied', 'user' => $user], null);
                exit;
            }
            $selectedPatient = Patient::findById($viewPatientId);
            $selectedVitals  = Vital::forPatient($viewPatientId, 5);
            $selectedNotes   = ClinicalNote::forDoctor($doctorId, $viewPatientId);
        }

        renderView('doctor/patients', [
            'pageTitle'       => 'My Patients – CareConnect',
            'heading'         => 'Authorized Patients',
            'subheading'      => 'Patients under your care with clinical details',
            'activeRoute'     => '/doctor/patients',
            'user'            => $user,
            'patients'        => $patients,
            'search'          => $search,
            'selectedPatient' => $selectedPatient,
            'selectedVitals'  => $selectedVitals,
            'selectedNotes'   => $selectedNotes,
        ]);
    }

    public function notes(): void
    {
        [$user, $doctorId] = $this->authorizedDoctor();

        $filterPatientId = (int) ($_GET['patient_id'] ?? 0);
        if ($filterPatientId > 0 && !Patient::isAuthorizedForDoctor($filterPatientId, $doctorId)) {
            setFlash('danger', 'You are not authorized to view clinical notes for that patient.');
            redirect('/doctor/notes');
        }

        $patients     = Patient::forDoctor($doctorId);
        $appointments = Appointment::forDoctor($doctorId);
        $notes        = ClinicalNote::forDoctor($doctorId, $filterPatientId > 0 ? $filterPatientId : null);

        renderView('doctor/clinical_notes', [
            'pageTitle'       => 'Clinical Notes – CareConnect',
            'heading'         => 'Clinical Notes',
            'subheading'      => 'Document diagnosis, treatment plans, and follow-up guidance',
            'activeRoute'     => '/doctor/notes',
            'user'            => $user,
            'patients'        => $patients,
            'appointments'    => $appointments,
            'notes'           => $notes,
            'filterPatientId' => $filterPatientId,
        ]);
    }

    public function storeNote(): void
    {
        [$user, $doctorId] = $this->authorizedDoctor();
        verifyCsrf();

        $patientId     = (int) ($_POST['patient_id'] ?? 0);
        $appointmentId = (int) ($_POST['appointment_id'] ?? 0);
        $diagnosis     = trim((string) ($_POST['diagnosis'] ?? ''));
        $treatment     = trim((string) ($_POST['treatment'] ?? ''));
        $followUp      = trim((string) ($_POST['follow_up'] ?? ''));

        setOldInput($_POST);

        if ($patientId <= 0 || !Patient::isAuthorizedForDoctor($patientId, $doctorId)) {
            SystemLog::record(
                (int) $user['id'],
                'error',
                'UNAUTHORIZED_NOTE_WRITE',
                sprintf('Doctor #%d blocked from writing clinical note for unauthorized Patient #%d.', $doctorId, $patientId)
            );
            setFlash('danger', 'You can only add clinical notes for patients assigned to your care.');
            redirect('/doctor/notes');
        }

        // If an appointment_id was linked, ensure it belongs to this doctor AND patient
        if ($appointmentId > 0) {
            $pdo = getDB();
            $chk = $pdo->prepare('SELECT 1 FROM appointments WHERE id = ? AND doctor_id = ? AND patient_id = ? LIMIT 1');
            $chk->execute([$appointmentId, $doctorId, $patientId]);
            if (!$chk->fetchColumn()) {
                $appointmentId = 0;
            }
        }

        if ($diagnosis === '' || $treatment === '') {
            setFlash('danger', 'Both Diagnosis and Treatment fields are required.');
            redirect('/doctor/notes');
        }

        try {
            $noteId = ClinicalNote::create($doctorId, [
                'patient_id'     => $patientId,
                'appointment_id' => $appointmentId > 0 ? $appointmentId : null,
                'diagnosis'      => $diagnosis,
                'treatment'      => $treatment,
                'follow_up'      => $followUp,
            ]);
            SystemLog::record(
                (int) $user['id'],
                'info',
                'CLINICAL_NOTE_ADDED',
                sprintf('Doctor #%d added clinical note #%d for Patient #%d.', $doctorId, $noteId, $patientId)
            );
            clearOldInput();
            setFlash('success', 'Clinical note saved successfully.');
        } catch (Throwable $ex) {
            appLog('error', 'Clinical note create failed: ' . $ex->getMessage());
            setFlash('danger', 'Unable to save clinical note right now.');
        }

        redirect('/doctor/notes');
    }

    public function profile(): void
    {
        [$user, $doctorId] = $this->authorizedDoctor();

        $doctor = Doctor::findById($doctorId);

        renderView('doctor/profile', [
            'pageTitle'   => 'Doctor Profile – CareConnect',
            'heading'     => 'Doctor Profile & Specialty',
            'subheading'  => 'Keep your specialty, room, and bio accurate for patient search',
            'activeRoute' => '/doctor/profile',
            'user'        => $user,
            'doctor'      => $doctor,
        ]);
    }

    public function updateProfile(): void
    {
        [$user, $doctorId] = $this->authorizedDoctor();
        verifyCsrf();

        $fullName   = trim((string) ($_POST['full_name'] ?? ''));
        $specialty  = trim((string) ($_POST['specialty'] ?? ''));
        $phone      = trim((string) ($_POST['phone'] ?? ''));
        $roomNumber = trim((string) ($_POST['room_number'] ?? ''));
        $expYears   = filter_var($_POST['experience_years'] ?? 1, FILTER_VALIDATE_INT);
        $bio        = trim((string) ($_POST['bio'] ?? ''));

        $errors = [];
        if (mb_strlen($fullName) < 2 || mb_strlen($fullName) > 120) {
            $errors[] = 'Full name must be between 2 and 120 characters.';
        }
        if ($specialty === '') {
            $errors[] = 'Medical specialty is required.';
        }
        if ($roomNumber === '') {
            $errors[] = 'Consultation room is required.';
        }
        if ($expYears === false || $expYears < 0 || $expYears > 70) {
            $errors[] = 'Experience years must be between 0 and 70.';
        }

        if (!empty($errors)) {
            setFlash('danger', implode(' ', $errors));
            redirect('/doctor/profile');
        }

        try {
            Doctor::updateProfile($doctorId, (int) $user['id'], [
                'full_name'        => $fullName,
                'specialty'        => $specialty,
                'phone'            => $phone !== '' ? $phone : null,
                'room_number'      => $roomNumber,
                'experience_years' => $expYears,
                'bio'              => $bio !== '' ? $bio : null,
            ]);
            $_SESSION['user']['full_name'] = $fullName;
            SystemLog::record((int) $user['id'], 'info', 'DOCTOR_PROFILE_UPDATED', 'Doctor updated profile and specialty.');
            setFlash('success', 'Doctor profile updated successfully.');
        } catch (Throwable $ex) {
            appLog('error', 'Doctor profile update failed: ' . $ex->getMessage());
            setFlash('danger', 'Unable to update doctor profile right now.');
        }

        redirect('/doctor/profile');
    }
}
