<?php
/**
 * Prescription Model
 */

declare(strict_types=1);

require_once BASE_PATH . DIRECTORY_SEPARATOR . 'config' . DIRECTORY_SEPARATOR . 'database.php';

class Prescription
{
    public static function forPatient(int $patientId): array
    {
        $pdo = getDB();
        $stmt = $pdo->prepare(
            'SELECT pr.*, du.full_name AS doctor_name, d.specialty AS doctor_specialty
             FROM prescriptions pr
             INNER JOIN doctors d ON d.id = pr.doctor_id
             INNER JOIN users du ON du.id = d.user_id
             WHERE pr.patient_id = :patient_id
             ORDER BY pr.prescribed_date DESC, pr.id DESC'
        );
        $stmt->execute([':patient_id' => $patientId]);
        return $stmt->fetchAll();
    }

    public static function countActiveForPatient(int $patientId): int
    {
        $pdo = getDB();
        $stmt = $pdo->prepare(
            'SELECT COUNT(*) FROM prescriptions WHERE patient_id = :patient_id AND status = "active"'
        );
        $stmt->execute([':patient_id' => $patientId]);
        return (int) $stmt->fetchColumn();
    }
}
