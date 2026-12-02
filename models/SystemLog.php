<?php
/**
 * SystemLog Model
 *
 * Writes and queries security & administrative audit events in `system_logs`.
 */

declare(strict_types=1);

require_once BASE_PATH . DIRECTORY_SEPARATOR . 'config' . DIRECTORY_SEPARATOR . 'database.php';

class SystemLog
{
    /**
     * Persist an audit entry without interrupting primary request flow if DB is unavailable.
     */
    public static function record(
        ?int $userId,
        string $level,
        string $action,
        string $message,
        ?string $ipAddress = null
    ): void {
        $allowedLevels = ['info', 'warning', 'error'];
        $normalizedLevel = in_array($level, $allowedLevels, true) ? $level : 'info';
        $ip = $ipAddress ?? ($_SERVER['REMOTE_ADDR'] ?? '127.0.0.1');

        try {
            $pdo = getDB();
            $stmt = $pdo->prepare(
                'INSERT INTO system_logs (user_id, level, action, message, ip_address)
                 VALUES (:user_id, :level, :action, :message, :ip_address)'
            );
            $stmt->execute([
                ':user_id'    => $userId,
                ':level'      => $normalizedLevel,
                ':action'     => substr($action, 0, 100),
                ':message'    => $message,
                ':ip_address' => substr((string) $ip, 0, 45),
            ]);
        } catch (Throwable $ex) {
            appLog('error', 'Audit log write failed: ' . $ex->getMessage());
        }
    }

    /**
     * Fetch recent audit logs with optional level filter and keyword search.
     */
    public static function all(?string $level = null, string $search = '', int $limit = 150): array
    {
        $pdo = getDB();
        $sql = 'SELECT sl.*, u.full_name, u.email, u.role
                FROM system_logs sl
                LEFT JOIN users u ON u.id = sl.user_id
                WHERE 1=1';
        $params = [];

        if ($level !== null && in_array($level, ['info', 'warning', 'error'], true)) {
            $sql .= ' AND sl.level = :level';
            $params[':level'] = $level;
        }

        if ($search !== '') {
            $sql .= ' AND (sl.action LIKE :q1 OR sl.message LIKE :q2 OR u.email LIKE :q3)';
            $like = '%' . $search . '%';
            $params[':q1'] = $like;
            $params[':q2'] = $like;
            $params[':q3'] = $like;
        }

        $sql .= ' ORDER BY sl.created_at DESC, sl.id DESC LIMIT ' . max(1, min(500, $limit));

        $stmt = $pdo->prepare($sql);
        $stmt->execute($params);
        return $stmt->fetchAll();
    }

    /**
     * Count logs grouped by level for Admin statistics.
     */
    public static function countByLevel(): array
    {
        $pdo = getDB();
        $rows = $pdo->query('SELECT level, COUNT(*) AS total FROM system_logs GROUP BY level')->fetchAll();
        $counts = ['info' => 0, 'warning' => 0, 'error' => 0];
        foreach ($rows as $row) {
            $counts[$row['level']] = (int) $row['total'];
        }
        return $counts;
    }
}
