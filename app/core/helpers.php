<?php
declare(strict_types=1);

use App\Core\Database;
use App\Core\Auth;

/**
 * AATech Integrated Solutions Ltd - global helper functions.
 */

if (!function_exists('e')) {
    /** Escape a value for safe HTML output. */
    function e(mixed $value): string
    {
        return htmlspecialchars((string) $value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
    }
}

if (!function_exists('url')) {
    /** Build an absolute application URL. */
    function url(string $path = ''): string
    {
        $path = ltrim($path, '/');
        return APP_URL . ($path === '' ? '' : '/' . $path);
    }
}

if (!function_exists('asset')) {
    /** Build an asset URL inside /public. */
    function asset(string $path): string
    {
        return APP_URL . '/' . ltrim($path, '/');
    }
}

if (!function_exists('upload_url')) {
    /** Build a URL for a stored upload path (relative to /public/uploads). */
    function upload_url(?string $relative): string
    {
        if (!$relative) {
            return '';
        }
        if (preg_match('#^https?://#i', $relative)) {
            return $relative;
        }
        return APP_URL . '/uploads/' . ltrim($relative, '/');
    }
}

if (!function_exists('slugify')) {
    /** Convert a string into a URL-safe slug. */
    function slugify(string $text): string
    {
        $text = trim($text);
        if (function_exists('iconv')) {
            $converted = @iconv('UTF-8', 'ASCII//TRANSLIT//IGNORE', $text);
            if ($converted !== false) {
                $text = $converted;
            }
        }
        $text = strtolower($text);
        $text = preg_replace('/[^a-z0-9]+/', '-', $text) ?? '';
        return trim($text, '-') ?: 'item';
    }
}

if (!function_exists('excerpt')) {
    /** Create a plain-text excerpt from HTML content. */
    function excerpt(?string $html, int $length = 160): string
    {
        $text = trim(preg_replace('/\s+/', ' ', strip_tags((string) $html)) ?? '');
        if (mb_strlen($text) <= $length) {
            return $text;
        }
        return rtrim(mb_substr($text, 0, $length - 1)) . '…';
    }
}

if (!function_exists('setting')) {
    /** Read a value from the settings table (cached per request). */
    function setting(string $key, mixed $default = null): mixed
    {
        static $cache = null;
        if ($cache === null) {
            $cache = [];
            try {
                foreach (Database::all('SELECT `key`, `value` FROM settings') as $row) {
                    $cache[$row['key']] = $row['value'];
                }
            } catch (Throwable $e) {
                $cache = [];
            }
        }
        $value = $cache[$key] ?? null;
        return ($value === null || $value === '') ? $default : $value;
    }
}

if (!function_exists('format_date')) {
    function format_date(?string $date, string $format = 'd M Y'): string
    {
        if (!$date) {
            return '';
        }
        $ts = strtotime($date);
        return $ts ? date($format, $ts) : '';
    }
}

if (!function_exists('csrf_token')) {
    function csrf_token(): string
    {
        return App\Core\Csrf::token();
    }
}

if (!function_exists('csrf_field')) {
    function csrf_field(): string
    {
        return App\Core\Csrf::field();
    }
}

if (!function_exists('old')) {
    /** Get a previously submitted form value. */
    function old(string $key, mixed $default = ''): mixed
    {
        $old = $_SESSION['_old'] ?? [];
        return $old[$key] ?? $default;
    }
}

if (!function_exists('flash')) {
    /** Set a one-time flash message. */
    function flash(string $type, string $message): void
    {
        $_SESSION['_flash'][] = ['type' => $type, 'message' => $message];
    }
}

if (!function_exists('flashes')) {
    /** Retrieve and clear flash messages. */
    function flashes(): array
    {
        $messages = $_SESSION['_flash'] ?? [];
        unset($_SESSION['_flash']);
        return $messages;
    }
}

if (!function_exists('errors')) {
    /** Retrieve and clear validation errors stored during a redirect. */
    function errors(): array
    {
        return App\Core\Validator::errorsBag();
    }
}

if (!function_exists('field_error')) {
    /** Render a Bootstrap invalid-feedback block for a field. */
    function field_error(array $errors, string $field, string $class = 'invalid-feedback d-block'): string
    {
        if (empty($errors[$field])) {
            return '';
        }
        return '<div class="' . $class . '">' . e($errors[$field]) . '</div>';
    }
}

if (!function_exists('old_or_setting')) {
    function old_or_setting(string $oldKey, string $settingKey, string $default = ''): string
    {
        $value = old($oldKey, null);
        if ($value !== null) {
            return (string) $value;
        }
        return (string) setting($settingKey, $default);
    }
}

if (!function_exists('current_user')) {
    function current_user(): ?array
    {
        return Auth::user();
    }
}

if (!function_exists('is_active_path')) {
    /** Returns 'active' when the current path matches (used in nav). */
    function is_active_path(string $path, string $class = 'active'): string
    {
        $current = trim(parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH) ?? '/', '/');
        $path    = trim($path, '/');
        if ($path === '') {
            return $current === '' ? $class : '';
        }
        return ($current === $path || str_starts_with($current, $path . '/')) ? $class : '';
    }
}

if (!function_exists('company_whatsapp_link')) {
    /** Build a WhatsApp click-to-chat link from the configured phone number. */
    function company_whatsapp_link(string $message = ''): string
    {
        $phone = preg_replace('/\D+/', '', (string) setting('company_phone', '+2348101014911')) ?? '';
        $base  = 'https://wa.me/' . $phone;
        return $message !== '' ? $base . '?text=' . rawurlencode($message) : $base;
    }
}
