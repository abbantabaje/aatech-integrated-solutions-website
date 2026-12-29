<?php
declare(strict_types=1);

namespace App\Controllers\Admin;

use App\Core\Auth;
use App\Core\Controller;
use App\Core\Uploader;
use App\Models\Activity;
use App\Models\Testimonial;

final class TestimonialController extends Controller
{
    private Testimonial $model;

    public function __construct()
    {
        $this->model = new Testimonial();
    }

    public function index(): void
    {
        Auth::requireLogin();
        $this->view('admin/testimonials/index', [
            'pageTitle'    => 'Testimonials',
            'testimonials' => $this->model->allOrdered(),
        ], 'layouts/admin');
    }

    public function store(): void
    {
        Auth::requireLogin();
        $this->requireCsrf();
        $id = $this->save();
        if ($id) {
            Activity::log('testimonial_created', 'testimonial', $id, 'Created testimonial');
            flash('success', 'Testimonial added.');
        }
        $this->redirect('admin/testimonials');
    }

    public function edit(string $id): void
    {
        Auth::requireLogin();
        $testimonial = $this->model->find((int) $id);
        if (!$testimonial) {
            http_response_code(404);
            echo \App\Core\View::render('errors/404');
            return;
        }
        $this->view('admin/testimonials/form', ['pageTitle' => 'Edit Testimonial', 'testimonial' => $testimonial], 'layouts/admin');
    }

    public function update(string $id): void
    {
        Auth::requireLogin();
        $this->requireCsrf();
        if ($this->model->find((int) $id)) {
            $this->save((int) $id);
            Activity::log('testimonial_updated', 'testimonial', (int) $id, 'Updated testimonial');
            flash('success', 'Testimonial updated.');
        }
        $this->redirect('admin/testimonials');
    }

    public function destroy(string $id): void
    {
        Auth::requireLogin();
        $this->requireCsrf();
        $testimonial = $this->model->find((int) $id);
        if ($testimonial) {
            if (!empty($testimonial['image_path'])) {
                Uploader::remove($testimonial['image_path']);
            }
            $this->model->delete((int) $id);
            Activity::log('testimonial_deleted', 'testimonial', (int) $id, 'Deleted testimonial');
            flash('success', 'Testimonial deleted.');
        }
        $this->redirect('admin/testimonials');
    }

    public function togglePublish(string $id): void
    {
        Auth::requireLogin();
        $this->requireCsrf();
        $testimonial = $this->model->find((int) $id);
        if ($testimonial) {
            $this->model->update((int) $id, ['is_published' => (int) $testimonial['is_published'] === 1 ? 0 : 1]);
            Activity::log('testimonial_status_changed', 'testimonial', (int) $id, 'Publish toggled');
            flash('success', 'Testimonial updated.');
        }
        $this->redirect('admin/testimonials');
    }

    private function save(?int $id = null): ?int
    {
        $data = [
            'client_name'  => $this->input('client_name'),
            'position'     => $this->input('position'),
            'company'      => $this->input('company'),
            'content'      => $this->input('content'),
            'rating'       => max(1, min(5, $this->intInput('rating', 5))),
            'is_published' => isset($_POST['is_published']) ? 1 : 0,
            'sort_order'   => $this->intInput('sort_order'),
        ];

        if ($data['client_name'] === '' || $data['content'] === '') {
            flash('error', 'Client name and testimonial content are required.');
            return null;
        }

        if ($id === null) {
            $id = $this->model->create($data);
        } else {
            $this->model->update($id, $data);
        }

        if (!empty($_FILES['image']['name'])) {
            $path = Uploader::image($_FILES['image'], 'testimonials');
            $this->model->update($id, ['image_path' => $path]);
        }

        return $id;
    }
}
