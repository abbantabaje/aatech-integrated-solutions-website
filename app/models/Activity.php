<?php
declare(strict_types=1);

namespace App\Models;

use App\Core\Database;

final class Activity
{
    public static function log(string $action, ?string $entityType = null, ?int $entityId = null, ?string $description = null): void
    {
        try {
            Database::insert('activity_log', [
                'user_id'     => \App\Core\Auth::id(),
                'action'      => $action,
                'entity_type' => $entityType,
                'entity_id'   => $entityId,
                'description' => $description,
                'ip_address'  => $_SERVER['REMOTE_ADDR'] ?? null,
            ]);
        } catch (\Throwable $e) {
            // Never let logging break a request.
        }
    }

    public static function recent(int $limit = 8): array
    {
        $limit = max(1, $limit);
        return Database::all(
            "SELECT a.*, u.name AS user_name
             FROM activity_log a LEFT JOIN users u ON u.id = a.user_id
             ORDER BY a.created_at DESC LIMIT $limit"
        );
    }
}
