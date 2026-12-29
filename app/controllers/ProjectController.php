<?php
declare(strict_types=1);

namespace App\Controllers;

use App\Core\Controller;
use App\Core\View;
use App\Models\Category;
use App\Models\Project;

final class ProjectController extends Controller
{
    public function index(): void
    {
        $page     = max(1, (int) ($_GET['page'] ?? 1));
        $category = isset($_GET['category']) ? (string) $_GET['category'] : null;
        $search   = isset($_GET['q']) ? (string) $_GET['q'] : null;

        $result = (new Project())->paginate(
            ['category' => $category, 'search' => $search],
            $page,
            9
        );

        $this->view('pages/projects', [
            'pageTitle'       => 'Our Projects',
            'metaDescription' => 'Browse completed and demonstration projects from AATech Integrated Solutions Ltd.',
            'projects'        => $result['items'],
            'pagination'      => $result,
            'categories'      => (new Category())->projectCategories(),
            'activeCategory'  => $category,
            'search'          => $search,
        ]);
    }

    public function show(string $slug): void
    {
        $project = (new Project())->findBySlug($slug);
        if (!$project || $project['status'] !== 'published') {
            http_response_code(404);
            echo View::render('errors/404');
            return;
        }

        (new Project())->incrementViews((int) $project['id']);

        $this->view('pages/project-detail', [
            'pageTitle'       => $project['meta_title'] ?: $project['title'],
            'metaDescription' => $project['meta_description'] ?: $project['short_description'],
            'project'         => $project,
            'technologies'    => $project['technologies'] ? array_map('trim', explode(',', $project['technologies'])) : [],
            'related'         => (new Project())->featured(3),
        ]);
    }
}
