<?php
declare(strict_types=1);

namespace App\Core;

/**
 * Base controller with rendering, redirect and validation helpers.
 */
abstract class Controller
{
    protected function view(string $template, array $data = [], ?string $layout = 'layouts/app'): void
    {
        echo View::render($template, $data, $layout);
    }

    protected function redirect(string $path): never
    {
        header('Location: ' . (preg_match('#^https?://#i', $path) ? $path : url($path)));
        exit;
    }

    protected function back(): never
    {
        $referer = $_SERVER['HTTP_REFERER'] ?? url('/');
        header('Location: ' . $referer);
        exit;
    }

    protected function json(mixed $data, int $status = 200): never
    {
        http_response_code($status);
        header('Content-Type: application/json; charset=utf-8');
        echo json_encode($data, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE);
        exit;
    }

    /** Get a request value from POST or GET. */
    protected function input(string $key, mixed $default = ''): mixed
    {
        $value = $_POST[$key] ?? $_GET[$key] ?? $default;
        return is_string($value) ? trim($value) : $value;
    }

    protected function intInput(string $key, int $default = 0): int
    {
        return (int) ($_POST[$key] ?? $_GET[$key] ?? $default);
    }

    protected function checkbox(string $key): int
    {
        return isset($_POST[$key]) && $_POST[$key] ? 1 : 0;
    }

    /** Require a valid CSRF token on mutating requests, or abort. */
    protected function requireCsrf(): void
    {
        $token = $_POST['_token'] ?? ($_SERVER['HTTP_X_CSRF_TOKEN'] ?? null);
        if (!Csrf::verify(is_string($token) ? $token : null)) {
            http_response_code(419);
            echo View::render('errors/419');
            exit;
        }
    }

    /** Validate input against rules; returns [errors[], data[]]. */
    protected function validate(array $input, array $rules): array
    {
        return Validator::make($input, $rules);
    }

    /** Store old input and errors in the session, then go back. */
    protected function failWith(array $errors, array $old, string $fallback): never
    {
        $_SESSION['_old']    = $old;
        $_SESSION['_errors'] = $errors;
        flash('error', 'Please correct the highlighted fields and try again.');
        $referer = $_SERVER['HTTP_REFERER'] ?? url($fallback);
        header('Location: ' . $referer);
        exit;
    }
}
