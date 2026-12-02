<?php
/**
 * PatientController
 *
 * Handles Patient Overview, Vitals, Medical History, Prescriptions, and Profile.
 * Strictly enforces patient ownership on every query and mutation.
 */

declare(strict_types=1);

require_once BASE_PATH . DIRECTORY_SEPARATOR . 'config' . DIRECTORY_SEPARATOR . 'auth.php';
require_once BASE_PATH . DIRECTORY_SEPARATOR . 'models' . DIRECTORY_SEPARATOR . 'Patient.php';
require_once BASE_PATH . DIRECTORY_SEPARATOR . 'models' . DIRECTORY_SEPARATOR . 'Appointment.php';
require_once BASE_PATH . DIRECTORY_SEPARATOR . 'models' . DIRECTORY_SEPARATOR . 'Vital.php';
require_once BASE_PATH . DIRECTORY_SEPARATOR . 'models' . DIRECTORY_SEPARATOR . 'MedicalHistory.php';
require_once BASE_PATH . DIRECTORY_SEPARATOR . 'models' . DIRECTORY_SEPARATOR . 'Prescription.php';
require_once BASE_PATH . DIRECTORY_SEPARATOR . 'models' . DIRECTORY_SEPARATOR . 'SystemLog.php';

class PatientController
{
    private function authorizedPatient(): array
    {
        $user = requireRole(['patient']);
        $patientId = (int) ($user['patient_id'] ?? 0);
        if ($patientId <= 0) {
            setFlash('danger', 'Patient profile is missing. Please contact support.');
            redirect('/login');
        }
        return [$user, $patientId];
    }

    public function dashboard(): void
    {
        [$user, $patientId] = $this->authorizedPatient();

        $patient           = Patient::findById($patientId);
        $latestVital       = Vital::latestForPatient($patientId);
        $recentVitals      = array_reverse(Vital::forPatient($patientId, 6));
        $nextAppointment   = Appointment::nextForPatient($patientId);
        $appointmentStats  = Appointment::summaryForPatient($patientId);
        $recentHistory     = MedicalHistory::forPatient($patientId, null, 4);
        $activeRxCount     = Prescription::countActiveForPatient($patientId);

        renderView('patient/dashboard', [
            'pageTitle'        => 'Patient Overview – CareConnect',
            'heading'          => 'Welcome, ' . $user['full_name'],
            'subheading'       => 'Your personal health summary & upcoming care',
            'activeRoute'      => '/patient/dashboard',
            'user'             => $user,
            'patient'          => $patient,
            'latestVital'      => $latestVital,
            'recentVitals'     => $recentVitals,
            'nextAppointment'  => $nextAppointment,
            'appointmentStats' => $appointmentStats,
            'recentHistory'    => $recentHistory,
            'activeRxCount'    => $activeRxCount,
        ]);
    }

    public function vitals(): void
    {
        [$user, $patientId] = $this->authorizedPatient();

        $vitals = Vital::forPatient($patientId, 60);
        $chartVitals = array_reverse(array_slice($vitals, 0, 8));

        renderView('patient/vitals', [
            'pageTitle'   => 'Health Vitals – CareConnect',
            'heading'     => 'Health Vitals Tracker',
            'subheading'  => 'Log and monitor Blood Pressure, Heart Rate, Glucose, Weight & SpO2',
            'activeRoute' => '/patient/vitals',
            'user'        => $user,
            'vitals'      => $vitals,
            'chartVitals' => $chartVitals,
        ]);
    }

    public function storeVital(): void
    {
        [$user, $patientId] = $this->authorizedPatient();
        verifyCsrf();

        $systolic  = filter_var($_POST['systolic_bp'] ?? null, FILTER_VALIDATE_INT);
        $diastolic = filter_var($_POST['diastolic_bp'] ?? null, FILTER_VALIDATE_INT);
        $heartRate = filter_var($_POST['heart_rate'] ?? null, FILTER_VALIDATE_INT);
        $glucose   = filter_var($_POST['blood_glucose'] ?? null, FILTER_VALIDATE_FLOAT);
        $weight    = filter_var($_POST['weight_kg'] ?? null, FILTER_VALIDATE_FLOAT);
        $spo2      = filter_var($_POST['spo2'] ?? null, FILTER_VALIDATE_INT);

        $errors = [];
        if ($systolic === false || $systolic < 60 || $systolic > 260) {
            $errors[] = 'Systolic BP must be between 60 and 260 mmHg.';
        }
        if ($diastolic === false || $diastolic < 40 || $diastolic > 160) {
            $errors[] = 'Diastolic BP must be between 40 and 160 mmHg.';
        }
        if ($systolic !== false && $diastolic !== false && $systolic <= $diastolic) {
            $errors[] = 'Systolic BP must be greater than Diastolic BP.';
        }
        if ($heartRate === false || $heartRate < 30 || $heartRate > 220) {
            $errors[] = 'Heart Rate must be between 30 and 220 bpm.';
        }
        if ($glucose === false || $glucose < 20 || $glucose > 600) {
            $errors[] = 'Blood Glucose must be between 20 and 600 mg/dL.';
        }
        if ($weight === false || $weight < 10 || $weight > 350) {
            $errors[] = 'Weight must be between 10 and 350 kg.';
        }
        if ($spo2 === false || $spo2 < 50 || $spo2 > 100) {
            $errors[] = 'SpO2 must be between 50% and 100%.';
        }

        if (!empty($errors)) {
            setOldInput($_POST);
            setFlash('danger', implode(' ', $errors));
            redirect('/patient/vitals');
        }

        try {
            Vital::record($patientId, [
                'systolic_bp'   => $systolic,
                'diastolic_bp'  => $diastolic,
                'heart_rate'    => $heartRate,
                'blood_glucose' => $glucose,
                'weight_kg'     => $weight,
                'spo2'          => $spo2,
            ]);
            SystemLog::record(
                (int) $user['id'],
                'info',
                'VITALS_LOGGED',
                sprintf('Patient #%d recorded new vitals (%d/%d mmHg).', $patientId, $systolic, $diastolic)
            );
            clearOldInput();
            setFlash('success', 'Vitals saved to database and added to your medical history.');
        } catch (Throwable $ex) {
            appLog('error', 'Failed to record vitals: ' . $ex->getMessage());
            setFlash('danger', 'Unable to save vitals right now. Please try again.');
        }

        redirect('/patient/vitals');
    }

