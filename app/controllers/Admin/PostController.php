<?php
declare(strict_types=1);

namespace App\Controllers\Admin;

use App\Core\Auth;
use App\Core\Controller;
use App\Core\Database;
use App\Core\Uploader;
use App\Models\Activity;
use App\Models\Category;
use App\Models\Post;

final class PostController extends Controller
{
    private Post $posts;

    public function __construct()
    {
        $this->posts = new Post();
    }

    public function index(): void
    {
        Auth::requireLogin();
        $page = max(1, (int) ($_GET['page'] ?? 1));
        $this->view('admin/blog/index', [
            'pageTitle' => 'Blog & News',
            'result'    => $this->posts->adminList($page, 15),
        ], 'layouts/admin');
    }

    public function create(): void
    {
        Auth::requireLogin();
        $this->view('admin/blog/form', [
            'pageTitle'  => 'New Article',
            'post'       => null,
            'categories' => (new Category())->blogCategories(),
        ], 'layouts/admin');
    }

    public function store(): void
    {
        Auth::requireLogin();
        $this->requireCsrf();
        [$errors, $data] = $this->validateInput($_POST);
        if ($errors) {
            $this->failWith($errors, $_POST, 'admin/blog/create');
        }
        $data['slug']    = $this->uniqueSlug($data['slug'] ?: $data['title']);
        $data['author_id'] = Auth::id();

        try {
            $id = $this->posts->create($data);
            $this->handleImage($id);
        } catch (\RuntimeException $e) {
            flash('error', $e->getMessage());
            $this->redirect('admin/blog/create');
        }

        Activity::log('post_created', 'post', $id, 'Created article: ' . $data['title']);
        flash('success', 'Article saved.');
        $this->redirect('admin/blog');
    }

    public function edit(string $id): void
    {
        Auth::requireLogin();
        $post = $this->posts->find((int) $id);
        if (!$post) {
            http_response_code(404);
            echo \App\Core\View::render('errors/404');
            return;
        }
        $this->view('admin/blog/form', [
            'pageTitle'  => 'Edit Article',
            'post'       => $post,
            'categories' => (new Category())->blogCategories(),
        ], 'layouts/admin');
    }

    public function update(string $id): void
    {
        Auth::requireLogin();
        $this->requireCsrf();
        $post = $this->posts->find((int) $id);
        if (!$post) {
            http_response_code(404);
            echo \App\Core\View::render('errors/404');
            return;
        }

        [$errors, $data] = $this->validateInput($_POST);
        if ($errors) {
            $this->failWith($errors, $_POST, 'admin/blog/' . $id . '/edit');
        }
        $data['slug'] = $this->uniqueSlug($data['slug'] ?: $data['title'], (int) $id);

        try {
            $this->posts->update((int) $id, $data);
            $this->handleImage((int) $id);
        } catch (\RuntimeException $e) {
            flash('error', $e->getMessage());
            $this->redirect('admin/blog/' . $id . '/edit');
        }

        Activity::log('post_updated', 'post', (int) $id, 'Updated article: ' . $data['title']);
        flash('success', 'Article updated.');
        $this->redirect('admin/blog/' . $id . '/edit');
    }

    public function destroy(string $id): void
    {
        Auth::requireLogin();
        $this->requireCsrf();
        $post = $this->posts->find((int) $id);
        if ($post) {
            if (!empty($post['image_path'])) {
                Uploader::remove($post['image_path']);
            }
            $this->posts->delete((int) $id);
            Activity::log('post_deleted', 'post', (int) $id, 'Deleted article: ' . $post['title']);
            flash('success', 'Article deleted.');
        }
        $this->redirect('admin/blog');
    }

    public function togglePublish(string $id): void
    {
        Auth::requireLogin();
        $this->requireCsrf();
        $post = $this->posts->find((int) $id);
        if ($post) {
            $status = $post['status'] === 'published' ? 'draft' : 'published';
            $update = ['status' => $status];
            if ($status === 'published' && empty($post['published_at'])) {
                $update['published_at'] = date('Y-m-d H:i:s');
            }
            $this->posts->update((int) $id, $update);
            Activity::log('post_status_changed', 'post', (int) $id, 'Status: ' . $status);
            flash('success', 'Article updated.');
        }
        $this->redirect('admin/blog');
    }

    /* ------------------------------------------------------------------ */

    private function validateInput(array $input): array
    {
        [$errors, $data] = $this->validate($input, [
            'title'   => 'required|min:3|max:190',
            'excerpt' => 'max:300',
        ]);

        $validCategories = array_map('intval', array_column((new Category())->blogCategories(), 'id'));
        $categoryId = isset($input['category_id']) && $input['category_id'] !== '' ? (int) $input['category_id'] : null;
        if ($categoryId !== null && !in_array($categoryId, $validCategories, true)) {
            $categoryId = null;
        }

        $status = in_array(($input['status'] ?? ''), ['draft', 'published'], true) ? $input['status'] : 'draft';
        $publishedAt = null;
        if (!empty($input['published_at']) && strtotime((string) $input['published_at'])) {
            $publishedAt = date('Y-m-d H:i:s', strtotime((string) $input['published_at']));
        } elseif ($status === 'published') {
            $publishedAt = date('Y-m-d H:i:s');
        }

        return [$errors, [
            'title'        => $data['title'],
            'slug'         => slugify((string) ($input['slug'] ?? '') ?: $data['title']),
            'category_id'  => $categoryId,
            'excerpt'      => $input['excerpt'] ?? null,
            'content'      => $input['content'] ?? '',
            'status'       => $status,
            'is_demo'      => isset($input['is_demo']) ? 1 : 0,
            'published_at' => $publishedAt,
        ]];
    }

    private function uniqueSlug(string $base, ?int $ignoreId = null): string
    {
        $slug = slugify($base);
        $try  = $slug;
        $i    = 2;
        while (true) {
            $existing = Database::one('SELECT id FROM posts WHERE slug = ? LIMIT 1', [$try]);
            if (!$existing || ($ignoreId !== null && (int) $existing['id'] === $ignoreId)) {
                return $try;
            }
            $try = $slug . '-' . $i++;
        }
    }

    private function handleImage(int $id): void
    {
        if (empty($_FILES['image']['name'])) {
            return;
        }
        $post = $this->posts->find($id);
        $path = Uploader::image($_FILES['image'], 'blog');
        if ($post && !empty($post['image_path'])) {
            Uploader::remove($post['image_path']);
        }
        $this->posts->update($id, ['image_path' => $path]);
    }
}
