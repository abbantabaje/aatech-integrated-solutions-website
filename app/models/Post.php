<?php
declare(strict_types=1);

namespace App\Models;

use App\Core\Model;
use App\Core\Database;

final class Post extends Model
{
    protected string $table = 'posts';

    public function paginate(int $page = 1, int $perPage = 6, ?string $category = null): array
    {
        $where  = ["p.status = 'published'"];
        $params = [];
        if ($category) {
            $where[] = 'c.slug = :category';
            $params['category'] = $category;
        }
        $whereSql = implode(' AND ', $where);
        $offset   = max(0, ($page - 1) * $perPage);

        $total = (int) Database::scalar(
            "SELECT COUNT(*) FROM posts p LEFT JOIN categories c ON c.id = p.category_id WHERE $whereSql",
            $params
        );
        $rows = Database::all(
            "SELECT p.*, c.name AS category_name, c.slug AS category_slug
             FROM posts p LEFT JOIN categories c ON c.id = p.category_id
             WHERE $whereSql
             ORDER BY p.published_at DESC, p.created_at DESC
             LIMIT $perPage OFFSET $offset",
            $params
        );

        return ['items' => $rows, 'total' => $total, 'page' => $page, 'pages' => (int) ceil($total / $perPage)];
    }

    public function bySlug(string $slug): ?array
    {
        return Database::one(
            "SELECT p.*, c.name AS category_name, c.slug AS category_slug
             FROM posts p LEFT JOIN categories c ON c.id = p.category_id
             WHERE p.slug = ? LIMIT 1",
            [$slug]
        );
    }

    public function recent(int $limit = 3): array
    {
        $limit = max(1, $limit);
        return Database::all("SELECT * FROM posts WHERE status = 'published' ORDER BY published_at DESC LIMIT $limit");
    }

    public function adminList(int $page = 1, int $perPage = 15): array
    {
        $offset = max(0, ($page - 1) * $perPage);
        $total  = (int) Database::scalar('SELECT COUNT(*) FROM posts');
        $rows   = Database::all(
            "SELECT p.*, c.name AS category_name FROM posts p
             LEFT JOIN categories c ON c.id = p.category_id
             ORDER BY p.updated_at DESC LIMIT $perPage OFFSET $offset"
        );
        return ['items' => $rows, 'total' => $total, 'page' => $page, 'pages' => (int) ceil($total / $perPage)];
    }
}
