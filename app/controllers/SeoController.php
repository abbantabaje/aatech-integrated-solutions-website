<?php
declare(strict_types=1);

namespace App\Controllers;

use App\Core\Controller;
use App\Models\Post;
use App\Models\Project;
use App\Models\Service;

final class SeoController extends Controller
{
    public function sitemap(): void
    {
        $urls = [
            ['loc' => url('/'), 'priority' => '1.0'],
            ['loc' => url('about'), 'priority' => '0.8'],
            ['loc' => url('services'), 'priority' => '0.9'],
            ['loc' => url('projects'), 'priority' => '0.9'],
            ['loc' => url('technology'), 'priority' => '0.7'],
            ['loc' => url('blog'), 'priority' => '0.7'],
            ['loc' => url('contact'), 'priority' => '0.8'],
            ['loc' => url('request-quotation'), 'priority' => '0.8'],
            ['loc' => url('privacy-policy'), 'priority' => '0.3'],
            ['loc' => url('terms-and-conditions'), 'priority' => '0.3'],
        ];

        foreach ((new Service())->published() as $service) {
            $urls[] = ['loc' => url('services/' . $service['slug']), 'priority' => '0.6'];
        }
        foreach ((new Project())->featured(50) as $project) {
            $urls[] = ['loc' => url('projects/' . $project['slug']), 'priority' => '0.6'];
        }
        foreach ((new Post())->recent(50) as $post) {
            $urls[] = ['loc' => url('blog/' . $post['slug']), 'priority' => '0.5'];
        }

        header('Content-Type: application/xml; charset=utf-8');
        echo '<?xml version="1.0" encoding="UTF-8"?>' . "\n";
        echo '<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">' . "\n";
        foreach ($urls as $item) {
            echo '  <url><loc>' . e($item['loc']) . '</loc><priority>' . $item['priority'] . "</priority></url>\n";
        }
        echo '</urlset>';
        exit;
    }

    public function robots(): void
    {
        header('Content-Type: text/plain; charset=utf-8');
        echo "User-agent: *\n";
        echo "Allow: /\n";
        echo "Disallow: /admin/\n";
        echo 'Sitemap: ' . url('sitemap.xml') . "\n";
        exit;
    }
}
