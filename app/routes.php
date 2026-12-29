<?php
declare(strict_types=1);

use App\Core\Router;

/**
 * AATech Integrated Solutions Ltd - route definitions.
 * Returns a callable that registers all routes on the router.
 */
return static function (Router $r): void {

    /* ------------------------------------------------------------------
     | Public website
     * ---------------------------------------------------------------- */
    $r->get('/',                    'HomeController@index');
    $r->get('/about',               'AboutController@index');
    $r->get('/services',            'ServiceController@index');
    $r->get('/services/{slug}',     'ServiceController@show');
    $r->get('/projects',            'ProjectController@index');
    $r->get('/projects/{slug}',     'ProjectController@show');
    $r->get('/technology',          'TechnologyController@index');
    $r->get('/blog',                'BlogController@index');
    $r->get('/blog/{slug}',         'BlogController@show');
    $r->get('/contact',             'ContactController@show');
    $r->post('/contact',            'ContactController@store');
    $r->get('/request-quotation',   'QuoteController@show');
    $r->post('/request-quotation',  'QuoteController@store');
    $r->get('/privacy-policy',      'PageController@privacy');
    $r->get('/terms-and-conditions','PageController@terms');
    $r->get('/sitemap.xml',         'SeoController@sitemap');
    $r->get('/robots.txt',          'SeoController@robots');

    /* ------------------------------------------------------------------
     | Admin authentication
     * ---------------------------------------------------------------- */
    $r->get('/admin/login',              'Admin\AuthController@showLogin');
    $r->post('/admin/login',             'Admin\AuthController@login');
    $r->post('/admin/logout',            'Admin\AuthController@logout');
    $r->get('/admin/forgot-password',    'Admin\AuthController@showForgot');
    $r->post('/admin/forgot-password',   'Admin\AuthController@sendReset');
    $r->get('/admin/reset-password/{token}', 'Admin\AuthController@showReset');
    $r->post('/admin/reset-password',    'Admin\AuthController@reset');

    /* ------------------------------------------------------------------
     | Admin dashboard
     * ---------------------------------------------------------------- */
    $r->get('/admin',                    'Admin\DashboardController@index');
    $r->get('/admin/profile',            'Admin\ProfileController@edit');
    $r->post('/admin/profile',           'Admin\ProfileController@update');
    $r->post('/admin/profile/password',  'Admin\ProfileController@updatePassword');

    /* Projects */
    $r->get('/admin/projects',                       'Admin\ProjectController@index');
    $r->get('/admin/projects/create',                'Admin\ProjectController@create');
    $r->post('/admin/projects',                      'Admin\ProjectController@store');
    $r->get('/admin/projects/{id}/edit',             'Admin\ProjectController@edit');
    $r->post('/admin/projects/{id}',                 'Admin\ProjectController@update');
    $r->post('/admin/projects/{id}/delete',          'Admin\ProjectController@destroy');
    $r->post('/admin/projects/{id}/publish',         'Admin\ProjectController@togglePublish');
    $r->post('/admin/projects/{id}/feature',         'Admin\ProjectController@toggleFeature');
    $r->post('/admin/projects/{id}/images/{imageId}/delete', 'Admin\ProjectController@deleteImage');
    $r->post('/admin/projects/{id}/videos/{videoId}/delete', 'Admin\ProjectController@deleteVideo');

    /* Services */
    $r->get('/admin/services',                'Admin\ServiceController@index');
    $r->get('/admin/services/create',         'Admin\ServiceController@create');
    $r->post('/admin/services',               'Admin\ServiceController@store');
    $r->post('/admin/services/reorder',       'Admin\ServiceController@reorder');
    $r->get('/admin/services/{id}/edit',      'Admin\ServiceController@edit');
    $r->post('/admin/services/{id}',          'Admin\ServiceController@update');
    $r->post('/admin/services/{id}/delete',   'Admin\ServiceController@destroy');
    $r->post('/admin/services/{id}/publish',  'Admin\ServiceController@togglePublish');

    /* Blog */
    $r->get('/admin/blog',                    'Admin\PostController@index');
    $r->get('/admin/blog/create',             'Admin\PostController@create');
    $r->post('/admin/blog',                   'Admin\PostController@store');
    $r->get('/admin/blog/{id}/edit',          'Admin\PostController@edit');
    $r->post('/admin/blog/{id}',              'Admin\PostController@update');
    $r->post('/admin/blog/{id}/delete',       'Admin\PostController@destroy');
    $r->post('/admin/blog/{id}/publish',      'Admin\PostController@togglePublish');

    /* Content management */
    $r->get('/admin/content/homepage',        'Admin\ContentController@homepage');
    $r->post('/admin/content/homepage',       'Admin\ContentController@saveHomepage');
    $r->get('/admin/content/company',         'Admin\ContentController@company');
    $r->post('/admin/content/company',        'Admin\ContentController@saveCompany');
    $r->get('/admin/content/contact',         'Admin\ContentController@contact');
    $r->post('/admin/content/contact',        'Admin\ContentController@saveContact');
    $r->get('/admin/content/social',          'Admin\ContentController@social');
    $r->post('/admin/content/social',         'Admin\ContentController@saveSocial');
    $r->get('/admin/content/pages',           'Admin\ContentController@pages');
    $r->get('/admin/content/pages/{slug}',    'Admin\ContentController@editPage');
    $r->post('/admin/content/pages/{slug}',   'Admin\ContentController@savePage');

    /* Testimonials */
    $r->get('/admin/testimonials',                  'Admin\TestimonialController@index');
    $r->post('/admin/testimonials',                 'Admin\TestimonialController@store');
    $r->get('/admin/testimonials/{id}/edit',        'Admin\TestimonialController@edit');
    $r->post('/admin/testimonials/{id}',            'Admin\TestimonialController@update');
    $r->post('/admin/testimonials/{id}/delete',     'Admin\TestimonialController@destroy');
    $r->post('/admin/testimonials/{id}/publish',    'Admin\TestimonialController@togglePublish');

    /* Categories */
    $r->get('/admin/categories',                'Admin\CategoryController@index');
    $r->post('/admin/categories',               'Admin\CategoryController@store');
    $r->post('/admin/categories/{id}',          'Admin\CategoryController@update');
    $r->post('/admin/categories/{id}/delete',   'Admin\CategoryController@destroy');

    /* Enquiries */
    $r->get('/admin/enquiries',                 'Admin\EnquiryController@index');
    $r->get('/admin/enquiries/{id}',            'Admin\EnquiryController@show');
    $r->post('/admin/enquiries/{id}/status',    'Admin\EnquiryController@updateStatus');
    $r->post('/admin/enquiries/{id}/reply',     'Admin\EnquiryController@reply');
    $r->post('/admin/enquiries/{id}/delete',    'Admin\EnquiryController@destroy');

    /* Users / administrators (admin role only) */
    $r->get('/admin/users',                  'Admin\UserController@index');
    $r->get('/admin/users/create',           'Admin\UserController@create');
    $r->post('/admin/users',                 'Admin\UserController@store');
    $r->get('/admin/users/{id}/edit',        'Admin\UserController@edit');
    $r->post('/admin/users/{id}',            'Admin\UserController@update');
    $r->post('/admin/users/{id}/delete',     'Admin\UserController@destroy');
    $r->post('/admin/users/{id}/toggle',     'Admin\UserController@toggleActive');
};
