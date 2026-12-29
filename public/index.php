<?php
declare(strict_types=1);

/**
 * AATech Integrated Solutions Ltd - front controller.
 * All web requests are routed through this file.
 */

use App\Core\Router;

require dirname(__DIR__) . '/app/bootstrap.php';

// If the application has not been installed yet, point to the installer.
if (!is_file(BASE_PATH . '/.env')) {
    if (($_SERVER['REQUEST_URI'] ?? '/') !== '/install.php' && is_file(__DIR__ . '/install.php')) {
        header('Location: ' . rtrim(dirname($_SERVER['SCRIPT_NAME']), '/') . '/install.php');
        exit;
    }
}

$router = new Router();
$register = require BASE_PATH . '/app/routes.php';
$register($router);

$router->dispatch($_SERVER['REQUEST_METHOD'] ?? 'GET', $_SERVER['REQUEST_URI'] ?? '/');
