<?php
declare(strict_types=1);

namespace App\Controllers;

use App\Core\Controller;
use App\Core\Mailer;
use App\Core\View;
use App\Models\Enquiry;
use App\Models\Service;

final class ContactController extends Controller
{
    public function show(): void
    {
        $this->view('pages/contact', [
            'pageTitle'       => 'Contact Us',
            'metaDescription' => 'Contact AATech Integrated Solutions Ltd for software, networking, CCTV, solar and IT support.',
            'services'        => (new Service())->published(),
        ]);
    }

    public function store(): void
    {
        $this->requireCsrf();

        // Simple honeypot: bots tend to fill hidden fields.
        if (!empty($_POST['website'])) {
            $this->redirect('contact');
        }

        [$errors, $data] = $this->validate($_POST, [
            'name'    => 'required|min:2|max:150',
            'email'   => 'required|email|max:190',
            'phone'   => 'max:60',
            'company' => 'max:190',
            'subject' => 'max:190',
            'message' => 'required|min:10|max:5000',
        ]);

        if ($errors) {
            $this->failWith($errors, $this->cleanOld($_POST), 'contact');
        }

        $id = (new Enquiry())->create([
            'type'       => 'contact',
            'name'       => $data['name'],
            'email'      => $data['email'],
            'phone'      => $data['phone'] ?: null,
            'company'    => $data['company'] ?: null,
            'service_id' => isset($_POST['service_id']) && $_POST['service_id'] ? (int) $_POST['service_id'] : null,
            'subject'    => $data['subject'] ?: null,
            'message'    => $data['message'],
            'ip_address' => $_SERVER['REMOTE_ADDR'] ?? null,
        ]);

        \App\Models\Activity::log('enquiry_created', 'enquiry', $id, 'New contact enquiry from ' . $data['name']);

        $this->notifyAdmin($data['name'], $data['email'], $data['subject'] ?: 'Website contact enquiry', $data['message']);

        flash('success', 'Thank you, ' . $data['name'] . '. Your message has been received and we will respond shortly.');
        $this->redirect('contact');
    }

    private function notifyAdmin(string $name, string $email, string $subject, string $message): void
    {
        $to   = setting('company_email', MAIL_FROM);
        $body = '<h2>New website enquiry</h2>'
            . '<p><strong>Name:</strong> ' . e($name) . '</p>'
            . '<p><strong>Email:</strong> ' . e($email) . '</p>'
            . '<p><strong>Subject:</strong> ' . e($subject) . '</p>'
            . '<p><strong>Message:</strong></p><p>' . nl2br(e($message)) . '</p>';
        Mailer::send((string) $to, 'New enquiry: ' . $subject, $body, $email);
    }

    private function cleanOld(array $input): array
    {
        unset($input['_token'], $input['website']);
        return $input;
    }
}
