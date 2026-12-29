<?php
declare(strict_types=1);

namespace App\Controllers\Admin;

use App\Core\Auth;
use App\Core\Controller;
use App\Models\Activity;
use App\Models\User;

final class ProfileController extends Controller
{
    private User $users;

    public function __construct()
    {
        $this->users = new User();
    }

    public function edit(): void
    {
        Auth::requireLogin();
        $this->view('admin/profile', [
            'pageTitle' => 'My Profile',
            'user'      => Auth::user(),
        ], 'layouts/admin');
    }

    public function update(): void
    {
        $user = Auth::requireLogin();
        $this->requireCsrf();

        [$errors, $data] = $this->validate($_POST, [
            'name'  => 'required|min:2|max:120',
            'email' => 'required|email|max:190',
        ]);

        // Prevent duplicate emails.
        $existing = $this->users->findByEmail((string) $data['email']);
        if ($existing && (int) $existing['id'] !== (int) $user['id']) {
            $errors['email'] = 'That email address is already in use.';
        }

        if ($errors) {
            $this->failWith($errors, $_POST, 'admin/profile');
        }

        $this->users->update((int) $user['id'], ['name' => $data['name'], 'email' => $data['email']]);
        Activity::log('profile_updated', 'user', (int) $user['id'], 'Profile details updated');
        flash('success', 'Your profile has been updated.');
        $this->redirect('admin/profile');
    }

    public function updatePassword(): void
    {
        $user = Auth::requireLogin();
        $this->requireCsrf();

        $current = (string) ($_POST['current_password'] ?? '');
        $record  = $this->users->find((int) $user['id']);

        if (!$record || !password_verify($current, $record['password_hash'])) {
            flash('error', 'Your current password is incorrect.');
            $this->redirect('admin/profile');
        }

        [$errors, $data] = $this->validate($_POST, [
            'password' => 'required|min:8|confirmed',
        ]);
        if ($errors) {
            $this->failWith($errors, [], 'admin/profile');
        }

        $this->users->updatePassword((int) $user['id'], (string) $data['password']);
        Activity::log('password_changed', 'user', (int) $user['id'], 'Password changed');
        flash('success', 'Your password has been changed.');
        $this->redirect('admin/profile');
    }
}
