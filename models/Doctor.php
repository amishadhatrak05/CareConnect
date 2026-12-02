<?php
/**
 * Doctor Model
 */

declare(strict_types=1);

require_once BASE_PATH . DIRECTORY_SEPARATOR . 'config' . DIRECTORY_SEPARATOR . 'database.php';

class Doctor
{
    public static function allActive(): array
    {
        $pdo = getDB();
        $stmt = $pdo->query(
            'SELECT d.*, u.full_name, u.email
             FROM doctors d
             INNER JOIN users u ON u.id = d.user_id
             WHERE d.status = "active" AND u.is_active = 1
             ORDER BY u.full_name ASC'
        );
        return $stmt->fetchAll();
    }

    public static function all(?string $status = null, string $search = '', string $specialty = ''): array
    {
        $pdo = getDB();
        $sql = 'SELECT d.*, u.full_name, u.email, u.is_active
                FROM doctors d
                INNER JOIN users u ON u.id = d.user_id
                WHERE 1=1';
        $params = [];

        if ($status !== null && in_array($status, ['active', 'on-leave', 'inactive'], true)) {
            $sql .= ' AND d.status = :status';
            $params[':status'] = $status;
        }
        if ($specialty !== '') {
            $sql .= ' AND d.specialty = :specialty';
            $params[':specialty'] = $specialty;
        }
        if ($search !== '') {
            $sql .= ' AND (u.full_name LIKE :q1 OR u.email LIKE :q2 OR d.specialty LIKE :q3 OR d.license_number LIKE :q4)';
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

    public static function findById(int $doctorId): ?array
    {
        $pdo = getDB();
        $stmt = $pdo->prepare(
            'SELECT d.*, u.full_name, u.email, u.is_active
             FROM doctors d
             INNER JOIN users u ON u.id = d.user_id
             WHERE d.id = :id
             LIMIT 1'
        );
        $stmt->execute([':id' => $doctorId]);
        $row = $stmt->fetch();
        return $row ?: null;
    }

    public static function findByUserId(int $userId): ?array
    {
        $pdo = getDB();
        $stmt = $pdo->prepare(
            'SELECT d.*, u.full_name, u.email
             FROM doctors d
             INNER JOIN users u ON u.id = d.user_id
             WHERE d.user_id = :user_id
             LIMIT 1'
        );
        $stmt->execute([':user_id' => $userId]);
        $row = $stmt->fetch();
        return $row ?: null;
    }

    public static function specialties(): array
    {
        $pdo = getDB();
        return $pdo->query('SELECT DISTINCT specialty FROM doctors ORDER BY specialty ASC')->fetchAll(PDO::FETCH_COLUMN);
    }

    public static function updateStatus(int $doctorId, string $status): bool
    {
        if (!in_array($status, ['active', 'on-leave', 'inactive'], true)) {
            return false;
        }
        $pdo = getDB();
        $stmt = $pdo->prepare('UPDATE doctors SET status = :status WHERE id = :id');
        return $stmt->execute([':status' => $status, ':id' => $doctorId]);
    }

    public static function updateProfile(int $doctorId, int $userId, array $data): void
    {
        $pdo = getDB();
        $pdo->beginTransaction();
        try {
            $uStmt = $pdo->prepare('UPDATE users SET full_name = :full_name WHERE id = :user_id');
            $uStmt->execute([
                ':full_name' => $data['full_name'],
                ':user_id'   => $userId,
            ]);

            $dStmt = $pdo->prepare(
                'UPDATE doctors
                 SET specialty = :specialty,
                     phone = :phone,
                     room_number = :room_number,
                     experience_years = :experience_years,
                     bio = :bio
                 WHERE id = :doctor_id AND user_id = :user_id'
            );
            $dStmt->execute([
                ':specialty'        => $data['specialty'],
                ':phone'            => $data['phone'],
                ':room_number'      => $data['room_number'],
                ':experience_years' => (int) $data['experience_years'],
                ':bio'              => $data['bio'],
                ':doctor_id'        => $doctorId,
                ':user_id'          => $userId,
            ]);

            $pdo->commit();
        } catch (Throwable $ex) {
            if ($pdo->inTransaction()) {
                $pdo->rollBack();
            }
            throw $ex;
        }
    }

    public static function countAll(): int
    {
        return (int) getDB()->query('SELECT COUNT(*) FROM doctors')->fetchColumn();
    }

    public static function countByStatus(): array
    {
        $rows = getDB()->query('SELECT status, COUNT(*) AS total FROM doctors GROUP BY status')->fetchAll();
        $out = ['active' => 0, 'on-leave' => 0, 'inactive' => 0];
        foreach ($rows as $r) {
            $out[$r['status']] = (int) $r['total'];
        }
        return $out;
    }
}
