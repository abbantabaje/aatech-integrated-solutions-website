<?php
declare(strict_types=1);

namespace App\Models;

use App\Core\Model;
use App\Core\Database;

final class Testimonial extends Model
{
    protected string $table = 'testimonials';

    public function published(int $limit = 6): array
    {
        $limit = max(1, $limit);
        return Database::all(
            "SELECT * FROM testimonials WHERE is_published = 1 ORDER BY sort_order ASC, id DESC LIMIT $limit"
        );
    }

    public function allOrdered(): array
    {
        return Database::all('SELECT * FROM testimonials ORDER BY sort_order ASC, id DESC');
    }
}
