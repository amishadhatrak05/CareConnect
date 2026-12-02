<?php
/**
 * Vital Model
 */

declare(strict_types=1);

require_once BASE_PATH . DIRECTORY_SEPARATOR . 'config' . DIRECTORY_SEPARATOR . 'database.php';

class Vital
{
    public static function forPatient(int $patientId, int $limit = 50): array
    {
        $pdo = getDB();
        $stmt = $pdo->prepare(
            'SELECT * FROM vitals
             WHERE patient_id = :patient_id
             ORDER BY recorded_at DESC, id DESC
             LIMIT ' . max(1, min(200, $limit))
        );
        $stmt->execute([':patient_id' => $patientId]);
        return $stmt->fetchAll();
    }

    public static function latestForPatient(int $patientId): ?array
    {
        $pdo = getDB();
        $stmt = $pdo->prepare(
            'SELECT * FROM vitals
             WHERE patient_id = :patient_id
             ORDER BY recorded_at DESC, id DESC
             LIMIT 1'
        );
        $stmt->execute([':patient_id' => $patientId]);
        $row = $stmt->fetch();
        return $row ?: null;
    }

    /**
     * Save new vital measurement AND automatically record a corresponding timeline entry
     * in medical_history within a single database transaction.
     */
    public static function record(int $patientId, array $data): int
    {
        $pdo = getDB();
        $pdo->beginTransaction();
        try {
            $stmt = $pdo->prepare(
                'INSERT INTO vitals (patient_id, systolic_bp, diastolic_bp, heart_rate, blood_glucose, weight_kg, spo2, recorded_at, is_sample)
                 VALUES (:patient_id, :sys, :dia, :hr, :glucose, :weight, :spo2, NOW(), 0)'
            );
            $stmt->execute([
                ':patient_id' => $patientId,
                ':sys'        => (int) $data['systolic_bp'],
                ':dia'        => (int) $data['diastolic_bp'],
                ':hr'         => (int) $data['heart_rate'],
                ':glucose'    => (float) $data['blood_glucose'],
                ':weight'     => (float) $data['weight_kg'],
                ':spo2'       => (int) $data['spo2'],
            ]);
            $vitalId = (int) $pdo->lastInsertId();

            $summary = sprintf(
                'BP %d/%d mmHg, HR %d bpm, Glucose %.1f mg/dL, Weight %.2f kg, SpO2 %d%%.',
                (int) $data['systolic_bp'],
                (int) $data['diastolic_bp'],
                (int) $data['heart_rate'],
                (float) $data['blood_glucose'],
                (float) $data['weight_kg'],
                (int) $data['spo2']
            );

            $hStmt = $pdo->prepare(
                'INSERT INTO medical_history (patient_id, category, title, description, event_date, is_sample)
                 VALUES (:patient_id, "vital", "Patient Vitals Check-In", :description, CURDATE(), 0)'
            );
            $hStmt->execute([
                ':patient_id'  => $patientId,
                ':description' => $summary,
            ]);

            $pdo->commit();
            return $vitalId;
        } catch (Throwable $ex) {
            if ($pdo->inTransaction()) {
                $pdo->rollBack();
            }
            throw $ex;
        }
    }
}
