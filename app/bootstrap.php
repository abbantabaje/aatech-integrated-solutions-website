<?php
declare(strict_types=1);

/**
 * AATech Integrated Solutions Ltd - application bootstrap.
 * Loads configuration, registers an autoloader, configures error handling
 * and starts a secure session.
 */

define('BASE_PATH', dirname(__DIR__));

require BASE_PATH . '/app/config/config.php';
require BASE_PATH . '/app/core/helpers.php';

/* -------------------------------------------------------------------------
 | Autoloader (PSR-4 style, no external dependency required)
 * ---------------------------------------------------------------------- */
spl_autoload_register(static function (string $class): void {
    $prefix = 'App\\';
    if (!str_starts_with($class, $prefix)) {
        return;
    }

    $relative = substr($class, strlen($prefix));
    $relative = str_replace('\\', '/', $relative);

    $map = [
        'Core/'        => 'app/core/',
        'Controllers/' => 'app/controllers/',
        'Models/'      => 'app/models/',
    ];

    foreach ($map as $ns => $dir) {
        if (str_starts_with($relative, $ns)) {
            $file = BASE_PATH . '/' . $dir . substr($relative, strlen($ns)) . '.php';
            if (is_file($file)) {
                require $file;
                return;
            }
        }
    }
});

/* -------------------------------------------------------------------------
 | Error handling
 * ---------------------------------------------------------------------- */
error_reporting(E_ALL);
ini_set('display_errors', APP_DEBUG ? '1' : '0');
ini_set('log_errors', '1');
ini_set('error_log', BASE_PATH . '/storage/logs/php-error.log');

if (!is_dir(BASE_PATH . '/storage/logs')) {
    @mkdir(BASE_PATH . '/storage/logs', 0775, true);
}

set_exception_handler(static function (Throwable $e): void {
    $message = sprintf(
        "[%s] %s: %s in %s:%d\n%s\n",
        date('Y-m-d H:i:s'),
        get_class($e),
        $e->getMessage(),
        $e->getFile(),
        $e->getLine(),
        $e->getTraceAsString()
    );
    @file_put_contents(BASE_PATH . '/storage/logs/app.log', $message, FILE_APPEND);

    if (APP_DEBUG) {
        http_response_code(500);
        header('Content-Type: text/plain; charset=utf-8');
        echo $message;
    } else {
        http_response_code(500);
        require BASE_PATH . '/app/views/errors/500.php';
    }
});

/* -------------------------------------------------------------------------
 | Secure session
 * ---------------------------------------------------------------------- */
if (PHP_SAPI !== 'cli' && session_status() === PHP_SESSION_NONE) {
    $https = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off')
        || (($_SERVER['HTTP_X_FORWARDED_PROTO'] ?? '') === 'https');

    session_set_cookie_params([
        'lifetime' => SESSION_LIFETIME,
        'path'     => '/',
        'domain'   => '',
        'secure'   => $https,
        'httponly' => true,
        'samesite' => 'Lax',
    ]);
    session_name(SESSION_NAME);
    session_start();

    // Periodically regenerate the session id to reduce fixation risk.
    if (!isset($_SESSION['_created'])) {
        $_SESSION['_created'] = time();
    } elseif (time() - (int) $_SESSION['_created'] > 1800) {
        session_regenerate_id(true);
        $_SESSION['_created'] = time();
    }
}
