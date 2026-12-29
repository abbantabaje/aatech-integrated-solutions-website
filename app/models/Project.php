<?php
declare(strict_types=1);

namespace App\Models;

use App\Core\Model;
use App\Core\Database;

final class Project extends Model
{
    protected string $table = 'projects';

    /** Paginated published projects with optional filters. */
    public function paginate(array $filters = [], int $page = 1, int $perPage = 9): array
    {
        $where  = ["p.status = 'published'"];
        $params = [];

        if (!empty($filters['category'])) {
            $where[] = 'c.slug = :category';
            $params['category'] = $filters['category'];
        }
        if (!empty($filters['search'])) {
            $where[] = '(p.title LIKE :search OR p.short_description LIKE :search OR p.technologies LIKE :search)';
            $params['search'] = '%' . $filters['search'] . '%';
        }

        $whereSql = implode(' AND ', $where);
        $offset   = max(0, ($page - 1) * $perPage);

        $total = (int) Database::scalar(
            "SELECT COUNT(*) FROM projects p LEFT JOIN categories c ON c.id = p.category_id WHERE $whereSql",
            $params
        );

        $rows = Database::all(
            "SELECT p.*, c.name AS category_name, c.slug AS category_slug,
                    (SELECT file_path FROM project_images pi WHERE pi.project_id = p.id ORDER BY sort_order, id LIMIT 1) AS cover_image
             FROM projects p
             LEFT JOIN categories c ON c.id = p.category_id
             WHERE $whereSql
             ORDER BY p.is_featured DESC, (p.completion_date IS NULL), p.completion_date DESC, p.created_at DESC
             LIMIT $perPage OFFSET $offset",
            $params
        );

        return [
            'items'    => $rows,
            'total'    => $total,
            'page'     => $page,
            'per_page' => $perPage,
            'pages'    => (int) ceil($total / $perPage),
        ];
    }

    public function featured(int $limit = 3): array
    {
        $limit = max(1, $limit);
        return Database::all(
            "SELECT p.*, c.name AS category_name, c.slug AS category_slug,
                    (SELECT file_path FROM project_images pi WHERE pi.project_id = p.id ORDER BY sort_order, id LIMIT 1) AS cover_image
             FROM projects p
             LEFT JOIN categories c ON c.id = p.category_id
             WHERE p.status = 'published'
             ORDER BY p.is_featured DESC, p.created_at DESC
             LIMIT $limit"
        );
    }

    public function findBySlug(string $slug): ?array
    {
        $project = Database::one(
            "SELECT p.*, c.name AS category_name, c.slug AS category_slug
             FROM projects p
             LEFT JOIN categories c ON c.id = p.category_id
             WHERE p.slug = ? LIMIT 1",
            [$slug]
        );
        if ($project) {
            $project['images'] = Database::all(
                'SELECT * FROM project_images WHERE project_id = ? ORDER BY sort_order, id',
                [$project['id']]
            );
            $project['videos'] = Database::all(
                'SELECT * FROM project_videos WHERE project_id = ? ORDER BY sort_order, id',
                [$project['id']]
            );
        }
        return $project;
    }

    /** Admin listing with category, filters and pagination. */
    public function adminList(?string $status = null, int $page = 1, int $perPage = 15): array
    {
        $where  = [];
        $params = [];
        if ($status !== null && $status !== '') {
            $where[] = 'p.status = :status';
            $params['status'] = $status;
        }
        $whereSql = $where ? 'WHERE ' . implode(' AND ', $where) : '';
        $offset   = max(0, ($page - 1) * $perPage);

        $total = (int) Database::scalar("SELECT COUNT(*) FROM projects p $whereSql", $params);
        $rows  = Database::all(
            "SELECT p.*, c.name AS category_name,
                    (SELECT COUNT(*) FROM project_images pi WHERE pi.project_id = p.id) AS image_count
             FROM projects p
             LEFT JOIN categories c ON c.id = p.category_id
             $whereSql
             ORDER BY p.updated_at DESC
             LIMIT $perPage OFFSET $offset",
            $params
        );

        return ['items' => $rows, 'total' => $total, 'page' => $page, 'pages' => (int) ceil($total / $perPage)];
    }

    public function withDetails(int $id): ?array
    {
        $project = $this->find($id);
        if ($project) {
            $project['images'] = Database::all('SELECT * FROM project_images WHERE project_id = ? ORDER BY sort_order, id', [$id]);
            $project['videos'] = Database::all('SELECT * FROM project_videos WHERE project_id = ? ORDER BY sort_order, id', [$id]);
        }
        return $project;
    }

    public function incrementViews(int $id): void
    {
        Database::query('UPDATE projects SET views = views + 1 WHERE id = ?', [$id]);
    }

    public function latest(int $limit = 5): array
    {
        $limit = max(1, $limit);
        return Database::all("SELECT id, title, slug, status, created_at FROM projects ORDER BY created_at DESC LIMIT $limit");
    }
}
