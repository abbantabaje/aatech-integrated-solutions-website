<?php
declare(strict_types=1);

namespace App\Controllers\Admin;

use App\Core\Auth;
use App\Core\Controller;
use App\Core\Database;
use App\Core\Uploader;
use App\Models\Activity;
use App\Models\Category;
use App\Models\Project;

final class ProjectController extends Controller
{
    private Project $projects;

    public function __construct()
    {
        $this->projects = new Project();
    }

    public function index(): void
    {
        Auth::requireLogin();
        $page   = max(1, (int) ($_GET['page'] ?? 1));
        $status = isset($_GET['status']) ? (string) $_GET['status'] : null;
        $result = $this->projects->adminList($status, $page, 15);

        $this->view('admin/projects/index', [
            'pageTitle' => 'Projects',
            'result'    => $result,
            'status'    => $status,
        ], 'layouts/admin');
    }

    public function create(): void
    {
        Auth::requireLogin();
        $this->view('admin/projects/form', [
            'pageTitle'  => 'Add Project',
            'project'    => null,
            'images'     => [],
            'videos'     => [],
            'categories' => (new Category())->projectCategories(),
        ], 'layouts/admin');
    }

    public function store(): void
    {
        Auth::requireLogin();
        $this->requireCsrf();

        [$errors, $data] = $this->validateInput($_POST);

        if ($errors) {
            $this->failWith($errors, $_POST, 'admin/projects/create');
        }

        $data['slug'] = $this->uniqueSlug($data['slug'] ?: $data['title']);

        try {
            $id = $this->projects->create($data);
            $this->handleUploads($id, 'projects');
        } catch (\RuntimeException $e) {
            flash('error', $e->getMessage());
            $this->redirect('admin/projects/create');
        }

        Activity::log('project_created', 'project', $id, 'Created project: ' . $data['title']);
        flash('success', 'Project created successfully.');
        $this->redirect('admin/projects/' . $id . '/edit');
    }

    public function edit(string $id): void
    {
        Auth::requireLogin();
        $project = $this->projects->withDetails((int) $id);
        if (!$project) {
            http_response_code(404);
            echo \App\Core\View::render('errors/404');
            return;
        }

        $this->view('admin/projects/form', [
            'pageTitle'  => 'Edit Project',
            'project'    => $project,
            'images'     => $project['images'],
            'videos'     => $project['videos'],
            'categories' => (new Category())->projectCategories(),
        ], 'layouts/admin');
    }

    public function update(string $id): void
    {
        Auth::requireLogin();
        $this->requireCsrf();

        $project = $this->projects->find((int) $id);
        if (!$project) {
            http_response_code(404);
            echo \App\Core\View::render('errors/404');
            return;
        }

        [$errors, $data] = $this->validateInput($_POST);
        if ($errors) {
            $this->failWith($errors, $_POST, 'admin/projects/' . $id . '/edit');
        }

        $data['slug'] = $this->uniqueSlug($data['slug'] ?: $data['title'], (int) $id);

        try {
            $this->projects->update((int) $id, $data);
            $this->handleUploads((int) $id, 'projects');
        } catch (\RuntimeException $e) {
            flash('error', $e->getMessage());
            $this->redirect('admin/projects/' . $id . '/edit');
        }

        Activity::log('project_updated', 'project', (int) $id, 'Updated project: ' . $data['title']);
        flash('success', 'Project updated successfully.');
        $this->redirect('admin/projects/' . $id . '/edit');
    }

    public function destroy(string $id): void
    {
        Auth::requireLogin();
        Auth::requireAdmin();
        $this->requireCsrf();

        $project = $this->projects->find((int) $id);
        if ($project) {
            foreach (Database::all('SELECT file_path FROM project_images WHERE project_id = ?', [(int) $id]) as $image) {
                Uploader::remove($image['file_path']);
            }
            foreach (Database::all('SELECT file_path FROM project_videos WHERE project_id = ?', [(int) $id]) as $video) {
                if (!empty($video['file_path'])) {
                    Uploader::remove($video['file_path']);
                }
            }
            $this->projects->delete((int) $id);
            Activity::log('project_deleted', 'project', (int) $id, 'Deleted project: ' . $project['title']);
            flash('success', 'Project deleted.');
        }
        $this->redirect('admin/projects');
    }

    public function togglePublish(string $id): void
    {
        Auth::requireLogin();
        $this->requireCsrf();
        $project = $this->projects->find((int) $id);
        if ($project) {
            $status = $project['status'] === 'published' ? 'draft' : 'published';
            $this->projects->update((int) $id, ['status' => $status]);
            Activity::log('project_status_changed', 'project', (int) $id, 'Status changed to ' . $status);
            flash('success', 'Project ' . ($status === 'published' ? 'published' : 'moved to draft') . '.');
        }
        $this->redirect('admin/projects');
    }

    public function toggleFeature(string $id): void
    {
        Auth::requireLogin();
        $this->requireCsrf();
        $project = $this->projects->find((int) $id);
        if ($project) {
            $featured = (int) $project['is_featured'] === 1 ? 0 : 1;
            $this->projects->update((int) $id, ['is_featured' => $featured]);
            Activity::log('project_feature_changed', 'project', (int) $id, 'Featured: ' . $featured);
            flash('success', $featured ? 'Project marked as featured.' : 'Project removed from featured.');
        }
        $this->redirect('admin/projects');
    }

