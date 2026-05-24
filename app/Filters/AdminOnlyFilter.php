<?php

namespace App\Filters;

use CodeIgniter\Filters\FilterInterface;
use CodeIgniter\HTTP\RequestInterface;
use CodeIgniter\HTTP\ResponseInterface;

/**
 * AdminOnlyFilter
 *
 * Must run AFTER ApiAuthFilter (session already has user_role).
 * Rejects non-admin callers with 403 Forbidden.
 *
 * Register in app/Config/Filters.php:
 *   'admin_only' => \App\Filters\AdminOnlyFilter::class
 */
class AdminOnlyFilter implements FilterInterface
{
    public function before(RequestInterface $request, $arguments = null)
    {
        if (session()->get('user_role') !== 'admin') {
            return response()
                ->setStatusCode(403)
                ->setHeader('Content-Type', 'application/json')
                ->setJSON([
                    'status'  => 'error',
                    'message' => 'Admin access required.',
                ]);
        }
    }

    public function after(RequestInterface $request, ResponseInterface $response, $arguments = null)
    {
        // No post-processing needed
    }
}