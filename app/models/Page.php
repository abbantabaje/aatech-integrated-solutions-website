<?php
declare(strict_types=1);

namespace App\Models;

use App\Core\Model;

final class Page extends Model
{
    protected string $table = 'pages';

    public function bySlug(string $slug): ?array
    {
        return $this->findBy('slug', $slug);
    }
}
