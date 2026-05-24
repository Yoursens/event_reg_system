<?php

use App\Controllers\Api\AdminApiController;
use App\Controllers\Api\AuthApiController;
use App\Controllers\Api\UserApiController;

/*
|--------------------------------------------------------------------------
| WEB ROUTES
|--------------------------------------------------------------------------
*/

$routes->setAutoRoute(false); // ← ADDED: prevents CI4 from guessing routes

$routes->get('/', 'Home::index');

/*
|--------------------------------------------------------------------------
| AUTH
|--------------------------------------------------------------------------
*/
$routes->get('auth/login',         'Auth::login');
$routes->post('auth/attemptLogin', 'Auth::attemptLogin');
$routes->get('auth/logout',        'Auth::logout');
$routes->post('auth/logout',       'Auth::logout');
$routes->get('auth/debug',         'Auth::debugLogin');

/*
|--------------------------------------------------------------------------
| USER ROUTES
|--------------------------------------------------------------------------
*/
$routes->group('user', ['filter' => 'auth'], function ($routes) {

    // Dashboard
    $routes->get('dashboard', 'User\Dashboard::index');

    // Profile
    $routes->get('profile',  'User\Dashboard::profile');
    $routes->post('profile', 'User\Dashboard::updateProfile');
    $routes->put('profile',  'User\Dashboard::updateProfile');

    // Events
    $routes->get('events',             'User\Dashboard::events');
    $routes->get('events/(:num)',      'User\Dashboard::eventDetail/$1');

    // Register for event
    $routes->post('events/register/(:num)', 'User\Registrations::register/$1');

    // Registrations
    $routes->get('registrations',                'User\Dashboard::registrations');
    $routes->get('registrations/(:num)',         'User\Registrations::show/$1');
    $routes->post('registrations/cancel/(:num)', 'User\Registrations::cancel/$1');
    $routes->delete('registrations/(:num)',      'User\Registrations::cancel/$1');

    // ✦ API Explorer
    $routes->get('api-explorer', 'User\Dashboard::apiExplorer');
});

/*
|--------------------------------------------------------------------------
| DASHBOARD ALIASES
|--------------------------------------------------------------------------
*/
$routes->get('dashboard',                'User\Dashboard::index',         ['filter' => 'auth']);
$routes->get('dashboard/profile',        'User\Dashboard::profile',       ['filter' => 'auth']);
$routes->post('dashboard/profile',       'User\Dashboard::updateProfile', ['filter' => 'auth']);
$routes->put('dashboard/profile',        'User\Dashboard::updateProfile', ['filter' => 'auth']);
$routes->get('dashboard/events',         'User\Dashboard::events',        ['filter' => 'auth']);
$routes->get('dashboard/registrations',  'User\Dashboard::registrations', ['filter' => 'auth']);
$routes->get('dashboard/api-explorer',   'User\Dashboard::apiExplorer',   ['filter' => 'auth']);

