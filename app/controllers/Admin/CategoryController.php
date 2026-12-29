<?php
declare(strict_types=1);

namespace App\Controllers\Admin;

use App\Core\Auth;
use App\Core\Controller;
use App\Models\Activity;
use App\Models\Category;

final class CategoryController extends Controller
{
    private Category $model;

    public function __construct()
    {
        $this->model = new Category();
    }

    public function index(): void
    {
        Auth::requireLogin();
        $this->view('admin/categories/index', [
            'pageTitle'          => 'Categories',
            'projectCategories'  => $this->model->projectCategories(),
            'blogCategories'     => $this->model->blogCategories(),
        ], 'layouts/admin');
    }

    public function store(): void
    {
        Auth::requireLogin();
        $this->requireCsrf();

        $name = $this->input('name');
        $type = in_array($this->input('type'), ['project', 'blog'], true) ? $this->input('type') : 'project';
        if ($name === '') {
            flash('error', 'Category name is required.');
            $this->redirect('admin/categories');
        }

        $id = $this->model->create([
            'name'        => $name,
            'slug'        => slugify($name),
            'type'        => $type,
            'description' => $this->input('description'),
            'sort_order'  => $this->intInput('sort_order'),
        ]);

        Activity::log('category_created', 'category', $id, 'Created category: ' . $name);
        flash('success', 'Category added.');
        $this->redirect('admin/categories');
    }

    public function update(string $id): void
    {
        Auth::requireLogin();
        $this->requireCsrf();
        $category = $this->model->find((int) $id);
        if ($category) {
            $this->model->update((int) $id, [
                'name'        => $this->input('name', $category['name']),
                'description' => $this->input('description'),
                'sort_order'  => $this->intInput('sort_order', (int) $category['sort_order']),
            ]);
            Activity::log('category_updated', 'category', (int) $id, 'Updated category');
            flash('success', 'Category updated.');
        }
        $this->redirect('admin/categories');
    }

    public function destroy(string $id): void
    {
        Auth::requireLogin();
        Auth::requireAdmin();
        $this->requireCsrf();
        $category = $this->model->find((int) $id);
        if ($category) {
            $this->model->delete((int) $id);
            Activity::log('category_deleted', 'category', (int) $id, 'Deleted category: ' . $category['name']);
            flash('success', 'Category deleted. Related items are now uncategorised.');
        }
        $this->redirect('admin/categories');
    }
}
