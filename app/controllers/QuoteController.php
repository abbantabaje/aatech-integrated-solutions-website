<?php
declare(strict_types=1);

namespace App\Controllers;

use App\Core\Controller;
use App\Core\Mailer;
use App\Models\Activity;
use App\Models\Enquiry;
use App\Models\Service;

final class QuoteController extends Controller
{
    public function show(): void
    {
        $this->view('pages/quote', [
            'pageTitle'       => 'Request a Quotation',
            'metaDescription' => 'Request a free quotation for software, networking, CCTV, solar or IT support from AATech.',
            'services'        => (new Service())->published(),
        ]);
    }

    public function store(): void
    {
        $this->requireCsrf();

        if (!empty($_POST['website'])) {
            $this->redirect('request-quotation');
        }

        [$errors, $data] = $this->validate($_POST, [
            'name'     => 'required|min:2|max:150',
            'email'    => 'required|email|max:190',
            'phone'    => 'required|max:60',
            'company'  => 'max:190',
            'message'  => 'required|min:10|max:5000',
            'budget'   => 'max:60',
            'timeline' => 'max:60',
        ]);

        if ($errors) {
            $old = $_POST;
            unset($old['_token'], $old['website']);
            $this->failWith($errors, $old, 'request-quotation');
        }

        $id = (new Enquiry())->create([
            'type'       => 'quotation',
            'name'       => $data['name'],
            'email'      => $data['email'],
            'phone'      => $data['phone'],
            'company'    => $data['company'] ?: null,
            'service_id' => isset($_POST['service_id']) && $_POST['service_id'] ? (int) $_POST['service_id'] : null,
            'subject'    => 'Quotation request',
            'message'    => $data['message'],
            'budget'     => $data['budget'] ?: null,
            'timeline'   => $data['timeline'] ?: null,
            'ip_address' => $_SERVER['REMOTE_ADDR'] ?? null,
        ]);

        Activity::log('quotation_requested', 'enquiry', $id, 'New quotation request from ' . $data['name']);

        $to   = setting('company_email', MAIL_FROM);
        $body = '<h2>New quotation request</h2>'
            . '<p><strong>Name:</strong> ' . e($data['name']) . '</p>'
            . '<p><strong>Email:</strong> ' . e($data['email']) . '</p>'
            . '<p><strong>Phone:</strong> ' . e($data['phone']) . '</p>'
            . '<p><strong>Company:</strong> ' . e((string) $data['company']) . '</p>'
            . '<p><strong>Budget:</strong> ' . e((string) $data['budget']) . '</p>'
            . '<p><strong>Timeline:</strong> ' . e((string) $data['timeline']) . '</p>'
            . '<p><strong>Details:</strong></p><p>' . nl2br(e($data['message'])) . '</p>';
        Mailer::send((string) $to, 'New quotation request from ' . $data['name'], $body, $data['email']);

        flash('success', 'Thank you, ' . $data['name'] . '. Your quotation request has been received. Our team will contact you shortly.');
        $this->redirect('request-quotation');
    }
}
