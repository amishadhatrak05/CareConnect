<?php
/**
 * CareConnect Application Configuration & Core Helpers
 *
 * Loads environment variables from .env, sets error reporting,
 * provides URL/redirect helpers, and exposes safe HTML escaping.
 */

declare(strict_types=1);

define('BASE_PATH', dirname(__DIR__));
define('PUBLIC_PATH', BASE_PATH . DIRECTORY_SEPARATOR . 'public');
define('VIEW_PATH', BASE_PATH . DIRECTORY_SEPARATOR . 'views');
define('STORAGE_PATH', BASE_PATH . DIRECTORY_SEPARATOR . 'storage');

/**
 * Load key=value pairs from a .env file into $_ENV without overwriting
 * existing server environment variables.
 */
function loadEnv(string $envFile): void
{
    if (!is_file($envFile) || !is_readable($envFile)) {
        return;
    }

    $lines = file($envFile, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);
    if ($lines === false) {
        return;
    }

    foreach ($lines as $line) {
        $trimmed = trim($line);
        if ($trimmed === '' || strpos($trimmed, '#') === 0) {
            continue;
        }

        $separatorPos = strpos($trimmed, '=');
        if ($separatorPos === false) {
            continue;
        }

        $key = trim(substr($trimmed, 0, $separatorPos));
        $value = trim(substr($trimmed, $separatorPos + 1));

        // Strip matching surrounding quotes if present
        if (
            strlen($value) >= 2 &&
            (($value[0] === '"' && $value[strlen($value) - 1] === '"') ||
             ($value[0] === "'" && $value[strlen($value) - 1] === "'"))
        ) {
            $value = substr($value, 1, -1);
        }

        if ($key !== '' && !array_key_exists($key, $_ENV)) {
            $_ENV[$key] = $value;
        }
    }
}

loadEnv(BASE_PATH . DIRECTORY_SEPARATOR . '.env');

/**
 * Retrieve an environment variable with an optional fallback value.
 */
function env(string $key, ?string $default = null): ?string
{
    if (array_key_exists($key, $_ENV)) {
        return (string) $_ENV[$key];
    }

    $serverVal = getenv($key);
    if ($serverVal !== false) {
        return (string) $serverVal;
    }

    return $default;
}

date_default_timezone_set('Asia/Kolkata');

$isDebug = strtolower((string) env('APP_DEBUG', 'false')) === 'true';
ini_set('display_errors', $isDebug ? '1' : '0');
ini_set('log_errors', '1');
ini_set('error_log', STORAGE_PATH . DIRECTORY_SEPARATOR . 'logs' . DIRECTORY_SEPARATOR . 'app.log');
error_reporting($isDebug ? E_ALL : E_ALL & ~E_DEPRECATED & ~E_STRICT);

/**
 * Escape output for safe HTML rendering (prevents XSS).
 */
function e($value): string
{
    return htmlspecialchars((string) ($value ?? ''), ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

/**
 * Compute the dynamic base URI prefix so links work both on PHP's built-in
 * server (root "/") and inside an Apache subfolder (e.g. "/CareConnect/public").
 */
function basePath(): string
{
    $scriptName = str_replace('\\', '/', $_SERVER['SCRIPT_NAME'] ?? '');
    $dir = str_replace('\\', '/', dirname($scriptName));
    $dir = rtrim($dir, '/');
    return ($dir === '' || $dir === '.') ? '' : $dir;
}

/**
 * Build an application URL relative to the public web root.
 */
function url(string $path = ''): string
{
    $cleanPath = '/' . ltrim($path, '/');
    if ($cleanPath === '/') {
        return basePath() === '' ? '/' : basePath() . '/';
    }
    return basePath() . $cleanPath;
}

/**
 * Redirect the browser to an application route and stop execution.
 */
function redirect(string $path): void
{
    header('Location: ' . url($path));
    exit;
}

/**
 * Write a structured message to storage/logs/app.log without exposing secrets.
 */
function appLog(string $level, string $message): void
{
    $logDir = STORAGE_PATH . DIRECTORY_SEPARATOR . 'logs';
    if (!is_dir($logDir)) {
        @mkdir($logDir, 0750, true);
    }

    $line = sprintf(
        "[%s] [%s] %s%s",
        date('Y-m-d H:i:s'),
        strtoupper($level),
        $message,
        PHP_EOL
    );
    @file_put_contents($logDir . DIRECTORY_SEPARATOR . 'app.log', $line, FILE_APPEND | LOCK_EX);
}
