<?php
declare(strict_types=1);

namespace App\Controllers\Admin;

use App\Core\Auth;
use App\Core\Controller;
use App\Core\Database;
use App\Models\Activity;
use App\Models\Enquiry;
use App\Models\Project;

final class DashboardController extends Controller
{
    public function index(): void
    {
        Auth::requireLogin();

        $projectCounts = [
            'total'     => (int) Database::scalar('SELECT COUNT(*) FROM projects'),
            'published' => (int) Database::scalar("SELECT COUNT(*) FROM projects WHERE status = 'published'"),
            'draft'     => (int) Database::scalar("SELECT COUNT(*) FROM projects WHERE status = 'draft'"),
            'featured'  => (int) Database::scalar('SELECT COUNT(*) FROM projects WHERE is_featured = 1'),
        ];

        $this->view('admin/dashboard', [
            'pageTitle'    => 'Dashboard',
            'projectStats' => $projectCounts,
            'enquiryStats' => (new Enquiry())->counts(),
            'serviceCount' => (int) Database::scalar('SELECT COUNT(*) FROM services'),
            'postCount'    => (int) Database::scalar('SELECT COUNT(*) FROM posts'),
            'recentPosts'  => (new Project())->latest(5),
            'recentEnquiries' => (new Enquiry())->recent(5),
            'activities'   => Activity::recent(8),
        ], 'layouts/admin');
    }
}
