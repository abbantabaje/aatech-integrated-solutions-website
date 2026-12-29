<?php
declare(strict_types=1);

namespace App\Controllers;

use App\Core\Controller;
use App\Models\Service;

final class TechnologyController extends Controller
{
    public function index(): void
    {
        $this->view('pages/technology', [
            'pageTitle'       => 'Our Technology',
            'metaDescription' => 'The technologies and platforms used by AATech Integrated Solutions Ltd.',
            'services'        => (new Service())->published(),
        ]);
    }
}
