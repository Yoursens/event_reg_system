<?php

namespace App\Controllers\Api;

use CodeIgniter\Controller;
use CodeIgniter\HTTP\ResponseInterface;

/**
 * BaseApiController
 *
 * All API controllers extend this. Provides:
 *  - respond()  → success envelope
 *  - error()    → error envelope
 *  - requireAuth() → resolve Bearer token → user array or 401
 *  - requireAdmin() → requireAuth + role check
 *  - pagination()   → parse page / per_page from query string
 */
abstract class BaseApiController extends Controller
{
    // ── Constants ─────────────────────────────────────────────────────
    protected const PER_PAGE_DEFAULT = 15;
    protected const PER_PAGE_MAX     = 100;

    // ── Shared response envelope ──────────────────────────────────────

    /**
     * Return a JSON success response.
     *
     * Shape:
     * {
     *   "success": true,
     *   "status": 200,
     *   "message": "OK",
     *   "meta": { ... },      ← only when $meta is non-empty
     *   "data": { ... }       ← omitted on 204
     * }
     */
    protected function respond(
        $data       = null,
        int    $status  = 200,
        string $message = 'OK',
        array  $meta    = []
    ): ResponseInterface {
        $body = [
            'success' => $status < 400,
            'status'  => $status,
            'message' => $message,
        ];

        if (!empty($meta)) {
            $body['meta'] = $meta;
        }

        if ($status !== 204 && $data !== null) {
            $body['data'] = $data;
        }

        return $this->response
            ->setContentType('application/json')
            ->setStatusCode($status)
            ->setHeader('Access-Control-Allow-Origin',  '*')
            ->setHeader('Access-Control-Allow-Methods', 'GET,POST,PUT,PATCH,DELETE,OPTIONS')
            ->setHeader('Access-Control-Allow-Headers', 'Content-Type,Authorization,X-Requested-With')
            ->setBody(json_encode($body, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE));
    }

    /**
     * Return a JSON error response.
     *
     * Shape:
     * {
     *   "success": false,
     *   "status": 422,
     *   "message": "Validation failed",
     *   "errors": { "field": "message" }   ← only when provided
     * }
     */
    protected function error(
        string $message,
        int    $status = 400,
        array  $errors = []
    ): ResponseInterface {
        $body = [
            'success' => false,
            'status'  => $status,
            'message' => $message,
        ];

        if (!empty($errors)) {
            $body['errors'] = $errors;
        }

        return $this->response
            ->setContentType('application/json')
            ->setStatusCode($status)
            ->setHeader('Access-Control-Allow-Origin',  '*')
            ->setHeader('Access-Control-Allow-Methods', 'GET,POST,PUT,PATCH,DELETE,OPTIONS')
            ->setHeader('Access-Control-Allow-Headers', 'Content-Type,Authorization,X-Requested-With')
            ->setBody(json_encode($body, JSON_PRETTY_PRINT));
    }

    /** CORS preflight — call from OPTIONS routes */
    public function options(): ResponseInterface
    {
        return $this->response
            ->setStatusCode(204)
            ->setHeader('Access-Control-Allow-Origin',  '*')
            ->setHeader('Access-Control-Allow-Methods', 'GET,POST,PUT,PATCH,DELETE,OPTIONS')
            ->setHeader('Access-Control-Allow-Headers', 'Content-Type,Authorization,X-Requested-With');
    }

    // ── Auth helpers ──────────────────────────────────────────────────

    /**
     * Resolve auth from:
     *  1. Authorization: Bearer <token>  header
     *  2. Web session fallback (same-origin Ajax)
     *
     * Returns user row array, or null if unauthenticated.
     */
    protected function resolveAuth(): ?array
    {
        $authHeader = $this->request->getHeaderLine('Authorization');

        if (str_starts_with($authHeader, 'Bearer ')) {
            $rawToken = trim(substr($authHeader, 7));
            if (empty($rawToken)) {
                return null;
            }
            $hashed = hash('sha256', $rawToken);
            $user   = (new \App\Models\UserModel())
                ->where('api_token', $hashed)
                ->where('status', 'active')
                ->first();
            return $user ?: null;
        }

        // Web session fallback
        $userId = session()->get('user_id');
        if ($userId) {
            return (new \App\Models\UserModel())->find($userId);
        }

        return null;
    }

    /**
     * Require authentication.
     * Returns the user array on success, or a 401 ResponseInterface.
     */
    protected function requireAuth(): array|ResponseInterface
    {
        $user = $this->resolveAuth();
        if (!$user) {
            return $this->error('Unauthenticated. Provide a valid Bearer token.', 401);
        }
        return $user;
    }

    /**
     * Require admin role.
     * Returns the user array on success, or a 401/403 ResponseInterface.
     */
    protected function requireAdmin(): array|ResponseInterface
    {
        $user = $this->requireAuth();
        if ($user instanceof ResponseInterface) {
            return $user;
        }
        if (($user['role'] ?? '') !== 'admin') {
            return $this->error('Forbidden. Admin access required.', 403);
        }
        return $user;
    }

    // ── Pagination ────────────────────────────────────────────────────

    /**
     * Parse pagination params from the query string.
     * Returns ['page' => int, 'perPage' => int, 'offset' => int]
     */
    protected function pagination(): array
    {
        $page    = max(1, (int) ($this->request->getGet('page')     ?? 1));
        $perPage = min(
            self::PER_PAGE_MAX,
            max(1, (int) ($this->request->getGet('per_page') ?? self::PER_PAGE_DEFAULT))
        );
        $offset = ($page - 1) * $perPage;
        return compact('page', 'perPage', 'offset');
    }

    /**
     * Build a standard pagination meta block.
     */
    protected function paginationMeta(int $total, int $page, int $perPage): array
    {
        return [
            'total'    => $total,
            'page'     => $page,
            'per_page' => $perPage,
            'pages'    => (int) ceil($total / max(1, $perPage)),
        ];
    }

    // ── Request body helper ───────────────────────────────────────────

    /**
     * Get parsed JSON body, falling back to POST data.
     * Returns an associative array (never null).
     */
    protected function body(): array
    {
        $json = $this->request->getJSON(true);
        return is_array($json) ? $json : ($this->request->getPost() ?? []);
    }
}