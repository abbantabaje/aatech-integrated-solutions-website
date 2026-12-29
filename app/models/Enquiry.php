<?php
declare(strict_types=1);

namespace App\Models;

use App\Core\Model;
use App\Core\Database;

final class Enquiry extends Model
{
    protected string $table = 'enquiries';

    public function paginate(?string $type = null, ?string $status = null, int $page = 1, int $perPage = 15): array
    {
        $where  = [];
        $params = [];
        if ($type !== null && $type !== '') {
            $where[] = 'type = :type';
            $params['type'] = $type;
        }
        if ($status !== null && $status !== '') {
            $where[] = 'status = :status';
            $params['status'] = $status;
        }
        $whereSql = $where ? 'WHERE ' . implode(' AND ', $where) : '';
        $offset   = max(0, ($page - 1) * $perPage);

        $total = (int) Database::scalar("SELECT COUNT(*) FROM enquiries $whereSql", $params);
        $rows  = Database::all(
            "SELECT e.*, s.title AS service_title
             FROM enquiries e LEFT JOIN services s ON s.id = e.service_id
             $whereSql ORDER BY e.created_at DESC LIMIT $perPage OFFSET $offset",
            $params
        );
        return ['items' => $rows, 'total' => $total, 'page' => $page, 'pages' => (int) ceil($total / $perPage)];
    }

    public function counts(): array
    {
        return [
            'total'       => (int) Database::scalar('SELECT COUNT(*) FROM enquiries'),
            'new'         => (int) Database::scalar("SELECT COUNT(*) FROM enquiries WHERE status = 'new'"),
            'quotations'  => (int) Database::scalar("SELECT COUNT(*) FROM enquiries WHERE type = 'quotation'"),
        ];
    }

    public function recent(int $limit = 5): array
    {
        $limit = max(1, $limit);
        return Database::all("SELECT * FROM enquiries ORDER BY created_at DESC LIMIT $limit");
    }
}
