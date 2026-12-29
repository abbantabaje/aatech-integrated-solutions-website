<?php
declare(strict_types=1);

namespace App\Controllers\Admin;

use App\Core\Auth;
use App\Core\Controller;
use App\Models\Activity;
use App\Models\User;

final class UserController extends Controller
{
    private User $model;

    public function __construct()
    {
        $this->model = new User();
    }

    public function index(): void
    {
        Auth::requireAdmin();
        $this->view('admin/users/index', ['pageTitle' => 'Administrators', 'users' => $this->model->admins()], 'layouts/admin');
    }

    public function create(): void
    {
        Auth::requireAdmin();
        $this->view('admin/users/form', ['pageTitle' => 'Add Administrator', 'editUser' => null], 'layouts/admin');
    }

    public function store(): void
    {
        Auth::requireAdmin();
        $this->requireCsrf();

        [$errors, $data] = $this->validate($_POST, [
            'name'     => 'required|min:2|max:120',
            'email'    => 'required|email|max:190',
            'role'     => 'required|in:admin,editor',
            'password' => 'required|min:8|confirmed',
        ]);

        if ($this->model->findByEmail((string) $data['email'])) {
            $errors['email'] = 'That email address is already registered.';
        }
        if ($errors) {
            $this->failWith($errors, $_POST, 'admin/users/create');
        }

        $id = $this->model->createUser($data['name'], $data['email'], (string) $data['password'], $data['role']);
        Activity::log('user_created', 'user', $id, 'Created administrator: ' . $data['email']);
        flash('success', 'Administrator created.');
        $this->redirect('admin/users');
    }

    public function edit(string $id): void
    {
        Auth::requireAdmin();
        $user = $this->model->find((int) $id);
        if (!$user) {
            http_response_code(404);
            echo \App\Core\View::render('errors/404');
            return;
        }
        $this->view('admin/users/form', ['pageTitle' => 'Edit Administrator', 'editUser' => $user], 'layouts/admin');
    }

    public function update(string $id): void
    {
        Auth::requireAdmin();
        $this->requireCsrf();
        $user = $this->model->find((int) $id);
        if (!$user) {
            $this->redirect('admin/users');
        }

        [$errors, $data] = $this->validate($_POST, [
            'name'  => 'required|min:2|max:120',
            'email' => 'required|email|max:190',
            'role'  => 'required|in:admin,editor',
        ]);

        $existing = $this->model->findByEmail((string) $data['email']);
        if ($existing && (int) $existing['id'] !== (int) $id) {
            $errors['email'] = 'That email address is already registered.';
        }
        if ($errors) {
            $this->failWith($errors, $_POST, 'admin/users/' . $id . '/edit');
        }

        // Prevent removing the last administrator.
        if ($user['role'] === 'admin' && $data['role'] !== 'admin' && $this->adminCount() <= 1) {
            flash('error', 'You cannot change the role of the only administrator.');
            $this->redirect('admin/users/' . $id . '/edit');
        }

        $update = [
            'name'      => $data['name'],
            'email'     => $data['email'],
            'role'      => $data['role'],
            'is_active' => isset($_POST['is_active']) ? 1 : 0,
        ];
        if ((int) $id === (int) Auth::id()) {
            $update['is_active'] = 1; // never lock yourself out
        }

        $this->model->update((int) $id, $update);

        if (!empty($_POST['password'])) {
            if (mb_strlen((string) $_POST['password']) < 8) {
                flash('error', 'The new password must be at least 8 characters.');
                $this->redirect('admin/users/' . $id . '/edit');
            }
            $this->model->updatePassword((int) $id, (string) $_POST['password']);
        }

        Activity::log('user_updated', 'user', (int) $id, 'Updated administrator: ' . $data['email']);
        flash('success', 'Administrator updated.');
        $this->redirect('admin/users');
    }

    public function destroy(string $id): void
    {
        Auth::requireAdmin();
        $this->requireCsrf();

        if ((int) $id === (int) Auth::id()) {
            flash('error', 'You cannot delete your own account.');
            $this->redirect('admin/users');
        }
        $user = $this->model->find((int) $id);
        if ($user && $user['role'] === 'admin' && $this->adminCount() <= 1) {
            flash('error', 'You cannot delete the only administrator.');
            $this->redirect('admin/users');
        }
        if ($user) {
            $this->model->delete((int) $id);
            Activity::log('user_deleted', 'user', (int) $id, 'Deleted administrator: ' . $user['email']);
            flash('success', 'Administrator deleted.');
        }
        $this->redirect('admin/users');
    }

    public function toggleActive(string $id): void
    {
        Auth::requireAdmin();
        $this->requireCsrf();
        $user = $this->model->find((int) $id);
        if ($user && (int) $id !== (int) Auth::id()) {
            $this->model->update((int) $id, ['is_active' => (int) $user['is_active'] === 1 ? 0 : 1]);
            Activity::log('user_status_changed', 'user', (int) $id, 'Active toggled');
            flash('success', 'Administrator updated.');
        }
        $this->redirect('admin/users');
    }

    private function adminCount(): int
    {
        return $this->model->count("role = 'admin' AND is_active = 1");
    }
}
