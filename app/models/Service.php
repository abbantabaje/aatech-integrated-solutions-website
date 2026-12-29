<?php
declare(strict_types=1);

namespace App\Models;

use App\Core\Model;
use App\Core\Database;

final class Service extends Model
{
    protected string $table = 'services';

    public function published(): array
    {
        return Database::all(
            "SELECT * FROM services WHERE status = 'published' ORDER BY sort_order ASC, id ASC"
        );
    }

    public function allOrdered(): array
    {
        return Database::all('SELECT * FROM services ORDER BY sort_order ASC, id ASC');
    }

    public function bySlug(string $slug): ?array
    {
        return Database::one("SELECT * FROM services WHERE slug = ? LIMIT 1", [$slug]);
    }

    public function features(int $serviceId): array
    {
        return Database::all(
            'SELECT feature FROM service_features WHERE service_id = ? ORDER BY sort_order, id',
            [$serviceId]
        );
    }

    public function saveFeatures(int $serviceId, array $features): void
    {
        Database::delete('service_features', 'service_id = ?', [$serviceId]);
        $order = 1;
        foreach ($features as $feature) {
            $feature = trim((string) $feature);
            if ($feature === '') {
                continue;
            }
            Database::insert('service_features', [
                'service_id' => $serviceId,
                'feature'    => mb_substr($feature, 0, 255),
                'sort_order' => $order++,
            ]);
        }
    }

    public function withFeatures(int $id): ?array
    {
        $service = $this->find($id);
        if ($service) {
            $service['features'] = array_column($this->features($id), 'feature');
        }
        return $service;
    }
}
