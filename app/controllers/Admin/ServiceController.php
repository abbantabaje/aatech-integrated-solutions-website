<?php
declare(strict_types=1);

namespace App\Controllers\Admin;

use App\Core\Auth;
use App\Core\Controller;
use App\Core\Database;
use App\Core\Uploader;
use App\Models\Activity;
use App\Models\Service;

final class ServiceController extends Controller
{
    private Service $services;

    public function __construct()
    {
        $this->services = new Service();
    }

    public function index(): void
    {
        Auth::requireLogin();
        $this->view('admin/services/index', [
            'pageTitle' => 'Services',
            'services'  => $this->services->allOrdered(),
        ], 'layouts/admin');
    }

    public function create(): void
    {
        Auth::requireLogin();
        $this->view('admin/services/form', [
            'pageTitle' => 'Add Service',
            'service'   => null,
            'features'  => [],
        ], 'layouts/admin');
    }

    public function store(): void
    {
        Auth::requireLogin();
        $this->requireCsrf();

        [$errors, $data, $features] = $this->validateInput($_POST);
        if ($errors) {
            $this->failWith($errors, $_POST, 'admin/services/create');
        }
        $data['slug'] = $this->uniqueSlug($data['slug'] ?: $data['title']);

        try {
            $id = $this->services->create($data);
            $this->services->saveFeatures($id, $features);
            $this->handleImage($id);
        } catch (\RuntimeException $e) {
            flash('error', $e->getMessage());
            $this->redirect('admin/services/create');
        }

        Activity::log('service_created', 'service', $id, 'Created service: ' . $data['title']);
        flash('success', 'Service created successfully.');
        $this->redirect('admin/services');
    }

    public function edit(string $id): void
    {
        Auth::requireLogin();
        $service = $this->services->withFeatures((int) $id);
        if (!$service) {
            http_response_code(404);
            echo \App\Core\View::render('errors/404');
            return;
        }
        $this->view('admin/services/form', [
            'pageTitle' => 'Edit Service',
            'service'   => $service,
            'features'  => $service['features'],
        ], 'layouts/admin');
    }

    public function update(string $id): void
    {
        Auth::requireLogin();
        $this->requireCsrf();

        $service = $this->services->find((int) $id);
        if (!$service) {
            http_response_code(404);
            echo \App\Core\View::render('errors/404');
            return;
        }

        [$errors, $data, $features] = $this->validateInput($_POST);
        if ($errors) {
            $this->failWith($errors, $_POST, 'admin/services/' . $id . '/edit');
        }
        $data['slug'] = $this->uniqueSlug($data['slug'] ?: $data['title'], (int) $id);

        try {
            $this->services->update((int) $id, $data);
            $this->services->saveFeatures((int) $id, $features);
            $this->handleImage((int) $id);
        } catch (\RuntimeException $e) {
            flash('error', $e->getMessage());
            $this->redirect('admin/services/' . $id . '/edit');
        }

        Activity::log('service_updated', 'service', (int) $id, 'Updated service: ' . $data['title']);
        flash('success', 'Service updated successfully.');
        $this->redirect('admin/services/' . $id . '/edit');
    }

    public function destroy(string $id): void
    {
        Auth::requireLogin();
        Auth::requireAdmin();
        $this->requireCsrf();

        $service = $this->services->find((int) $id);
        if ($service) {
            if (!empty($service['image_path'])) {
                Uploader::remove($service['image_path']);
            }
            $this->services->delete((int) $id);
            Activity::log('service_deleted', 'service', (int) $id, 'Deleted service: ' . $service['title']);
            flash('success', 'Service deleted.');
        }
        $this->redirect('admin/services');
    }

    public function togglePublish(string $id): void
    {
        Auth::requireLogin();
        $this->requireCsrf();
        $service = $this->services->find((int) $id);
        if ($service) {
            $status = $service['status'] === 'published' ? 'draft' : 'published';
            $this->services->update((int) $id, ['status' => $status]);
            Activity::log('service_status_changed', 'service', (int) $id, 'Status: ' . $status);
            flash('success', 'Service updated.');
        }
        $this->redirect('admin/services');
    }

    public function reorder(): void
    {
        Auth::requireLogin();
        $this->requireCsrf();
        $order = $_POST['order'] ?? [];
        if (is_array($order)) {
            foreach ($order as $position => $serviceId) {
                Database::update('services', ['sort_order' => (int) $position + 1], 'id = :id', ['id' => (int) $serviceId]);
            }
            Activity::log('services_reordered', 'service', null, 'Service display order updated');
            flash('success', 'Service order updated.');
        }
        $this->redirect('admin/services');
    }

    /* ------------------------------------------------------------------ */

    private function validateInput(array $input): array
    {
        [$errors, $data] = $this->validate($input, [
            'title'             => 'required|min:3|max:190',
            'short_description' => 'max:300',
            'icon'              => 'max:60',
            'meta_description'  => 'max:300',
        ]);

        $status = in_array(($input['status'] ?? ''), ['draft', 'published'], true) ? $input['status'] : 'published';
        $features = array_filter(array_map('trim', explode("\n", (string) ($input['features'] ?? ''))));

        return [$errors, [
            'title'             => $data['title'],
            'slug'              => slugify((string) ($input['slug'] ?? '') ?: $data['title']),
            'icon'              => $input['icon'] ?? null,
            'short_description' => $input['short_description'] ?? null,
            'description'       => $input['description'] ?? '',
            'sort_order'        => (int) ($input['sort_order'] ?? 0),
            'status'            => $status,
            'meta_title'        => $input['meta_title'] ?? null,
            'meta_description'  => $input['meta_description'] ?? null,
        ], $features];
    }

    private function uniqueSlug(string $base, ?int $ignoreId = null): string
    {
        $slug = slugify($base);
        $try  = $slug;
        $i    = 2;
        while (true) {
            $existing = Database::one('SELECT id FROM services WHERE slug = ? LIMIT 1', [$try]);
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
        $service = $this->services->find($id);
        $path = Uploader::image($_FILES['image'], 'services');
        if ($service && !empty($service['image_path'])) {
            Uploader::remove($service['image_path']);
        }
        $this->services->update($id, ['image_path' => $path]);
    }
}
