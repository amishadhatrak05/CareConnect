<?php
/**
 * Appointment Model
 */

declare(strict_types=1);

require_once BASE_PATH . DIRECTORY_SEPARATOR . 'config' . DIRECTORY_SEPARATOR . 'database.php';

class Appointment
{
    public static function forPatient(int $patientId, array $filters = []): array
    {
        $pdo = getDB();
        $sql = 'SELECT a.*,
                       du.full_name AS doctor_name,
                       d.specialty AS doctor_specialty,
                       d.room_number AS doctor_default_room,
                       cn.diagnosis AS clinical_diagnosis,
                       cn.treatment AS clinical_treatment,
                       cn.follow_up AS clinical_follow_up
                FROM appointments a
                INNER JOIN doctors d ON d.id = a.doctor_id
                INNER JOIN users du ON du.id = d.user_id
                LEFT JOIN clinical_notes cn ON cn.appointment_id = a.id
                WHERE a.patient_id = :patient_id';
        $params = [':patient_id' => $patientId];

        $doctorSearch = trim((string) ($filters['doctor'] ?? ''));
        $specialty    = trim((string) ($filters['specialty'] ?? ''));
        $status       = trim((string) ($filters['status'] ?? ''));

        if ($doctorSearch !== '') {
            $sql .= ' AND du.full_name LIKE :doctor_q';
            $params[':doctor_q'] = '%' . $doctorSearch . '%';
        }
        if ($specialty !== '') {
            $sql .= ' AND d.specialty LIKE :specialty_q';
            $params[':specialty_q'] = '%' . $specialty . '%';
        }
        if ($status !== '' && in_array($status, ['upcoming', 'in-progress', 'completed', 'cancelled'], true)) {
            $sql .= ' AND a.status = :status';
            $params[':status'] = $status;
        }

        $sql .= ' ORDER BY a.appointment_date DESC, a.appointment_time DESC';
        $stmt = $pdo->prepare($sql);
        $stmt->execute($params);
        return $stmt->fetchAll();
    }

    public static function nextForPatient(int $patientId): ?array
    {
        $pdo = getDB();
        $stmt = $pdo->prepare(
            'SELECT a.*, du.full_name AS doctor_name, d.specialty AS doctor_specialty
             FROM appointments a
             INNER JOIN doctors d ON d.id = a.doctor_id
             INNER JOIN users du ON du.id = d.user_id
             WHERE a.patient_id = :patient_id
               AND a.status IN ("upcoming", "in-progress")
               AND CONCAT(a.appointment_date, " ", a.appointment_time) >= NOW()
             ORDER BY a.appointment_date ASC, a.appointment_time ASC
             LIMIT 1'
        );
        $stmt->execute([':patient_id' => $patientId]);
        $row = $stmt->fetch();
        return $row ?: null;
    }

    public static function summaryForPatient(int $patientId): array
    {
        $pdo = getDB();
        $stmt = $pdo->prepare(
            'SELECT status, COUNT(*) AS total
             FROM appointments
             WHERE patient_id = :patient_id
             GROUP BY status'
        );
        $stmt->execute([':patient_id' => $patientId]);
        $summary = ['upcoming' => 0, 'in-progress' => 0, 'completed' => 0, 'cancelled' => 0, 'total' => 0];
        foreach ($stmt->fetchAll() as $row) {
            $summary[$row['status']] = (int) $row['total'];
            $summary['total'] += (int) $row['total'];
        }
        return $summary;
    }

    public static function hasConflict(int $doctorId, string $date, string $time): bool
    {
        $pdo = getDB();
        $stmt = $pdo->prepare(
            'SELECT 1 FROM appointments
             WHERE doctor_id = :doctor_id
               AND appointment_date = :app_date
               AND appointment_time = :app_time
               AND status <> "cancelled"
             LIMIT 1'
        );
        $stmt->execute([
            ':doctor_id' => $doctorId,
            ':app_date'  => $date,
            ':app_time'  => $time,
        ]);
        return (bool) $stmt->fetchColumn();
    }

    /**
     * Book an appointment atomically inside a transaction with slot-conflict protection.
     */
    public static function create(int $patientId, array $data): int
    {
        $pdo = getDB();
        $pdo->beginTransaction();
        try {
            if (self::hasConflict((int) $data['doctor_id'], $data['appointment_date'], $data['appointment_time'])) {
                throw new DomainException('That doctor is already booked for the selected date and time slot.');
            }

            $stmt = $pdo->prepare(
                'INSERT INTO appointments (patient_id, doctor_id, appointment_date, appointment_time, room, mode, status, notes)
                 VALUES (:patient_id, :doctor_id, :app_date, :app_time, :room, :mode, "upcoming", :notes)'
            );
            $stmt->execute([
                ':patient_id' => $patientId,
                ':doctor_id'  => (int) $data['doctor_id'],
                ':app_date'   => $data['appointment_date'],
                ':app_time'   => $data['appointment_time'],
                ':room'       => $data['room'],
                ':mode'       => $data['mode'],
                ':notes'      => $data['notes'] !== '' ? $data['notes'] : null,
            ]);
            $id = (int) $pdo->lastInsertId();
            $pdo->commit();
            return $id;
        } catch (PDOException $ex) {
            if ($pdo->inTransaction()) {
                $pdo->rollBack();
            }
            if ((string) $ex->getCode() === '23000') {
                throw new DomainException('That time slot was just reserved. Please choose another time.');
            }
            throw $ex;
        } catch (Throwable $ex) {
            if ($pdo->inTransaction()) {
                $pdo->rollBack();
            }
            throw $ex;
        }
    }

