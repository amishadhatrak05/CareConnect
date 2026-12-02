<?php
/**
 * User Model
 *
 * Manages authentication accounts and transactional profile creation.
 */

declare(strict_types=1);

require_once BASE_PATH . DIRECTORY_SEPARATOR . 'config' . DIRECTORY_SEPARATOR . 'database.php';
require_once __DIR__ . DIRECTORY_SEPARATOR . 'SystemLog.php';

class User
{
    /**
     * Look up an account by email along with its linked patient_id or doctor_id.
     */
    public static function findByEmail(string $email): ?array
    {
        $pdo = getDB();
        $stmt = $pdo->prepare(
            'SELECT u.*, p.id AS patient_id, d.id AS doctor_id
             FROM users u
             LEFT JOIN patients p ON p.user_id = u.id
             LEFT JOIN doctors d ON d.user_id = u.id
             WHERE u.email = :email
             LIMIT 1'
        );
        $stmt->execute([':email' => strtolower(trim($email))]);
        $row = $stmt->fetch();
        return $row ?: null;
    }

    public static function findById(int $id): ?array
    {
        $pdo = getDB();
        $stmt = $pdo->prepare(
            'SELECT u.id, u.full_name, u.email, u.role, u.is_active, u.created_at,
                    p.id AS patient_id, d.id AS doctor_id
             FROM users u
             LEFT JOIN patients p ON p.user_id = u.id
             LEFT JOIN doctors d ON d.user_id = u.id
             WHERE u.id = :id
             LIMIT 1'
        );
        $stmt->execute([':id' => $id]);
        $row = $stmt->fetch();
        return $row ?: null;
    }

    public static function emailExists(string $email): bool
    {
        $pdo = getDB();
        $stmt = $pdo->prepare('SELECT 1 FROM users WHERE email = :email LIMIT 1');
        $stmt->execute([':email' => strtolower(trim($email))]);
        return (bool) $stmt->fetchColumn();
    }

    /**
     * Create a new user account and its role-specific profile inside one DB transaction.
     *
     * @throws Throwable on failure (rolls back cleanly)
     */
    public static function register(
        string $fullName,
        string $email,
        string $plainPassword,
        string $role,
        array $extra = []
    ): int {
        $pdo = getDB();
        $normalizedEmail = strtolower(trim($email));
        $passwordHash = password_hash($plainPassword, PASSWORD_BCRYPT);

        $pdo->beginTransaction();
        try {
            $stmt = $pdo->prepare(
                'INSERT INTO users (full_name, email, password_hash, role, is_active)
                 VALUES (:full_name, :email, :password_hash, :role, 1)'
            );
            $stmt->execute([
                ':full_name'     => trim($fullName),
                ':email'         => $normalizedEmail,
                ':password_hash' => $passwordHash,
                ':role'          => $role,
            ]);
            $userId = (int) $pdo->lastInsertId();

            if ($role === 'patient') {
                $pStmt = $pdo->prepare(
                    'INSERT INTO patients (user_id, phone, blood_group, gender, date_of_birth)
                     VALUES (:user_id, :phone, :blood_group, :gender, :dob)'
                );
                $pStmt->execute([
                    ':user_id'     => $userId,
                    ':phone'       => $extra['phone'] ?? null,
                    ':blood_group' => $extra['blood_group'] ?? null,
                    ':gender'      => $extra['gender'] ?? null,
                    ':dob'         => $extra['date_of_birth'] ?? null,
                ]);
            } elseif ($role === 'doctor') {
                $license = trim((string) ($extra['license_number'] ?? ''));
                if ($license === '') {
                    $license = 'MED-' . strtoupper(substr(bin2hex(random_bytes(3)), 0, 6)) . '-' . $userId;
                }
                $dStmt = $pdo->prepare(
                    'INSERT INTO doctors (user_id, specialty, license_number, phone, room_number, experience_years, status, bio)
                     VALUES (:user_id, :specialty, :license_number, :phone, :room_number, :experience_years, :status, :bio)'
                );
                $dStmt->execute([
                    ':user_id'          => $userId,
                    ':specialty'        => trim((string) ($extra['specialty'] ?? 'General Medicine')) ?: 'General Medicine',
                    ':license_number'   => $license,
                    ':phone'            => $extra['phone'] ?? null,
                    ':room_number'      => trim((string) ($extra['room_number'] ?? 'Room 101')) ?: 'Room 101',
                    ':experience_years' => (int) ($extra['experience_years'] ?? 1),
                    ':status'           => $extra['status'] ?? 'active',
                    ':bio'              => $extra['bio'] ?? null,
                ]);
            }

            $logStmt = $pdo->prepare(
                'INSERT INTO system_logs (user_id, level, action, message, ip_address)
                 VALUES (:user_id, :level, :action, :message, :ip_address)'
            );
            $logStmt->execute([
                ':user_id'    => $userId,
                ':level'      => 'info',
                ':action'     => 'USER_REGISTERED',
                ':message'    => sprintf('New %s account created for %s.', $role, $normalizedEmail),
                ':ip_address' => substr((string) ($_SERVER['REMOTE_ADDR'] ?? '127.0.0.1'), 0, 45),
            ]);

            $pdo->commit();
            return $userId;
        } catch (Throwable $ex) {
            if ($pdo->inTransaction()) {
                $pdo->rollBack();
            }
            throw $ex;
        }
    }
}
