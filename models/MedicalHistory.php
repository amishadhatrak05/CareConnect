<?php
/**
 * MedicalHistory Model
 */

declare(strict_types=1);

require_once BASE_PATH . DIRECTORY_SEPARATOR . 'config' . DIRECTORY_SEPARATOR . 'database.php';

class MedicalHistory
{
    public const CATEGORIES = ['diagnosis', 'surgery', 'allergy', 'immunization', 'lab', 'vital'];

    public static function forPatient(int $patientId, ?string $category = null, int $limit = 100): array
    {
        $pdo = getDB();
        $sql = 'SELECT * FROM medical_history WHERE patient_id = :patient_id';
        $params = [':patient_id' => $patientId];

        if ($category !== null && in_array($category, self::CATEGORIES, true)) {
            $sql .= ' AND category = :category';
            $params[':category'] = $category;
        }

        $sql .= ' ORDER BY event_date DESC, id DESC LIMIT ' . max(1, min(300, $limit));
        $stmt = $pdo->prepare($sql);
        $stmt->execute($params);
        return $stmt->fetchAll();
    }
}
