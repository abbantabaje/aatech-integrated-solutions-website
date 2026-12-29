<?php
declare(strict_types=1);

namespace App\Controllers;

use App\Core\Controller;

final class AboutController extends Controller
{
    public function index(): void
    {
        $this->view('pages/about', [
            'pageTitle'       => 'About Us',
            'metaDescription' => 'Learn about ' . setting('company_name', APP_NAME) . ', a registered Nigerian technology company.',
        ]);
    }
}
