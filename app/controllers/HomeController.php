<?php
declare(strict_types=1);

namespace App\Controllers;

use App\Core\Controller;
use App\Models\Project;
use App\Models\Service;
use App\Models\Post;
use App\Models\Testimonial;

final class HomeController extends Controller
{
    public function index(): void
    {
        $this->view('pages/home', [
            'pageTitle'        => setting('company_name', APP_NAME),
            'metaDescription'  => setting('meta_description', ''),
            'featuredProjects' => (new Project())->featured(3),
            'services'         => (new Service())->published(),
            'testimonials'     => (new Testimonial())->published(3),
            'recentPosts'      => (new Post())->recent(3),
        ]);
    }
}