    public function deleteImage(string $id, string $imageId): void
    {
        Auth::requireLogin();
        $this->requireCsrf();
        $image = Database::one('SELECT * FROM project_images WHERE id = ? AND project_id = ?', [(int) $imageId, (int) $id]);
        if ($image) {
            Uploader::remove($image['file_path']);
            Database::delete('project_images', 'id = ?', [(int) $imageId]);
            flash('success', 'Image removed.');
        }
        $this->redirect('admin/projects/' . $id . '/edit');
    }

    public function deleteVideo(string $id, string $videoId): void
    {
        Auth::requireLogin();
        $this->requireCsrf();
        $video = Database::one('SELECT * FROM project_videos WHERE id = ? AND project_id = ?', [(int) $videoId, (int) $id]);
        if ($video) {
            if (!empty($video['file_path'])) {
                Uploader::remove($video['file_path']);
            }
            Database::delete('project_videos', 'id = ?', [(int) $videoId]);
            flash('success', 'Video removed.');
        }
        $this->redirect('admin/projects/' . $id . '/edit');
    }

    /* ------------------------------------------------------------------ */

    private function validateInput(array $input): array
    {
        [$errors, $data] = $this->validate($input, [
            'title'             => 'required|min:3|max:190',
            'short_description' => 'max:300',
            'technologies'      => 'max:500',
            'client_name'       => 'max:190',
            'location'          => 'max:190',
            'live_url'          => 'url|max:300',
            'github_url'        => 'url|max:300',
            'completion_date'   => 'max:20',
            'meta_description'  => 'max:300',
        ]);

        $validCategories = array_map('intval', array_column((new Category())->projectCategories(), 'id'));
        $categoryId = isset($input['category_id']) && $input['category_id'] !== '' ? (int) $input['category_id'] : null;
        if ($categoryId !== null && !in_array($categoryId, $validCategories, true)) {
            $errors['category_id'] = 'Please choose a valid project category.';
        }

        $status = in_array(($input['status'] ?? ''), ['draft', 'published'], true) ? $input['status'] : 'draft';
        $date   = !empty($input['completion_date']) && strtotime((string) $input['completion_date'])
            ? date('Y-m-d', strtotime((string) $input['completion_date']))
            : null;

        return [$errors, [
            'title'             => $data['title'],
            'slug'              => slugify((string) ($input['slug'] ?? '') ?: $data['title']),
            'category_id'       => $categoryId,
            'short_description' => $input['short_description'] ?? null,
            'description'       => $input['description'] ?? '',
            'technologies'      => $input['technologies'] ?? null,
            'client_name'       => ($input['client_name'] ?? '') ?: null,
            'client_authorised' => isset($input['client_authorised']) ? 1 : 0,
            'location'          => ($input['location'] ?? '') ?: null,
            'completion_date'   => $date,
            'live_url'          => ($input['live_url'] ?? '') ?: null,
            'github_url'        => ($input['github_url'] ?? '') ?: null,
            'status'            => $status,
            'is_featured'       => isset($input['is_featured']) ? 1 : 0,
            'is_demo'           => isset($input['is_demo']) ? 1 : 0,
            'meta_title'        => $input['meta_title'] ?? null,
            'meta_description'  => $input['meta_description'] ?? null,
        ]];
    }

    private function uniqueSlug(string $base, ?int $ignoreId = null): string
    {
        $slug  = slugify($base);
        $try   = $slug;
        $i     = 2;
        while (true) {
            $existing = Database::one('SELECT id FROM projects WHERE slug = ? LIMIT 1', [$try]);
            if (!$existing || ($ignoreId !== null && (int) $existing['id'] === $ignoreId)) {
                return $try;
            }
            $try = $slug . '-' . $i++;
        }
    }

    private function handleUploads(int $projectId, string $folder): void
    {
        // Multiple images: <input type="file" name="images[]" multiple>
        if (!empty($_FILES['images']['name'][0])) {
            $count = count($_FILES['images']['name']);
            for ($i = 0; $i < $count; $i++) {
                if ((int) $_FILES['images']['error'][$i] === UPLOAD_ERR_NO_FILE) {
                    continue;
                }
                $file = [
                    'name'     => $_FILES['images']['name'][$i],
                    'type'     => $_FILES['images']['type'][$i],
                    'tmp_name' => $_FILES['images']['tmp_name'][$i],
                    'error'    => $_FILES['images']['error'][$i],
                    'size'     => $_FILES['images']['size'][$i],
                ];
                $path = Uploader::image($file, $folder);
                Database::insert('project_images', ['project_id' => $projectId, 'file_path' => $path]);
            }
        }

        // Video upload (single) and/or embed URL.
        if (!empty($_FILES['video']['name'])) {
            $path = Uploader::video($_FILES['video'], 'projects/videos');
            Database::insert('project_videos', [
                'project_id' => $projectId,
                'title'      => $this->input('video_title') ?: null,
                'file_path'  => $path,
            ]);
        }

        $embed = (string) $this->input('video_embed_url');
        if ($embed !== '') {
            Database::insert('project_videos', [
                'project_id' => $projectId,
                'title'      => $this->input('video_title') ?: null,
                'embed_url'  => mb_substr($embed, 0, 300),
            ]);
        }
    }
}