    public function history(): void
    {
        [$user, $patientId] = $this->authorizedPatient();

        $category = trim((string) ($_GET['category'] ?? ''));
        $validCat = in_array($category, MedicalHistory::CATEGORIES, true) ? $category : null;
        $entries  = MedicalHistory::forPatient($patientId, $validCat, 150);

        renderView('patient/history', [
            'pageTitle'   => 'Medical History – CareConnect',
            'heading'     => 'Medical History Timeline',
            'subheading'  => 'Diagnoses, lab reports, immunizations, allergies & logged vitals',
            'activeRoute' => '/patient/history',
            'user'        => $user,
            'entries'     => $entries,
            'category'    => $validCat ?? '',
            'categories'  => MedicalHistory::CATEGORIES,
        ]);
    }

    public function prescriptions(): void
    {
        [$user, $patientId] = $this->authorizedPatient();

        $prescriptions = Prescription::forPatient($patientId);

        renderView('patient/prescriptions', [
            'pageTitle'     => 'Prescriptions – CareConnect',
            'heading'       => 'My Prescriptions',
            'subheading'    => 'Active and past medications prescribed by your CareConnect doctors',
            'activeRoute'   => '/patient/prescriptions',
            'user'          => $user,
            'prescriptions' => $prescriptions,
        ]);
    }

    public function profile(): void
    {
        [$user, $patientId] = $this->authorizedPatient();

        $patient = Patient::findById($patientId);

        renderView('patient/profile', [
            'pageTitle'   => 'My Profile – CareConnect',
            'heading'     => 'Patient Profile & Emergency Info',
            'subheading'  => 'Keep your personal, allergy, and emergency contact details current',
            'activeRoute' => '/patient/profile',
            'user'        => $user,
            'patient'     => $patient,
        ]);
    }

    public function updateProfile(): void
    {
        [$user, $patientId] = $this->authorizedPatient();
        verifyCsrf();

        $fullName   = trim((string) ($_POST['full_name'] ?? ''));
        $dob        = trim((string) ($_POST['date_of_birth'] ?? ''));
        $gender     = trim((string) ($_POST['gender'] ?? ''));
        $phone      = trim((string) ($_POST['phone'] ?? ''));
        $bloodGroup = trim((string) ($_POST['blood_group'] ?? ''));
        $allergies  = trim((string) ($_POST['allergies'] ?? ''));
        $ecName     = trim((string) ($_POST['emergency_contact_name'] ?? ''));
        $ecPhone    = trim((string) ($_POST['emergency_contact_phone'] ?? ''));

        $errors = [];
        if (mb_strlen($fullName) < 2 || mb_strlen($fullName) > 120) {
            $errors[] = 'Full name must be between 2 and 120 characters.';
        }
        if ($dob !== '' && !preg_match('/^\d{4}-\d{2}-\d{2}$/', $dob)) {
            $errors[] = 'Invalid date of birth format.';
        }
        if ($gender !== '' && !in_array($gender, ['male', 'female', 'other'], true)) {
            $errors[] = 'Invalid gender option.';
        }
        $allowedBloodGroups = ['', 'A+', 'A-', 'B+', 'B-', 'AB+', 'AB-', 'O+', 'O-'];
        if (!in_array($bloodGroup, $allowedBloodGroups, true)) {
            $errors[] = 'Please choose a valid blood group.';
        }

        if (!empty($errors)) {
            setFlash('danger', implode(' ', $errors));
            redirect('/patient/profile');
        }

        try {
            Patient::updateProfile($patientId, (int) $user['id'], [
                'full_name'               => $fullName,
                'date_of_birth'           => $dob,
                'gender'                  => $gender,
                'phone'                   => $phone,
                'blood_group'             => $bloodGroup,
                'allergies'               => $allergies,
                'emergency_contact_name'  => $ecName,
                'emergency_contact_phone' => $ecPhone,
            ]);
            $_SESSION['user']['full_name'] = $fullName;
            SystemLog::record((int) $user['id'], 'info', 'PATIENT_PROFILE_UPDATED', 'Patient updated personal/medical profile.');
            setFlash('success', 'Your profile details were updated successfully.');
        } catch (Throwable $ex) {
            appLog('error', 'Patient profile update failed: ' . $ex->getMessage());
            setFlash('danger', 'Unable to update profile right now.');
        }

        redirect('/patient/profile');
    }
}
