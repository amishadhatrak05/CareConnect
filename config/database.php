<?php
/**
 * CareConnect PDO Database Connection
 *
 * Uses environment variables from .env (MariaDB/MySQL) with strict PDO
 * prepared statement defaults and safe error logging.
 */

declare(strict_types=1);

require_once __DIR__ . DIRECTORY_SEPARATOR . 'app.php';

/**
 * Return a shared PDO instance for careconnect_db.
 *
 * @throws RuntimeException when database connection fails
 */
function getDB(): PDO
{
    static $pdo = null;

    if ($pdo instanceof PDO) {
        return $pdo;
    }

    $host = env('DB_HOST', '127.0.0.1');
    $port = env('DB_PORT', '3307');
    $name = env('DB_NAME', 'careconnect_db');
    $user = env('DB_USER', 'root');
    $pass = env('DB_PASS', '');

    $dsn = sprintf(
        'mysql:host=%s;port=%s;dbname=%s;charset=utf8mb4',
        $host,
        $port,
        $name
    );

    try {
        $pdo = new PDO($dsn, $user, $pass, [
            PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            PDO::ATTR_EMULATE_PREPARES   => false,
        ]);
    } catch (PDOException $ex) {
        // Log internal details without exposing DB credentials to the UI
        appLog('error', 'Database connection failed: ' . $ex->getMessage());
        throw new RuntimeException('Unable to connect to the database service.');
    }

    return $pdo;
}
