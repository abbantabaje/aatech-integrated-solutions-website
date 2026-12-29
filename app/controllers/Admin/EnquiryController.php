<?php
declare(strict_types=1);

namespace App\Controllers\Admin;

use App\Core\Auth;
use App\Core\Controller;
use App\Core\Mailer;
use App\Models\Activity;
use App\Models\Enquiry;

final class EnquiryController extends Controller
{
    private Enquiry $model;

    public function __construct()
    {
        $this->model = new Enquiry();
    }

    public function index(): void
    {
        Auth::requireLogin();
        $page   = max(1, (int) ($_GET['page'] ?? 1));
        $type   = isset($_GET['type']) ? (string) $_GET['type'] : null;
        $status = isset($_GET['status']) ? (string) $_GET['status'] : null;

        $this->view('admin/enquiries/index', [
            'pageTitle' => 'Enquiries',
            'result'    => $this->model->paginate($type, $status, $page, 15),
            'type'      => $type,
            'status'    => $status,
        ], 'layouts/admin');
    }

    public function show(string $id): void
    {
        Auth::requireLogin();
        $enquiry = $this->model->find((int) $id);
        if (!$enquiry) {
            http_response_code(404);
            echo \App\Core\View::render('errors/404');
            return;
        }
        $this->view('admin/enquiries/show', ['pageTitle' => 'Enquiry', 'enquiry' => $enquiry], 'layouts/admin');
    }

    public function updateStatus(string $id): void
    {
        Auth::requireLogin();
        $this->requireCsrf();
        $status = (string) $this->input('status');
        if (!in_array($status, ['new', 'in_progress', 'replied', 'closed'], true)) {
            flash('error', 'Invalid status.');
            $this->redirect('admin/enquiries/' . $id);
        }
        if ($this->model->find((int) $id)) {
            $this->model->update((int) $id, ['status' => $status]);
            Activity::log('enquiry_status_changed', 'enquiry', (int) $id, 'Status: ' . $status);
            flash('success', 'Enquiry status updated.');
        }
        $this->redirect('admin/enquiries/' . $id);
    }

    public function reply(string $id): void
    {
        Auth::requireLogin();
        $this->requireCsrf();

        $enquiry = $this->model->find((int) $id);
        if (!$enquiry) {
            $this->redirect('admin/enquiries');
        }

        $message = (string) $this->input('message');
        if (trim($message) === '') {
            flash('error', 'Please enter a reply message.');
            $this->redirect('admin/enquiries/' . $id);
        }

        $body = '<p>Hello ' . e($enquiry['name']) . ',</p>'
            . '<p>' . nl2br(e($message)) . '</p>'
            . '<hr><p style="color:#666;font-size:12px">'
            . e(setting('company_name', APP_NAME)) . '<br>'
            . e(setting('company_email', '')) . '<br>'
            . e(setting('company_phone', '')) . '</p>';

        $sent = Mailer::send(
            $enquiry['email'],
            'Re: ' . ($enquiry['subject'] ?: 'Your enquiry'),
            $body
        );

        $this->model->update((int) $id, [
            'admin_reply' => $message,
            'replied_at'  => date('Y-m-d H:i:s'),
            'replied_by'  => Auth::id(),
            'status'      => 'replied',
        ]);

        Activity::log('enquiry_replied', 'enquiry', (int) $id, 'Replied to enquiry');
        flash($sent ? 'success' : 'warning', $sent
            ? 'Reply sent and saved.'
            : 'Reply saved, but the email could not be sent. Please check your mail settings.');
        $this->redirect('admin/enquiries/' . $id);
    }

    public function destroy(string $id): void
    {
        Auth::requireLogin();
        Auth::requireAdmin();
        $this->requireCsrf();
        if ($this->model->find((int) $id)) {
            $this->model->delete((int) $id);
            Activity::log('enquiry_deleted', 'enquiry', (int) $id, 'Deleted enquiry');
            flash('success', 'Enquiry deleted.');
        }
        $this->redirect('admin/enquiries');
    }
}