/*
|--------------------------------------------------------------------------
| ADMIN ROUTES
|--------------------------------------------------------------------------
*/
$routes->group('admin', ['filter' => 'auth'], function ($routes) {

    /*
    |----------------------------------------------------------------------
    | Dashboard
    |----------------------------------------------------------------------
    */
    $routes->get('/',          'Admin\Dashboard::index');
    $routes->get('dashboard',  'Admin\Dashboard::index');

    /*
    |----------------------------------------------------------------------
    | USERS
    |----------------------------------------------------------------------
    */
    $routes->get('users',                 'Admin\Users::index');
    $routes->get('users/new',             'Admin\Users::new');
    $routes->post('users',                'Admin\Users::create');

    $routes->get('users/(:num)',          'Admin\Users::show/$1');
    $routes->get('users/(:num)/edit',     'Admin\Users::edit/$1');

    $routes->post('users/(:num)',         'Admin\Users::update/$1');
    $routes->put('users/(:num)',          'Admin\Users::update/$1');
    $routes->patch('users/(:num)',        'Admin\Users::update/$1');

    $routes->get('users/(:num)/delete',   'Admin\Users::delete/$1');
    $routes->delete('users/(:num)',       'Admin\Users::delete/$1');

    /*
    |----------------------------------------------------------------------
    | EVENTS
    |----------------------------------------------------------------------
    */
    $routes->get('events',                 'Admin\Events::index');
    $routes->get('events/new',             'Admin\Events::new');
    $routes->post('events',                'Admin\Events::create');

    $routes->get('events/(:num)',          'Admin\Events::show/$1');
    $routes->get('events/(:num)/edit',     'Admin\Events::edit/$1');

    $routes->post('events/(:num)',         'Admin\Events::update/$1');
    $routes->put('events/(:num)',          'Admin\Events::update/$1');
    $routes->patch('events/(:num)',        'Admin\Events::update/$1');

    $routes->get('events/(:num)/delete',   'Admin\Events::delete/$1');
    $routes->delete('events/(:num)',       'Admin\Events::delete/$1');

    /*
    |----------------------------------------------------------------------
    | REGISTRATIONS
    |----------------------------------------------------------------------
    */
    $routes->get('registrations',                 'Admin\Registrations::index');
    $routes->get('registrations/new',             'Admin\Registrations::new');
    $routes->post('registrations',                'Admin\Registrations::create');

    $routes->get('registrations/(:num)',          'Admin\Registrations::show/$1');
    $routes->get('registrations/(:num)/edit',     'Admin\Registrations::edit/$1');

    $routes->post('registrations/(:num)',         'Admin\Registrations::update/$1');
    $routes->put('registrations/(:num)',          'Admin\Registrations::update/$1');
    $routes->patch('registrations/(:num)',        'Admin\Registrations::update/$1');

    $routes->get('registrations/(:num)/delete',   'Admin\Registrations::delete/$1');
    $routes->delete('registrations/(:num)',       'Admin\Registrations::delete/$1');

    /*
    |----------------------------------------------------------------------
    | ATTENDANCE
    |----------------------------------------------------------------------
    */
    $routes->get('attendance',                  'Admin\Attendance::index');
    $routes->get('attendance/list/(:num)',       'Admin\Attendance::list/$1');

    $routes->post('attendance/checkIn/(:num)',   'Admin\Attendance::checkIn/$1');
    $routes->put('attendance/checkIn/(:num)',    'Admin\Attendance::checkIn/$1');

    $routes->post('attendance/checkOut/(:num)',  'Admin\Attendance::checkOut/$1');
    $routes->put('attendance/checkOut/(:num)',   'Admin\Attendance::checkOut/$1');

    $routes->get('attendance/report/(:num)',     'Admin\Attendance::report/$1');

    /*
    |----------------------------------------------------------------------
    | CATEGORIES
    |----------------------------------------------------------------------
    */
    $routes->get('categories',                 'Admin\Categories::index');
    $routes->get('categories/new',             'Admin\Categories::new');
    $routes->post('categories',                'Admin\Categories::create');

    $routes->get('categories/(:num)',          'Admin\Categories::show/$1');
    $routes->get('categories/(:num)/edit',     'Admin\Categories::edit/$1');

    $routes->post('categories/(:num)',         'Admin\Categories::update/$1');
    $routes->put('categories/(:num)',          'Admin\Categories::update/$1');
    $routes->patch('categories/(:num)',        'Admin\Categories::update/$1');

    $routes->get('categories/(:num)/delete',   'Admin\Categories::delete/$1');
    $routes->delete('categories/(:num)',       'Admin\Categories::delete/$1');

    /*
    |----------------------------------------------------------------------
    | REPORTS
    |----------------------------------------------------------------------
    */
    $routes->get('reports',               'Admin\Reports::index');
    $routes->get('reports/events',        'Admin\Reports::events');
    $routes->get('reports/registrations', 'Admin\Reports::registrations');
    $routes->get('reports/attendance',    'Admin\Reports::attendance');
    $routes->get('reports/users',         'Admin\Reports::users');
});

