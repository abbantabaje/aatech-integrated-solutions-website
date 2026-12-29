<?php
declare(strict_types=1);

namespace App\Core;

/**
 * Authentication and role-based access control.
 */
final class Auth
{
    private static ?array $cachedUser = null;

    public static function id(): ?int
    {
        return isset($_SESSION['user_id']) ? (int) $_SESSION['user_id'] : null;
    }

    public static function check(): bool
    {
        return self::id() !== null;
    }

    public static function user(): ?array
    {
        if (!self::check()) {
            return null;
        }

        if (self::$cachedUser === null) {
            self::$cachedUser = Database::one(
                'SELECT id, name, email, role, is_active, last_login_at FROM users WHERE id = ? LIMIT 1',
                [self::id()]
            );
        }

        return self::$cachedUser;
    }

    public static function isAdmin(): bool
    {
        $user = self::user();
        return $user !== null && $user['role'] === 'admin';
    }

    public static function can(string $role): bool
    {
        $user = self::user();
        if ($user === null) {
            return false;
        }
        if ($user['role'] === 'admin') {
            return true;
        }
        return $user['role'] === $role;
    }

    /**
     * Attempt to authenticate a user. Returns true on success.
     */
    public static function attempt(string $email, string $password): bool
    {
        $user = Database::one('SELECT * FROM users WHERE email = ? LIMIT 1', [$email]);

        if ($user === null || (int) $user['is_active'] !== 1) {
            return false;
        }

        if (!password_verify($password, $user['password_hash'])) {
            return false;
        }

        // Transparently upgrade the hash if the algorithm/cost changed.
        if (password_needs_rehash($user['password_hash'], PASSWORD_DEFAULT)) {
            Database::update(
                'users',
                ['password_hash' => password_hash($password, PASSWORD_DEFAULT)],
                'id = :id',
                ['id' => $user['id']]
            );
        }

        self::login($user);
        return true;
    }

    public static function login(array $user): void
    {
        session_regenerate_id(true);
        $_SESSION['user_id']     = (int) $user['id'];
        $_SESSION['user_role']   = $user['role'];
        $_SESSION['_created']    = time();
        $_SESSION['_last_login'] = time();
        self::$cachedUser        = null;

        Database::update('users', ['last_login_at' => date('Y-m-d H:i:s')], 'id = :id', ['id' => $user['id']]);
    }

    public static function logout(): void
    {
        self::$cachedUser = null;
        $_SESSION = [];
        if (ini_get('session.use_cookies')) {
            $params = session_get_cookie_params();
            setcookie(session_name(), '', time() - 42000, $params['path'], $params['domain'], (bool) $params['secure'], (bool) $params['httponly']);
        }
        session_destroy();
    }

    /** Abort the request unless an authenticated user is present. */
    public static function requireLogin(): array
    {
        $user = self::user();
        if ($user === null) {
            $_SESSION['_intended'] = $_SERVER['REQUEST_URI'] ?? null;
            header('Location: ' . url('admin/login'));
            exit;
        }
        return $user;
    }

    /** Abort unless the current user is an administrator. */
    public static function requireAdmin(): array
    {
        $user = self::requireLogin();
        if ($user['role'] !== 'admin') {
            http_response_code(403);
            echo View::render('errors/403', ['adminLayout' => true]);
            exit;
        }
        return $user;
    }
}
