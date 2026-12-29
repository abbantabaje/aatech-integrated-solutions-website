<?php
declare(strict_types=1);

namespace App\Models;

use App\Core\Model;
use App\Core\Database;

final class Category extends Model
{
    protected string $table = 'categories';

    public function byType(string $type = 'project'): array
    {
        return Database::all(
            'SELECT * FROM categories WHERE type = ? ORDER BY sort_order ASC, name ASC',
            [$type]
        );
    }

    public function projectCategories(): array
    {
        return $this->byType('project');
    }

    public function blogCategories(): array
    {
        return $this->byType('blog');
    }

    public function findByNameOrSlug(string $value, string $type = 'project'): ?array
    {
        return Database::one(
            'SELECT * FROM categories WHERE type = ? AND (slug = ? OR name = ?) LIMIT 1',
            [$type, $value, $value]
        );
    }
}
