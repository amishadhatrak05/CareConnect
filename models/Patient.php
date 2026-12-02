<?php
/**
 * Patient Model
 */

declare(strict_types=1);

require_once BASE_PATH . DIRECTORY_SEPARATOR . 'config' . DIRECTORY_SEPARATOR . 'database.php';

class Patient
{
    public static function findById(int $patientId): ?array
    {
        $pdo = getDB();
        $stmt = $pdo->prepare(
            'SELECT p.*, u.full_name, u.email, u.is_active, u.created_at AS account_created_at
             FROM patients p
             INNER JOIN users u ON u.id = p.user_id
             WHERE p.id = :id
             LIMIT 1'
        );
        $stmt->execute([':id' => $patientId]);
        $row = $stmt->fetch();
        return $row ?: null;
    }

    public static function updateProfile(int $patientId, int $userId, array $data): void
    {
        $pdo = getDB();
        $pdo->beginTransaction();
        try {
            $uStmt = $pdo->prepare('UPDATE users SET full_name = :full_name WHERE id = :user_id');
            $uStmt->execute([
                ':full_name' => $data['full_name'],
                ':user_id'   => $userId,
            ]);

            $pStmt = $pdo->prepare(
                'UPDATE patients
                 SET date_of_birth = :dob,
                     gender = :gender,
                     phone = :phone,
                     blood_group = :blood_group,
                     allergies = :allergies,
                     emergency_contact_name = :ec_name,
                     emergency_contact_phone = :ec_phone
                 WHERE id = :patient_id AND user_id = :user_id'
            );
            $pStmt->execute([
                ':dob'         => $data['date_of_birth'] !== '' ? $data['date_of_birth'] : null,
                ':gender'      => $data['gender'] !== '' ? $data['gender'] : null,
                ':phone'       => $data['phone'] !== '' ? $data['phone'] : null,
                ':blood_group' => $data['blood_group'] !== '' ? $data['blood_group'] : null,
                ':allergies'   => $data['allergies'] !== '' ? $data['allergies'] : null,
                ':ec_name'     => $data['emergency_contact_name'] !== '' ? $data['emergency_contact_name'] : null,
                ':ec_phone'    => $data['emergency_contact_phone'] !== '' ? $data['emergency_contact_phone'] : null,
                ':patient_id'  => $patientId,
                ':user_id'     => $userId,
            ]);

            $pdo->commit();
        } catch (Throwable $ex) {
            if ($pdo->inTransaction()) {
                $pdo->rollBack();
            }
            throw $ex;
        }
    }

    public static function all(string $search = ''): array
    {
        $pdo = getDB();
        $sql = 'SELECT p.*, u.full_name, u.email, u.created_at AS registered_at
                FROM patients p
                INNER JOIN users u ON u.id = p.user_id
                WHERE 1=1';
        $params = [];

        if ($search !== '') {
            $sql .= ' AND (u.full_name LIKE :q1 OR u.email LIKE :q2 OR p.phone LIKE :q3 OR p.blood_group LIKE :q4)';
            $like = '%' . $search . '%';
            $params[':q1'] = $like;
            $params[':q2'] = $like;
            $params[':q3'] = $like;
            $params[':q4'] = $like;
        }

        $sql .= ' ORDER BY u.full_name ASC';
        $stmt = $pdo->prepare($sql);
        $stmt->execute($params);
        return $stmt->fetchAll();
    }

    /**
     * Only return patients who have at least one appointment, prescription, or clinical note
     * with the given doctor (enforcing doctor-level patient authorization).
     */
    public static function forDoctor(int $doctorId, string $search = ''): array
    {
        $pdo = getDB();
        $sql = 'SELECT DISTINCT p.*, u.full_name, u.email
                FROM patients p
                INNER JOIN users u ON u.id = p.user_id
                WHERE (
                    EXISTS (SELECT 1 FROM appointments a WHERE a.patient_id = p.id AND a.doctor_id = :doc1)
                    OR EXISTS (SELECT 1 FROM clinical_notes cn WHERE cn.patient_id = p.id AND cn.doctor_id = :doc2)
                    OR EXISTS (SELECT 1 FROM prescriptions pr WHERE pr.patient_id = p.id AND pr.doctor_id = :doc3)
                )';
        $params = [':doc1' => $doctorId, ':doc2' => $doctorId, ':doc3' => $doctorId];

        if ($search !== '') {
            $sql .= ' AND (u.full_name LIKE :q1 OR u.email LIKE :q2 OR p.blood_group LIKE :q3)';
            $like = '%' . $search . '%';
            $params[':q1'] = $like;
            $params[':q2'] = $like;
            $params[':q3'] = $like;
        }

        $sql .= ' ORDER BY u.full_name ASC';
        $stmt = $pdo->prepare($sql);
        $stmt->execute($params);
        return $stmt->fetchAll();
    }

    public static function isAuthorizedForDoctor(int $patientId, int $doctorId): bool
    {
        $pdo = getDB();
        $stmt = $pdo->prepare(
            'SELECT 1 FROM patients p
             WHERE p.id = :pid AND (
                 EXISTS (SELECT 1 FROM appointments a WHERE a.patient_id = p.id AND a.doctor_id = :doc1)
                 OR EXISTS (SELECT 1 FROM clinical_notes cn WHERE cn.patient_id = p.id AND cn.doctor_id = :doc2)
                 OR EXISTS (SELECT 1 FROM prescriptions pr WHERE pr.patient_id = p.id AND pr.doctor_id = :doc3)
             ) LIMIT 1'
        );
        $stmt->execute([
            ':pid'  => $patientId,
            ':doc1' => $doctorId,
            ':doc2' => $doctorId,
            ':doc3' => $doctorId,
        ]);
        return (bool) $stmt->fetchColumn();
    }

    public static function countAll(): int
    {
        return (int) getDB()->query('SELECT COUNT(*) FROM patients')->fetchColumn();
    }
}
