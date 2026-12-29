<?php
declare(strict_types=1);

namespace App\Controllers\Admin;

use App\Core\Auth;
use App\Core\Controller;
use App\Core\Mailer;
use App\Models\Activity;
use App\Models\User;

final class AuthController extends Controller
{
    private User $users;

    public function __construct()
    {
        $this->users = new User();
    }

    public function showLogin(): void
    {
        if (Auth::check()) {
            $this->redirect('admin');
        }
        $this->view('admin/auth/login', ['pageTitle' => 'Administrator Login'], 'layouts/admin-auth');
    }

    public function login(): void
    {
        $this->requireCsrf();

        // Basic brute-force mitigation (per session).
        $_SESSION['login_attempts'] = $_SESSION['login_attempts'] ?? 0;
        if ($_SESSION['login_attempts'] >= 6 && (time() - ($_SESSION['login_locked_at'] ?? 0)) < 300) {
            flash('error', 'Too many failed attempts. Please wait a few minutes and try again.');
            $this->redirect('admin/login');
        }

        [$errors, $data] = $this->validate($_POST, [
            'email'    => 'required|email',
            'password' => 'required',
        ]);

        if ($errors) {
            $this->failWith($errors, ['email' => $_POST['email'] ?? ''], 'admin/login');
        }

        if (!Auth::attempt($data['email'], (string) $data['password'])) {
            $_SESSION['login_attempts'] = ($_SESSION['login_attempts'] ?? 0) + 1;
            $_SESSION['login_locked_at'] = time();
            flash('error', 'Invalid credentials, or your account is inactive.');
            $this->redirect('admin/login');
        }

        $_SESSION['login_attempts'] = 0;
        $user = Auth::user();
        Activity::log('login', 'user', $user['id'] ?? null, 'Administrator signed in');

        $intended = $_SESSION['_intended'] ?? null;
        unset($_SESSION['_intended']);
        $this->redirect($intended ?: 'admin');
    }

    public function logout(): void
    {
        $this->requireCsrf();
        if (Auth::check()) {
            Activity::log('logout', 'user', Auth::id(), 'Administrator signed out');
        }
        Auth::logout();
        $this->redirect('admin/login');
    }

    public function showForgot(): void
    {
        $this->view('admin/auth/forgot', ['pageTitle' => 'Reset Password'], 'layouts/admin-auth');
    }

    public function sendReset(): void
    {
        $this->requireCsrf();
        [$errors, $data] = $this->validate($_POST, ['email' => 'required|email']);
        if ($errors) {
            $this->failWith($errors, [], 'admin/forgot-password');
        }

        $user = $this->users->findByEmail($data['email']);

        // Always show the same message to avoid account enumeration.
        if ($user !== null) {
            $token = bin2hex(random_bytes(32));
            $this->users->setResetToken((int) $user['id'], $token, date('Y-m-d H:i:s', time() + 3600));

            $link = url('admin/reset-password/' . $token);
            $body = '<p>Hello ' . e($user['name']) . ',</p>'
                . '<p>A password reset was requested for your AATech administrator account.</p>'
                . '<p><a href="' . e($link) . '">Reset your password</a> (valid for 1 hour).</p>'
                . '<p>If you did not request this, you can ignore this email.</p>';
            Mailer::send($user['email'], 'Password reset request', $body);

            // When debugging, surface the link so setup can proceed without mail.
            if (APP_DEBUG) {
                flash('success', 'DEBUG reset link: ' . $link);
            }
        }

        flash('success', 'If that email exists in our system, a reset link has been sent.');
        $this->redirect('admin/login');
    }

    public function showReset(string $token): void
    {
        $user = $this->users->findByResetToken($token);
        if (!$user) {
            flash('error', 'That reset link is invalid or has expired.');
            $this->redirect('admin/login');
        }
        $this->view('admin/auth/reset', ['pageTitle' => 'Choose a New Password', 'token' => $token], 'layouts/admin-auth');
    }

    public function reset(): void
    {
        $this->requireCsrf();

        $token = (string) ($_POST['token'] ?? '');
        $user  = $this->users->findByResetToken($token);
        if (!$user) {
            flash('error', 'That reset link is invalid or has expired.');
            $this->redirect('admin/login');
        }

        [$errors, $data] = $this->validate($_POST, [
            'password' => 'required|min:8|confirmed',
        ]);
        if ($errors) {
            $this->failWith($errors, [], 'admin/reset-password/' . $token);
        }

        $this->users->updatePassword((int) $user['id'], (string) $data['password']);
        Activity::log('password_reset', 'user', (int) $user['id'], 'Password reset completed');

        flash('success', 'Your password has been updated. Please sign in.');
        $this->redirect('admin/login');
    }
}