/*
|--------------------------------------------------------------------------
| API ROUTES  ·  Base: /api/v1
|--------------------------------------------------------------------------
*/
$routes->group('api/v1', ['namespace' => 'App\Controllers\Api'], function ($routes) {

    // ── CORS preflight ────────────────────────────────────────────────────
    $routes->options('(:any)', 'AuthApiController::options');

    /*
    |----------------------------------------------------------------------
    | AUTH  (public)
    |----------------------------------------------------------------------
    */
    $routes->group('auth', function ($routes) {

        $routes->post('login',    'AuthApiController::login');
        $routes->post('register', 'AuthApiController::register');

        $routes->post('logout',   'AuthApiController::logout',  ['filter' => 'api_auth']);
        $routes->get('logout',    'AuthApiController::logout',  ['filter' => 'api_auth']);

        $routes->get('me',        'AuthApiController::me',      ['filter' => 'api_auth']);

        $routes->post('refresh',  'AuthApiController::refresh', ['filter' => 'api_auth']);
    });

    /*
    |----------------------------------------------------------------------
    | USER  (requires api_auth)
    |----------------------------------------------------------------------
    */
    $routes->group('user', ['filter' => 'api_auth'], function ($routes) {

        $routes->get('dashboard', 'UserApiController::dashboard');

        $routes->get('profile',   'UserApiController::profile');
        $routes->post('profile',  'UserApiController::updateProfile');
        $routes->put('profile',   'UserApiController::updateProfile');
        $routes->patch('profile', 'UserApiController::updateProfile');

        $routes->post('password', 'UserApiController::changePassword');
        $routes->put('password',  'UserApiController::changePassword');

        $routes->get('events',        'UserApiController::events');
        $routes->get('events/(:num)', 'UserApiController::eventDetail/$1');

        $routes->get('registrations',                 'UserApiController::myRegistrations');
        $routes->post('registrations',                'UserApiController::register');
        $routes->get('registrations/(:num)',          'UserApiController::registrationDetail/$1');
        $routes->delete('registrations/(:num)',       'UserApiController::cancelRegistration/$1');
        $routes->post('registrations/(:num)/cancel',  'UserApiController::cancelRegistration/$1');
    });

    /*
    |----------------------------------------------------------------------
    | ADMIN  (requires api_auth + admin role checked inside controller)
    |----------------------------------------------------------------------
    */
    $routes->group('admin', ['filter' => 'api_auth'], function ($routes) {

        $routes->get('dashboard', 'AdminApiController::dashboard');
        $routes->get('stats',     'AdminApiController::stats');

        // Users
        $routes->get('users',           'AdminApiController::userIndex');
        $routes->get('users/(:num)',     'AdminApiController::userShow/$1');
        $routes->post('users',          'AdminApiController::userCreate');
        $routes->put('users/(:num)',     'AdminApiController::userUpdate/$1');
        $routes->patch('users/(:num)',   'AdminApiController::userUpdate/$1');
        $routes->delete('users/(:num)', 'AdminApiController::userDelete/$1');

        // Events
        $routes->get('events',            'AdminApiController::eventIndex');
        $routes->get('events/(:num)',     'AdminApiController::eventShow/$1');
        $routes->post('events',           'AdminApiController::eventCreate');
        $routes->put('events/(:num)',     'AdminApiController::eventUpdate/$1');
        $routes->patch('events/(:num)',   'AdminApiController::eventUpdate/$1');
        $routes->delete('events/(:num)', 'AdminApiController::eventDelete/$1');

        // Registrations
        $routes->get('registrations',                      'AdminApiController::registrationIndex');
        $routes->get('registrations/(:num)',               'AdminApiController::registrationShow/$1');
        $routes->post('registrations',                     'AdminApiController::registrationCreate');
        $routes->put('registrations/(:num)',               'AdminApiController::registrationUpdate/$1');
        $routes->patch('registrations/(:num)',             'AdminApiController::registrationUpdate/$1');
        $routes->post('registrations/(:num)/status',       'AdminApiController::registrationUpdateStatus/$1');
        $routes->put('registrations/(:num)/status',        'AdminApiController::registrationUpdateStatus/$1');
        $routes->patch('registrations/(:num)/status',      'AdminApiController::registrationUpdateStatus/$1');
        $routes->delete('registrations/(:num)',            'AdminApiController::registrationDelete/$1');

        // Categories
        $routes->get('categories',            'AdminApiController::categoryIndex');
        $routes->get('categories/(:num)',     'AdminApiController::categoryShow/$1');
        $routes->post('categories',           'AdminApiController::categoryCreate');
        $routes->put('categories/(:num)',     'AdminApiController::categoryUpdate/$1');
        $routes->patch('categories/(:num)',   'AdminApiController::categoryUpdate/$1');
        $routes->delete('categories/(:num)', 'AdminApiController::categoryDelete/$1');

        // Attendance
        $routes->get('attendance',                  'AdminApiController::attendanceIndex');
        $routes->get('attendance/event/(:num)',     'AdminApiController::attendanceByEvent/$1');
        $routes->post('attendance/checkIn',         'AdminApiController::attendanceCheckIn');
        $routes->post('attendance/checkOut',        'AdminApiController::attendanceCheckOut');
        $routes->get('attendance/(:num)',           'AdminApiController::attendanceShow/$1');
        $routes->put('attendance/(:num)',           'AdminApiController::attendanceUpdate/$1');
        $routes->delete('attendance/(:num)',        'AdminApiController::attendanceDelete/$1');

        // Reports
        $routes->get('reports/events',        'AdminApiController::reportEvents');
        $routes->get('reports/registrations', 'AdminApiController::reportRegistrations');
        $routes->get('reports/attendance',    'AdminApiController::reportAttendance');
        $routes->get('reports/users',         'AdminApiController::reportUsers');
        $routes->get('reports/summary',       'AdminApiController::reportSummary');

        // Export
        $routes->get('export/events',         'AdminApiController::exportEvents');
        $routes->get('export/registrations',  'AdminApiController::exportRegistrations');
        $routes->get('export/attendance',     'AdminApiController::exportAttendance');
        $routes->get('export/users',          'AdminApiController::exportUsers');
    });
});