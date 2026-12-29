<?php
declare(strict_types=1);

namespace App\Controllers;

use App\Core\Controller;
use App\Core\View;
use App\Models\Category;
use App\Models\Post;

final class BlogController extends Controller
{
    public function index(): void
    {
        $page     = max(1, (int) ($_GET['page'] ?? 1));
        $category = isset($_GET['category']) ? (string) $_GET['category'] : null;
        $result   = (new Post())->paginate($page, 6, $category);

        $this->view('pages/blog', [
            'pageTitle'       => 'Blog & News',
            'metaDescription' => 'Company news, updates and technology insights from AATech.',
            'posts'           => $result['items'],
            'pagination'      => $result,
            'categories'      => (new Category())->blogCategories(),
            'activeCategory'  => $category,
        ]);
    }

    public function show(string $slug): void
    {
        $post = (new Post())->bySlug($slug);
        if (!$post || $post['status'] !== 'published') {
            http_response_code(404);
            echo View::render('errors/404');
            return;
        }

        $this->view('pages/blog-detail', [
            'pageTitle'       => $post['title'],
            'metaDescription' => $post['excerpt'],
            'post'            => $post,
            'recent'          => (new Post())->recent(3),
        ]);
    }
}
