<?php

namespace App\Filters;

use App\Controllers\Api\AuthApiController;
use CodeIgniter\Filters\FilterInterface;
use CodeIgniter\HTTP\RequestInterface;
use CodeIgniter\HTTP\ResponseInterface;

/**
 * ApiAuthFilter
 *
 * Protects API routes by verifying the Bearer token sent in
 * the Authorization header (or falling back to the active session).
 *
 * Register in app/Config/Filters.php:
 *   'api_auth'   => \App\Filters\ApiAuthFilter::class
 *   'admin_only' => \App\Filters\AdminOnlyFilter::class
 *
 * Apply in Routes.php via ->filter('api_auth') on API groups.
 */
class ApiAuthFilter implements FilterInterface
{
    public function before(RequestInterface $request, $arguments = null)
    {
        // ── 1. Try Authorization: Bearer <token> header ────────
        $authHeader = $request->getHeaderLine('Authorization');

        if ($authHeader && str_starts_with($authHeader, 'Bearer ')) {
            $token   = substr($authHeader, 7);
            $payload = AuthApiController::verifyToken($token);

            if ($payload) {
                // Hydrate session so controllers can call session()->get('user_id')
                session()->set([
                    'user_id'   => $payload['user_id'],
                    'user_role' => $payload['role'],
                ]);
                return; // Authorized — continue
            }

            return $this->unauthorizedResponse('Invalid or expired token.');
        }

        // ── 2. Fall back to active web session ─────────────────
        if (session()->get('user_id')) {
            return; // Already authenticated via session
        }

        return $this->unauthorizedResponse('Authentication required.');
    }

    public function after(RequestInterface $request, ResponseInterface $response, $arguments = null)
    {
        // No post-processing needed
    }

    private function unauthorizedResponse(string $message): ResponseInterface
    {
        return response()
            ->setStatusCode(401)
            ->setHeader('Content-Type', 'application/json')
            ->setJSON([
                'status'  => 'error',
                'message' => $message,
            ]);
    }
}