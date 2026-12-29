<?php
declare(strict_types=1);

namespace App\Controllers\Admin;

use App\Core\Auth;
use App\Core\Controller;
use App\Core\Uploader;
use App\Models\Activity;
use App\Models\Page;
use App\Models\Setting;

final class ContentController extends Controller
{
    /* ---------------------------------------------------------------- Home */
    public function homepage(): void
    {
        Auth::requireLogin();
        $this->view('admin/content/homepage', ['pageTitle' => 'Homepage Content'], 'layouts/admin');
    }

    public function saveHomepage(): void
    {
        Auth::requireLogin();
        $this->requireCsrf();

        $values = [
            'hero_eyebrow'  => $this->input('hero_eyebrow'),
            'hero_title'    => $this->input('hero_title'),
            'hero_subtitle' => $this->input('hero_subtitle'),
            'about_intro'   => $this->input('about_intro'),
            'stat_projects' => $this->input('stat_projects'),
            'stat_clients'  => $this->input('stat_clients'),
            'stat_years'    => $this->input('stat_years'),
            'stat_support'  => $this->input('stat_support'),
            'why_choose'    => $this->buildRepeater('why_title', 'why_text'),
            'process_steps' => $this->buildRepeater('process_title', 'process_text'),
        ];

        $this->storeImage('hero_image', 'hero_image', 'company');

        Setting::setMany($values);
        Activity::log('content_homepage_updated', 'settings', null, 'Homepage content updated');
        flash('success', 'Homepage content saved.');
        $this->redirect('admin/content/homepage');
    }

    /* --------------------------------------------------------------- Company */
    public function company(): void
    {
        Auth::requireLogin();
        $this->view('admin/content/company', ['pageTitle' => 'Company Information'], 'layouts/admin');
    }

    public function saveCompany(): void
    {
        Auth::requireLogin();
        $this->requireCsrf();

        Setting::setMany([
            'company_name'       => $this->input('company_name'),
            'company_short_name' => $this->input('company_short_name'),
            'company_tagline'    => $this->input('company_tagline'),
            'company_rc'         => $this->input('company_rc'),
            'company_type'       => $this->input('company_type'),
            'company_reg_date'   => $this->input('company_reg_date'),
            'company_status'     => $this->input('company_status'),
            'company_country'    => $this->input('company_country'),
            'company_state'      => $this->input('company_state'),
            'company_address'    => $this->input('company_address'),
            'director_name'      => $this->input('director_name'),
            'about_mission'      => $this->input('about_mission'),
            'about_vision'       => $this->input('about_vision'),
            'meta_description'   => $this->input('meta_description'),
            'meta_keywords'      => $this->input('meta_keywords'),
        ]);

        $this->storeImage('logo', 'logo', 'company');
        $this->storeImage('about_image', 'about_image', 'company');
        $this->storeImage('favicon', 'favicon', 'company');

        Activity::log('content_company_updated', 'settings', null, 'Company information updated');
        flash('success', 'Company information saved.');
        $this->redirect('admin/content/company');
    }

    /* --------------------------------------------------------------- Contact */
    public function contact(): void
    {
        Auth::requireLogin();
        $this->view('admin/content/contact', ['pageTitle' => 'Contact Information'], 'layouts/admin');
    }

    public function saveContact(): void
    {
        Auth::requireLogin();
        $this->requireCsrf();

        Setting::setMany([
            'company_email'    => $this->input('company_email'),
            'company_phone'    => $this->input('company_phone'),
            'company_whatsapp' => $this->input('company_whatsapp'),
            'contact_hours'    => $this->input('contact_hours'),
            'company_address'  => $this->input('company_address'),
            'map_embed'        => $this->input('map_embed'),
        ]);

        Activity::log('content_contact_updated', 'settings', null, 'Contact information updated');
        flash('success', 'Contact information saved.');
        $this->redirect('admin/content/contact');
    }

    /* ---------------------------------------------------------------- Social */
    public function social(): void
    {
        Auth::requireLogin();
        $this->view('admin/content/social', ['pageTitle' => 'Social Links'], 'layouts/admin');
    }

    public function saveSocial(): void
    {
        Auth::requireLogin();
        $this->requireCsrf();

        Setting::setMany([
            'social_facebook'  => $this->input('social_facebook'),
            'social_twitter'   => $this->input('social_twitter'),
            'social_linkedin'  => $this->input('social_linkedin'),
            'social_instagram' => $this->input('social_instagram'),
            'social_github'    => $this->input('social_github'),
        ]);

        Activity::log('content_social_updated', 'settings', null, 'Social links updated');
        flash('success', 'Social links saved.');
        $this->redirect('admin/content/social');
    }

    /* ----------------------------------------------------------------- Pages */
    public function pages(): void
    {
        Auth::requireLogin();
        $this->view('admin/content/pages', [
            'pageTitle' => 'Legal Pages',
            'pages'     => (new Page())->all('id ASC'),
        ], 'layouts/admin');
    }

    public function editPage(string $slug): void
    {
        Auth::requireLogin();
        $page = (new Page())->bySlug($slug);
        if (!$page) {
            http_response_code(404);
            echo \App\Core\View::render('errors/404');
            return;
        }
        $this->view('admin/content/page-form', ['pageTitle' => 'Edit Page', 'page' => $page], 'layouts/admin');
    }

    public function savePage(string $slug): void
    {
        Auth::requireLogin();
        $this->requireCsrf();
        $page = (new Page())->bySlug($slug);
        if ($page) {
            (new Page())->update((int) $page['id'], [
                'title'   => $this->input('title', $page['title']),
                'content' => $_POST['content'] ?? '',
            ]);
            Activity::log('content_page_updated', 'page', (int) $page['id'], 'Updated page: ' . $slug);
            flash('success', 'Page updated.');
        }
        $this->redirect('admin/content/pages');
    }

    /* ------------------------------------------------------------------ util */

    private function buildRepeater(string $titleKey, string $textKey): string
    {
        $titles = $_POST[$titleKey] ?? [];
        $texts  = $_POST[$textKey] ?? [];
        $items  = [];
        if (is_array($titles)) {
            foreach ($titles as $i => $title) {
                $title = trim((string) $title);
                $text  = trim((string) ($texts[$i] ?? ''));
                if ($title === '' && $text === '') {
                    continue;
                }
                $items[] = ['title' => $title, 'text' => $text];
            }
        }
        return json_encode($items, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE) ?: '[]';
    }

    private function storeImage(string $field, string $settingKey, string $folder): void
    {
        if (empty($_FILES[$field]['name'])) {
            return;
        }
        $path = Uploader::image($_FILES[$field], $folder);
        $previous = (string) setting($settingKey, '');
        if ($previous !== '') {
            Uploader::remove($previous);
        }
        Setting::set($settingKey, $path);
    }
}
