<?php
/**
 * ClinicalNote Model
 */

declare(strict_types=1);

require_once BASE_PATH . DIRECTORY_SEPARATOR . 'config' . DIRECTORY_SEPARATOR . 'database.php';

class ClinicalNote
{
    public static function forDoctor(int $doctorId, ?int $patientId = null): array
    {
        $pdo = getDB();
        $sql = 'SELECT cn.*,
                       pu.full_name AS patient_name,
                       p.blood_group,
                       a.appointment_date,
                       a.appointment_time
                FROM clinical_notes cn
                INNER JOIN patients p ON p.id = cn.patient_id
                INNER JOIN users pu ON pu.id = p.user_id
                LEFT JOIN appointments a ON a.id = cn.appointment_id
                WHERE cn.doctor_id = :doctor_id';
        $params = [':doctor_id' => $doctorId];

        if ($patientId !== null && $patientId > 0) {
            $sql .= ' AND cn.patient_id = :patient_id';
            $params[':patient_id'] = $patientId;
        }

        $sql .= ' ORDER BY cn.created_at DESC, cn.id DESC';
        $stmt = $pdo->prepare($sql);
        $stmt->execute($params);
        return $stmt->fetchAll();
    }

    public static function create(int $doctorId, array $data): int
    {
        $pdo = getDB();
        $stmt = $pdo->prepare(
            'INSERT INTO clinical_notes (appointment_id, patient_id, doctor_id, diagnosis, treatment, follow_up, is_sample)
             VALUES (:appointment_id, :patient_id, :doctor_id, :diagnosis, :treatment, :follow_up, 0)'
        );
        $stmt->execute([
            ':appointment_id' => !empty($data['appointment_id']) ? (int) $data['appointment_id'] : null,
            ':patient_id'     => (int) $data['patient_id'],
            ':doctor_id'      => $doctorId,
            ':diagnosis'      => $data['diagnosis'],
            ':treatment'      => $data['treatment'],
            ':follow_up'      => $data['follow_up'] !== '' ? $data['follow_up'] : null,
        ]);
        return (int) $pdo->lastInsertId();
    }
}