    public static function cancelForPatient(int $appointmentId, int $patientId): bool
    {
        $pdo = getDB();
        $stmt = $pdo->prepare(
            'UPDATE appointments
             SET status = "cancelled"
             WHERE id = :id AND patient_id = :patient_id AND status = "upcoming"'
        );
        $stmt->execute([
            ':id'         => $appointmentId,
            ':patient_id' => $patientId,
        ]);
        return $stmt->rowCount() > 0;
    }

    public static function forDoctor(int $doctorId, ?string $status = null, bool $todayOnly = false): array
    {
        $pdo = getDB();
        $sql = 'SELECT a.*,
                       pu.full_name AS patient_name,
                       pu.email AS patient_email,
                       p.blood_group,
                       p.phone AS patient_phone
                FROM appointments a
                INNER JOIN patients p ON p.id = a.patient_id
                INNER JOIN users pu ON pu.id = p.user_id
                WHERE a.doctor_id = :doctor_id';
        $params = [':doctor_id' => $doctorId];

        if ($todayOnly) {
            $sql .= ' AND a.appointment_date = CURDATE()';
        }
        if ($status !== null && in_array($status, ['upcoming', 'in-progress', 'completed', 'cancelled'], true)) {
            $sql .= ' AND a.status = :status';
            $params[':status'] = $status;
        }

        $sql .= ' ORDER BY a.appointment_date ASC, a.appointment_time ASC';
        $stmt = $pdo->prepare($sql);
        $stmt->execute($params);
        return $stmt->fetchAll();
    }

    public static function updateStatusForDoctor(int $appointmentId, int $doctorId, string $status): bool
    {
        if (!in_array($status, ['upcoming', 'in-progress', 'completed'], true)) {
            return false;
        }
        $pdo = getDB();
        $stmt = $pdo->prepare(
            'UPDATE appointments
             SET status = :status
             WHERE id = :id AND doctor_id = :doctor_id AND status <> "cancelled"'
        );
        $stmt->execute([
            ':status'    => $status,
            ':id'        => $appointmentId,
            ':doctor_id' => $doctorId,
        ]);
        return $stmt->rowCount() > 0;
    }

    public static function allForAdmin(?string $status = null, string $search = ''): array
    {
        $pdo = getDB();
        $sql = 'SELECT a.*,
                       pu.full_name AS patient_name,
                       du.full_name AS doctor_name,
                       d.specialty AS doctor_specialty
                FROM appointments a
                INNER JOIN patients p ON p.id = a.patient_id
                INNER JOIN users pu ON pu.id = p.user_id
                INNER JOIN doctors d ON d.id = a.doctor_id
                INNER JOIN users du ON du.id = d.user_id
                WHERE 1=1';
        $params = [];

        if ($status !== null && in_array($status, ['upcoming', 'in-progress', 'completed', 'cancelled'], true)) {
            $sql .= ' AND a.status = :status';
            $params[':status'] = $status;
        }
        if ($search !== '') {
            $sql .= ' AND (pu.full_name LIKE :q1 OR du.full_name LIKE :q2 OR d.specialty LIKE :q3 OR a.room LIKE :q4)';
            $like = '%' . $search . '%';
            $params[':q1'] = $like;
            $params[':q2'] = $like;
            $params[':q3'] = $like;
            $params[':q4'] = $like;
        }

        $sql .= ' ORDER BY a.appointment_date DESC, a.appointment_time DESC';
        $stmt = $pdo->prepare($sql);
        $stmt->execute($params);
        return $stmt->fetchAll();
    }

    public static function countAll(): int
    {
        return (int) getDB()->query('SELECT COUNT(*) FROM appointments')->fetchColumn();
    }

    public static function countByStatus(): array
    {
        $rows = getDB()->query('SELECT status, COUNT(*) AS total FROM appointments GROUP BY status')->fetchAll();
        $out = ['upcoming' => 0, 'in-progress' => 0, 'completed' => 0, 'cancelled' => 0];
        foreach ($rows as $r) {
            $out[$r['status']] = (int) $r['total'];
        }
        return $out;
    }
}
