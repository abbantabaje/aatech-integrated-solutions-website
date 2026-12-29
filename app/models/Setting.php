<?php
declare(strict_types=1);

namespace App\Models;

use App\Core\Database;

final class Setting
{
    public static function get(string $key, mixed $default = null): mixed
    {
        $value = Database::scalar('SELECT `value` FROM settings WHERE `key` = ? LIMIT 1', [$key]);
        return ($value === null || $value === '') ? $default : $value;
    }

    public static function set(string $key, ?string $value): void
    {
        Database::query(
            'INSERT INTO settings (`key`, `value`) VALUES (?, ?) ON DUPLICATE KEY UPDATE `value` = VALUES(`value`)',
            [$key, $value]
        );
    }

    /** Save many settings at once. */
    public static function setMany(array $values): void
    {
        foreach ($values as $key => $value) {
            self::set($key, $value === null ? null : (string) $value);
        }
    }

    public static function all(): array
    {
        $rows = [];
        foreach (Database::all('SELECT `key`, `value` FROM settings') as $row) {
            $rows[$row['key']] = $row['value'];
        }
        return $rows;
    }
}
