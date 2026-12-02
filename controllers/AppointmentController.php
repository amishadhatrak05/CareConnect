<?php
/**
 * AppointmentController
 *
 * Handles Patient appointment viewing, searching/filtering, conflict-checked
 * booking, and cancellation.
 */

declare(strict_types=1);

require_once BASE_PATH . DIRECTORY_SEPARATOR . 'config' . DIRECTORY_SEPARATOR . 'auth.php';
require_once BASE_PATH . DIRECTORY_SEPARATOR . 'models' . DIRECTORY_SEPARATOR . 'Appointment.php';
require_once BASE_PATH . DIRECTORY_SEPARATOR . 'models' . DIRECTORY_SEPARATOR . 'Doctor.php';
require_once BASE_PATH . DIRECTORY_SEPARATOR . 'models' . DIRECTORY_SEPARATOR . 'SystemLog.php';

class AppointmentController
{
    public function patientIndex(): void
    {
        $user = requireRole(['patient']);
        $patientId = (int) ($user['patient_id'] ?? 0);

        $filters = [
            'doctor'    => trim((string) ($_GET['doctor'] ?? '')),
            'specialty' => trim((string) ($_GET['specialty'] ?? '')),
            'status'    => trim((string) ($_GET['status'] ?? '')),
        ];

        $appointments  = Appointment::forPatient($patientId, $filters);
        $activeDoctors = Doctor::allActive();
        $specialties   = Doctor::specialties();

        renderView('patient/appointments', [
            'pageTitle'     => 'Appointments – CareConnect',
            'heading'       => 'My Appointments',
            'subheading'    => 'Search doctors, filter visits, or schedule a new consultation',
            'activeRoute'   => '/patient/appointments',
            'user'          => $user,
            'appointments'  => $appointments,
            'activeDoctors' => $activeDoctors,
            'specialties'   => $specialties,
            'filters'       => $filters,
        ]);
    }

    public function book(): void
    {
        $user = requireRole(['patient']);
        $patientId = (int) ($user['patient_id'] ?? 0);
        verifyCsrf();

        $doctorId = (int) ($_POST['doctor_id'] ?? 0);
        $date     = trim((string) ($_POST['appointment_date'] ?? ''));
        $timeRaw  = trim((string) ($_POST['appointment_time'] ?? ''));
        $room     = trim((string) ($_POST['room'] ?? ''));
        $mode     = trim((string) ($_POST['mode'] ?? 'in-person'));
        $notes    = trim((string) ($_POST['notes'] ?? ''));

        setOldInput($_POST);

        $errors = [];
        $doctor = $doctorId > 0 ? Doctor::findById($doctorId) : null;
        if (!$doctor || $doctor['status'] !== 'active' || (int) $doctor['is_active'] !== 1) {
            $errors[] = 'Please select an active doctor.';
        }

        // Validate date & time and reject past slots
        $dateObj = DateTimeImmutable::createFromFormat('Y-m-d', $date);
        if (!$dateObj || $dateObj->format('Y-m-d') !== $date) {
            $errors[] = 'Please provide a valid appointment date.';
        }

        if (!preg_match('/^\d{2}:\d{2}(:\d{2})?$/', $timeRaw)) {
            $errors[] = 'Please provide a valid appointment time.';
        } else {
            $normalizedTime = strlen($timeRaw) === 5 ? $timeRaw . ':00' : $timeRaw;
            if ($dateObj) {
                $slotDt = DateTimeImmutable::createFromFormat('Y-m-d H:i:s', $date . ' ' . $normalizedTime);
                $now = new DateTimeImmutable('now');
                if (!$slotDt || $slotDt <= $now) {
                    $errors[] = 'Appointment date and time must be in the future.';
                }
            }
        }

        if (!in_array($mode, ['in-person', 'telehealth'], true)) {
            $errors[] = 'Invalid appointment mode selected.';
        }

        if ($room === '') {
            $room = ($mode === 'telehealth') ? 'Telehealth' : ($doctor['room_number'] ?? 'Room 101');
        }

        if (!empty($errors)) {
            setFlash('danger', implode(' ', $errors));
            redirect('/patient/appointments');
        }

        try {
            $appointmentId = Appointment::create($patientId, [
                'doctor_id'        => $doctorId,
                'appointment_date' => $date,
                'appointment_time' => $normalizedTime,
                'room'             => $room,
                'mode'             => $mode,
                'notes'            => $notes,
            ]);

            SystemLog::record(
                (int) $user['id'],
                'info',
                'APPOINTMENT_BOOKED',
                sprintf('Patient #%d booked appointment #%d with Doctor #%d on %s %s.', $patientId, $appointmentId, $doctorId, $date, $normalizedTime)
            );
            clearOldInput();
            setFlash('success', 'Appointment booked successfully for ' . $date . ' at ' . substr($normalizedTime, 0, 5) . '.');
        } catch (DomainException $ex) {
            SystemLog::record((int) $user['id'], 'warning', 'APPOINTMENT_CONFLICT', $ex->getMessage());
            setFlash('danger', $ex->getMessage());
        } catch (Throwable $ex) {
            appLog('error', 'Appointment booking error: ' . $ex->getMessage());
            setFlash('danger', 'Unable to book appointment right now. Please try again.');
        }

        redirect('/patient/appointments');
    }

    public function cancel(): void
    {
        $user = requireRole(['patient']);
        $patientId = (int) ($user['patient_id'] ?? 0);
        verifyCsrf();

        $appointmentId = (int) ($_POST['appointment_id'] ?? 0);
        if ($appointmentId <= 0) {
            setFlash('danger', 'Invalid appointment selected.');
            redirect('/patient/appointments');
        }

        if (Appointment::cancelForPatient($appointmentId, $patientId)) {
            SystemLog::record(
                (int) $user['id'],
                'info',
                'APPOINTMENT_CANCELLED',
                sprintf('Patient #%d cancelled appointment #%d.', $patientId, $appointmentId)
            );
            setFlash('success', 'Appointment #' . $appointmentId . ' has been cancelled.');
        } else {
            setFlash('warning', 'Only your own upcoming appointments can be cancelled.');
        }

        redirect('/patient/appointments');
    }
}
