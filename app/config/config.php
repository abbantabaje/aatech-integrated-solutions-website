<?php
declare(strict_types=1);

/**
 * AATech Integrated Solutions Ltd
 * Application configuration and lightweight .env loader.
 *
 * No secrets are stored here. All environment-specific values live in ".env".
 */

if (!defined('BASE_PATH')) {
    define('BASE_PATH', dirname(__DIR__, 2));
}

/**
 * Parse a simple KEY=VALUE .env file into the environment.
 */
function aatech_load_env(string $path): void
{
    if (!is_file($path) || !is_readable($path)) {
        return;
    }

    $lines = file($path, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);
    if ($lines === false) {
        return;
    }

    foreach ($lines as $line) {
        $line = trim($line);
        if ($line === '' || str_starts_with($line, '#')) {
            continue;
        }
        if (!str_contains($line, '=')) {
            continue;
        }

        [$key, $value] = explode('=', $line, 2);
        $key   = trim($key);
        $value = trim($value);

        // Strip surrounding single or double quotes.
        $len = strlen($value);
        if ($len >= 2
            && (($value[0] === '"' && $value[$len - 1] === '"')
                || ($value[0] === "'" && $value[$len - 1] === "'"))) {
            $value = substr($value, 1, -1);
        }

        $_ENV[$key] = $value;
        putenv($key . '=' . $value);
    }
}

aatech_load_env(BASE_PATH . '/.env');

/**
 * Read an environment value with a fallback.
 */
function env(string $key, mixed $default = null): mixed
{
    $value = $_ENV[$key] ?? getenv($key);
    if ($value === false || $value === null || $value === '') {
        return $default;
    }
    return $value;
}

/**
 * Read a boolean environment value.
 */
function env_bool(string $key, bool $default = false): bool
{
    $value = env($key, null);
    if ($value === null) {
        return $default;
    }
    return in_array(strtolower((string) $value), ['1', 'true', 'yes', 'on'], true);
}

/* -------------------------------------------------------------------------
 | Application constants
 * ---------------------------------------------------------------------- */
define('APP_NAME',     (string) env('APP_NAME', 'AATech Integrated Solutions Ltd'));
define('APP_ENV',      (string) env('APP_ENV', 'production'));
define('APP_DEBUG',    env_bool('APP_DEBUG', false));
define('APP_URL',      rtrim((string) env('APP_URL', 'http://localhost:8000'), '/'));
define('APP_TIMEZONE', (string) env('APP_TIMEZONE', 'Africa/Lagos'));
define('APP_KEY',      (string) env('APP_KEY', ''));

/* -------------------------------------------------------------------------
 | Database constants
 * ---------------------------------------------------------------------- */
define('DB_HOST', (string) env('DB_HOST', '127.0.0.1'));
define('DB_PORT', (string) env('DB_PORT', '3306'));
define('DB_NAME', (string) env('DB_NAME', 'aatech_website'));
define('DB_USER', (string) env('DB_USER', 'root'));
define('DB_PASS', (string) env('DB_PASS', ''));

/* -------------------------------------------------------------------------
 | Session
 * ---------------------------------------------------------------------- */
define('SESSION_NAME',     (string) env('SESSION_NAME', 'aatech_sess'));
define('SESSION_LIFETIME', (int) env('SESSION_LIFETIME', 0));

/* -------------------------------------------------------------------------
 | Mail
 * ---------------------------------------------------------------------- */
define('MAIL_FROM',      (string) env('MAIL_FROM', 'no-reply@localhost'));
define('MAIL_FROM_NAME', (string) env('MAIL_FROM_NAME', APP_NAME));
define('MAIL_TRANSPORT', (string) env('MAIL_TRANSPORT', 'mail'));
define('SMTP_HOST',      (string) env('SMTP_HOST', ''));
define('SMTP_PORT',      (int) env('SMTP_PORT', 587));
define('SMTP_USER',      (string) env('SMTP_USER', ''));
define('SMTP_PASS',      (string) env('SMTP_PASS', ''));
define('SMTP_SECURE',    (string) env('SMTP_SECURE', 'tls'));

/* -------------------------------------------------------------------------
 | Uploads
 * ---------------------------------------------------------------------- */
define('UPLOAD_MAX_MB', (int) env('UPLOAD_MAX_MB', 8));
define('UPLOAD_PATH',   BASE_PATH . '/public/uploads');
define('UPLOAD_URL',    APP_URL . '/uploads');

date_default_timezone_set(APP_TIMEZONE);
