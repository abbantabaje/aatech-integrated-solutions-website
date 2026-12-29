<?php
declare(strict_types=1);

namespace App\Controllers;

use App\Core\Controller;
use App\Core\View;
use App\Models\Page;

final class PageController extends Controller
{
    public function privacy(): void
    {
        $this->render('privacy-policy', 'Privacy Policy');
    }

    public function terms(): void
    {
        $this->render('terms-and-conditions', 'Terms and Conditions');
    }

    private function render(string $slug, string $fallbackTitle): void
    {
        $page = (new Page())->bySlug($slug);
        if (!$page) {
            http_response_code(404);
            echo View::render('errors/404');
            return;
        }

        $this->view('pages/legal', [
            'pageTitle'       => $page['title'] ?: $fallbackTitle,
            'metaDescription' => excerpt($page['content'], 150),
            'title'           => $page['title'] ?: $fallbackTitle,
            'body'            => $page['content'],
            'updatedAt'       => $page['updated_at'],
        ]);
    }
}
