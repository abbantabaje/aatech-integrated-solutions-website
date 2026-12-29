<?php
declare(strict_types=1);

namespace App\Controllers;

use App\Core\Controller;
use App\Models\Service;

final class ServiceController extends Controller
{
    public function index(): void
    {
        $this->view('pages/services', [
            'pageTitle'       => 'Our Services',
            'metaDescription' => 'Software development, computer networking, CCTV, solar and inverter, IT support, drone and AI solutions from AATech.',
            'services'        => (new Service())->published(),
        ]);
    }

    public function show(string $slug): void
    {
        $service = (new Service())->bySlug($slug);
        if (!$service || $service['status'] !== 'published') {
            http_response_code(404);
            echo \App\Core\View::render('errors/404');
            return;
        }

        $this->view('pages/service-detail', [
            'pageTitle'       => $service['title'],
            'metaDescription' => $service['meta_description'] ?: $service['short_description'],
            'service'         => $service,
            'features'        => (new Service())->features((int) $service['id']),
            'otherServices'   => array_values(array_filter(
                (new Service())->published(),
                static fn ($s) => (int) $s['id'] !== (int) $service['id']
            )),
        ]);
    }
}
