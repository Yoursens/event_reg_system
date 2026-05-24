<?php

namespace Config;

use CodeIgniter\Config\Filters as BaseFilters;
use CodeIgniter\Filters\Cors;
use CodeIgniter\Filters\CSRF;
use CodeIgniter\Filters\DebugToolbar;
use CodeIgniter\Filters\ForceHTTPS;
use CodeIgniter\Filters\Honeypot;
use CodeIgniter\Filters\InvalidChars;
use CodeIgniter\Filters\PageCache;
use CodeIgniter\Filters\PerformanceMetrics;
use CodeIgniter\Filters\SecureHeaders;

class Filters extends BaseFilters
{
    public array $aliases = [
        'auth'          => \App\Filters\AuthFilter::class,
        'admin'         => \App\Filters\AdminFilter::class,
        'api_auth'      => \App\Filters\ApiAuthFilter::class,
        'admin_only'    => \App\Filters\AdminOnlyFilter::class,
        'security'      => \App\Filters\SecurityFilter::class,
        'csrf'          => CSRF::class,
        'toolbar'       => DebugToolbar::class,
        'honeypot'      => Honeypot::class,
        'invalidchars'  => InvalidChars::class,
        'secureheaders' => SecureHeaders::class,
        'cors'          => Cors::class,
        'forcehttps'    => ForceHTTPS::class,
        'pagecache'     => PageCache::class,
        'performance'   => PerformanceMetrics::class,
    ];

    public array $required = [
        'before' => [
            'forcehttps',
            'pagecache',
        ],
        'after' => [
            'pagecache',
            'performance',
            'toolbar',
        ],
    ];

    public array $globals = [
        'before' => [
            'csrf' => ['except' => ['api/*', 'auth/attemptLogin']],
        ],
        'after' => [],
    ];

    public array $methods = [];

    public array $filters = [
        'admin' => [
            'before' => [
                'admin/dashboard',
                'admin/users',
                'admin/events',
                'admin/registrations',
                'admin/dashboard/*',
                'admin/users/*',
                'admin/events/*',
                'admin/registrations/*',
            ],
        ],
        'auth' => [
            'before' => [
                'dashboard',
                'dashboard/*',
                'user/dashboard',
                'user/events',
                'user/registrations',
                'user/profile',
                'admin/dashboard',
                'admin/users',
                'admin/events',
                'admin/registrations',
                'admin/dashboard/*',
                'admin/users/*',
                'admin/events/*',
                'admin/registrations/*',
            ],
        ],
    ];
}