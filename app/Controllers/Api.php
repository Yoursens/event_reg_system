<?php

namespace App\Controllers;

use App\Controllers\BaseController;
use App\Models\EventModel;
use App\Models\RegistrationModel;
use App\Models\UserModel;
use CodeIgniter\HTTP\ResponseInterface;

/**
 * ╔══════════════════════════════════════════════════════════════╗
 * ║              Event Registration — REST API v1               ║
 * ║                                                              ║
 * ║  Base URL : /api/v1                                          ║
 * ║  Auth     : Bearer token (session-based JWT-style)           ║
 * ╚══════════════════════════════════════════════════════════════╝
 *
 * Routes (add to app/Config/Routes.php):
 *
 *   $routes->group('api/v1', ['filter' => 'cors'], function ($routes) {
 *       // Public
 *       $routes->post('auth/login',  'Api::login');
 *       $routes->post('auth/logout', 'Api::logout');
 *
 *       // Events (public read, admin write)
 *       $routes->get ('events',      'Api::getEvents');
 *       $routes->get ('events/(:num)','Api::getEvent/$1');
 *       $routes->post('events',      'Api::createEvent');
 *       $routes->put ('events/(:num)','Api::updateEvent/$1');
 *       $routes->delete('events/(:num)','Api::deleteEvent/$1');
 *
 *       // Registrations (authenticated users)
 *       $routes->get ('registrations',        'Api::getRegistrations');
 *       $routes->get ('registrations/(:num)', 'Api::getRegistration/$1');
 *       $routes->post('registrations',        'Api::createRegistration');
 *       $routes->delete('registrations/(:num)','Api::deleteRegistration/$1');
 *
 *       // Categories (public)
 *       $routes->get('categories', 'Api::getCategories');
 *
 *       // Stats (admin)
 *       $routes->get('stats', 'Api::getStats');
 *   });
 */
class Api extends BaseController
{
    // ─── Models ──────────────────────────────────────────────────────────────
    protected EventModel        $eventModel;
    protected RegistrationModel $regModel;
    protected UserModel         $userModel;

    // ─── Constants ───────────────────────────────────────────────────────────
    private const PER_PAGE_DEFAULT = 15;
    private const PER_PAGE_MAX     = 100;
    private const VALID_STATUSES   = ['scheduled', 'ongoing', 'completed', 'cancelled'];
    private const REG_STATUSES     = ['confirmed', 'pending', 'cancelled', 'attended'];

    // ─────────────────────────────────────────────────────────────────────────
    public function __construct()
    {
        $this->eventModel = new EventModel();
        $this->regModel   = new RegistrationModel();
        $this->userModel  = new UserModel();
    }

    // =========================================================================
    //  HELPERS
    // =========================================================================

    /**
     * Build a standardised JSON response envelope.
     *
     * @param  mixed   $data
     * @param  int     $status   HTTP status code
     * @param  string  $message  Human-readable status message
     * @param  array   $meta     Optional extra metadata (pagination, etc.)
     */
    private function respond(
        $data    = null,
        int    $status  = 200,
        string $message = 'OK',
        array  $meta    = []
    ): ResponseInterface {
        $body = [
            'status'  => $status,
            'message' => $message,
        ];

        if (!empty($meta)) {
            $body['meta'] = $meta;
        }

        // Null data on 204
        if ($status !== 204 && $data !== null) {
            $body['data'] = $data;
        }

        return $this->response
            ->setContentType('application/json')
            ->setStatusCode($status)
            ->setBody(json_encode($body, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE));
    }

    /** Shorthand error */
    private function error(string $message, int $status = 400, array $errors = []): ResponseInterface
    {
        $body = ['status' => $status, 'message' => $message];
        if (!empty($errors)) {
            $body['errors'] = $errors;
        }
        return $this->response
            ->setContentType('application/json')
            ->setStatusCode($status)
            ->setBody(json_encode($body, JSON_PRETTY_PRINT));
    }

    /** Resolve auth: Bearer token (session token lookup) or active session */
    private function resolveAuth(): ?array
    {
        $authHeader = $this->request->getHeaderLine('Authorization');

        // 1. Bearer token
        if (str_starts_with($authHeader, 'Bearer ')) {
            $token = trim(substr($authHeader, 7));
            if (empty($token)) {
                return null;
            }

            // Look up token in users table (api_token column)
            $user = $this->userModel
                ->where('api_token', hash('sha256', $token))
                ->first();

            return $user ?: null;
        }

        // 2. Fall back to web session (handy for same-origin Ajax calls)
        $userId = session()->get('user_id');
        if ($userId) {
            return $this->userModel->find($userId);
        }

        return null;
    }

    /** Require auth; return user or send 401 */
    private function requireAuth(): array|ResponseInterface
    {
        $user = $this->resolveAuth();
        if (!$user) {
            return $this->error('Unauthenticated. Provide a valid Bearer token.', 401);
        }
        return $user;
    }

    /** Require admin role */
    private function requireAdmin(): array|ResponseInterface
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

    /** Parse pagination params */
    private function pagination(): array
    {
        $page    = max(1, (int) ($this->request->getGet('page')     ?? 1));
        $perPage = min(
            self::PER_PAGE_MAX,
            max(1, (int) ($this->request->getGet('per_page') ?? self::PER_PAGE_DEFAULT))
        );
        return compact('page', 'perPage');
    }

    /** CORS preflight passthrough */
    public function options(): ResponseInterface
    {
        return $this->response
            ->setHeader('Access-Control-Allow-Origin',  '*')
            ->setHeader('Access-Control-Allow-Methods', 'GET,POST,PUT,DELETE,OPTIONS')
            ->setHeader('Access-Control-Allow-Headers', 'Content-Type,Authorization')
            ->setStatusCode(204);
    }

    // =========================================================================
    //  AUTH
    // =========================================================================

    /**
     * POST /api/v1/auth/login
     * Body: { "email": "...", "password": "..." }
     */
public function login(): ResponseInterface
{
    $email    = $this->request->getJSON(true)['email']    ?? $this->request->getPost('email');
    $password = $this->request->getJSON(true)['password'] ?? $this->request->getPost('password');

    if (empty($email) || empty($password)) {
        return $this->error('email and password are required.', 422);
    }

    $user = $this->userModel->where('email', $email)->first();

    if (!$user) {
        return $this->error('Invalid credentials.', 401);
    }

    // Auto-fix plain-text passwords on first API login
    if (!str_starts_with($user['password'], '$2y$')) {
        if ($user['password'] !== $password) {
            return $this->error('Invalid credentials.', 401);
        }
        $hashed = password_hash($password, PASSWORD_BCRYPT);
        $this->userModel->update($user['user_id'], ['password' => $hashed]);
        $user['password'] = $hashed;
    }

    if (!password_verify($password, $user['password'])) {
        return $this->error('Invalid credentials.', 401);
    }

    $rawToken    = bin2hex(random_bytes(32));
    $hashedToken = hash('sha256', $rawToken);
    $this->userModel->update($user['user_id'], ['api_token' => $hashedToken]);

    return $this->respond([
        'token'      => $rawToken,
        'token_type' => 'Bearer',
        'user'       => [
            'id'       => $user['user_id'],
            'username' => $user['username'],
            'email'    => $user['email'],
            'role'     => $user['role'],
        ],
    ], 200, 'Login successful');
}

    /**
     * POST /api/v1/auth/logout
     */
    public function logout(): ResponseInterface
    {
        $user = $this->resolveAuth();
        if ($user) {
            $this->userModel->update($user['user_id'], ['api_token' => null]);
        }
        return $this->respond(null, 200, 'Logged out successfully');
    }

    // =========================================================================
    //  EVENTS
    // =========================================================================

    /**
     * GET /api/v1/events
     * Query: status, q, page, per_page
     */
    public function getEvents(): ResponseInterface
    {
        ['page' => $page, 'perPage' => $perPage] = $this->pagination();

        $q      = $this->request->getGet('q')      ?? '';
        $status = $this->request->getGet('status') ?? '';

        $db = \Config\Database::connect();
        $builder = $db->table('events e')
            ->select('e.*, c.name AS category_name')
            ->join('categories c', 'c.category_id = e.category_id', 'left');

        if (!empty($q)) {
            $builder->groupStart()
                ->like('e.title', $q)
                ->orLike('e.description', $q)
                ->orLike('e.location', $q)
                ->groupEnd();
        }

        if (!empty($status) && in_array($status, self::VALID_STATUSES, true)) {
            $builder->where('e.status', $status);
        }

        // Total count for meta
        $total = $builder->countAllResults(false);

        $events = $builder
            ->orderBy('e.event_date', 'ASC')
            ->limit($perPage, ($page - 1) * $perPage)
            ->get()
            ->getResultArray();

        // Attach registration counts
        if (!empty($events)) {
            $ids    = array_column($events, 'event_id');
            $counts = $db->table('registrations')
                ->select('event_id, COUNT(*) as registered_count')
                ->whereIn('event_id', $ids)
                ->where('status !=', 'cancelled')
                ->groupBy('event_id')
                ->get()
                ->getResultArray();

            $countMap = array_column($counts, 'registered_count', 'event_id');

            foreach ($events as &$ev) {
                $id               = $ev['event_id'];
                $registered       = (int) ($countMap[$id] ?? 0);
                $capacity         = (int) $ev['capacity'];
                $ev['registered_count'] = $registered;
                $ev['slots_left']       = $capacity > 0 ? max(0, $capacity - $registered) : null;
                $ev['is_full']          = $capacity > 0 && $registered >= $capacity;
            }
            unset($ev);
        }

        return $this->respond($events, 200, 'OK', [
            'total'    => $total,
            'page'     => $page,
            'per_page' => $perPage,
            'pages'    => (int) ceil($total / $perPage),
        ]);
    }

    /**
     * GET /api/v1/events/{id}
     */
    public function getEvent(int $id): ResponseInterface
    {
        $db  = \Config\Database::connect();
        $row = $db->table('events e')
            ->select('e.*, c.name AS category_name')
            ->join('categories c', 'c.category_id = e.category_id', 'left')
            ->where('e.event_id', $id)
            ->get()
            ->getRowArray();

        if (!$row) {
            return $this->error("Event #{$id} not found.", 404);
        }

        $registered = (int) $db->table('registrations')
            ->where('event_id', $id)
            ->where('status !=', 'cancelled')
            ->countAllResults();

        $capacity              = (int) $row['capacity'];
        $row['registered_count'] = $registered;
        $row['slots_left']       = $capacity > 0 ? max(0, $capacity - $registered) : null;
        $row['is_full']          = $capacity > 0 && $registered >= $capacity;

        return $this->respond($row);
    }

    /**
     * POST /api/v1/events  (admin)
     * Body JSON: { title, event_date, location, capacity, category_id, description, status, start_time, end_time }
     */
    public function createEvent(): ResponseInterface
    {
        $admin = $this->requireAdmin();
        if ($admin instanceof ResponseInterface) {
            return $admin;
        }

        $body = $this->request->getJSON(true) ?? $this->request->getPost();

        // Validate required fields
        $required = ['title', 'event_date', 'location'];
        $missing  = array_filter($required, fn($f) => empty($body[$f]));
        if (!empty($missing)) {
            return $this->error('Missing required fields.', 422, array_values($missing));
        }

        if (!empty($body['status']) && !in_array($body['status'], self::VALID_STATUSES, true)) {
            return $this->error('Invalid status value.', 422);
        }

        $data = [
            'title'       => trim($body['title']),
            'event_date'  => $body['event_date'],
            'location'    => trim($body['location']),
            'capacity'    => isset($body['capacity'])    ? (int)   $body['capacity']    : 0,
            'category_id' => isset($body['category_id']) ? (int)   $body['category_id'] : null,
            'description' => $body['description'] ?? null,
            'status'      => $body['status']      ?? 'scheduled',
            'start_time'  => $body['start_time']  ?? null,
            'end_time'    => $body['end_time']     ?? null,
        ];

        $this->eventModel->save($data);
        $newId = $this->eventModel->getInsertID();

        return $this->respond(
            $this->eventModel->find($newId),
            201,
            'Event created successfully'
        );
    }

    /**
     * PUT /api/v1/events/{id}  (admin)
     */
    public function updateEvent(int $id): ResponseInterface
    {
        $admin = $this->requireAdmin();
        if ($admin instanceof ResponseInterface) {
            return $admin;
        }

        $event = $this->eventModel->find($id);
        if (!$event) {
            return $this->error("Event #{$id} not found.", 404);
        }

        $body   = $this->request->getJSON(true) ?? [];
        $fields = ['title', 'event_date', 'location', 'capacity', 'category_id',
                   'description', 'status', 'start_time', 'end_time'];

        $data = [];
        foreach ($fields as $f) {
            if (array_key_exists($f, $body)) {
                $data[$f] = $body[$f];
            }
        }

        if (isset($data['status']) && !in_array($data['status'], self::VALID_STATUSES, true)) {
            return $this->error('Invalid status value.', 422);
        }

        if (empty($data)) {
            return $this->error('No fields provided to update.', 422);
        }

        $this->eventModel->update($id, $data);

        return $this->respond(
            $this->eventModel->find($id),
            200,
            'Event updated successfully'
        );
    }

    /**
     * DELETE /api/v1/events/{id}  (admin)
     */
    public function deleteEvent(int $id): ResponseInterface
    {
        $admin = $this->requireAdmin();
        if ($admin instanceof ResponseInterface) {
            return $admin;
        }

        if (!$this->eventModel->find($id)) {
            return $this->error("Event #{$id} not found.", 404);
        }

        $this->eventModel->delete($id);

        return $this->respond(null, 200, "Event #{$id} deleted successfully");
    }

    // =========================================================================
    //  REGISTRATIONS
    // =========================================================================

    /**
     * GET /api/v1/registrations
     * Returns authenticated user's registrations (admin sees all).
     */
    public function getRegistrations(): ResponseInterface
    {
        $user = $this->requireAuth();
        if ($user instanceof ResponseInterface) {
            return $user;
        }

        ['page' => $page, 'perPage' => $perPage] = $this->pagination();

        $db      = \Config\Database::connect();
        $builder = $db->table('registrations r')
            ->select('r.*, e.title AS event_title, e.event_date, e.location, e.status AS event_status, c.name AS category_name')
            ->join('events e',     'e.event_id = r.event_id',       'left')
            ->join('categories c', 'c.category_id = e.category_id', 'left');

        // Admin sees everything; users see only their own
        if ($user['role'] !== 'admin') {
            $builder->where('r.user_id', $user['user_id']);
        }

        $total = $builder->countAllResults(false);

        $rows = $builder
            ->orderBy('r.created_at', 'DESC')
            ->limit($perPage, ($page - 1) * $perPage)
            ->get()
            ->getResultArray();

        return $this->respond($rows, 200, 'OK', [
            'total'    => $total,
            'page'     => $page,
            'per_page' => $perPage,
            'pages'    => (int) ceil($total / $perPage),
        ]);
    }

    /**
     * GET /api/v1/registrations/{id}
     */
    public function getRegistration(int $id): ResponseInterface
    {
        $user = $this->requireAuth();
        if ($user instanceof ResponseInterface) {
            return $user;
        }

        $db  = \Config\Database::connect();
        $row = $db->table('registrations r')
            ->select('r.*, e.title AS event_title, e.event_date, e.location, c.name AS category_name')
            ->join('events e',     'e.event_id = r.event_id',       'left')
            ->join('categories c', 'c.category_id = e.category_id', 'left')
            ->where('r.registration_id', $id)
            ->get()
            ->getRowArray();

        if (!$row) {
            return $this->error("Registration #{$id} not found.", 404);
        }

        // Ownership check
        if ($user['role'] !== 'admin' && (int) $row['user_id'] !== (int) $user['user_id']) {
            return $this->error('Forbidden. You do not own this registration.', 403);
        }

        return $this->respond($row);
    }

    /**
     * POST /api/v1/registrations
     * Body: { "event_id": 42 }
     */
    public function createRegistration(): ResponseInterface
    {
        $user = $this->requireAuth();
        if ($user instanceof ResponseInterface) {
            return $user;
        }

        $body    = $this->request->getJSON(true) ?? $this->request->getPost();
        $eventId = isset($body['event_id']) ? (int) $body['event_id'] : null;

        if (!$eventId) {
            return $this->error('event_id is required.', 422);
        }

        // Event must exist and be registrable
        $event = $this->eventModel->find($eventId);
        if (!$event) {
            return $this->error("Event #{$eventId} not found.", 404);
        }

        if (in_array($event['status'], ['cancelled', 'completed'], true)) {
            return $this->error('Cannot register for a ' . $event['status'] . ' event.', 409);
        }

        // Already registered?
        $existing = $this->regModel
            ->where('user_id', $user['user_id'])
            ->where('event_id', $eventId)
            ->where('status !=', 'cancelled')
            ->first();

        if ($existing) {
            return $this->error('You are already registered for this event.', 409);
        }

        // Capacity check
        $capacity = (int) $event['capacity'];
        if ($capacity > 0) {
            $regCount = $this->regModel
                ->where('event_id', $eventId)
                ->where('status !=', 'cancelled')
                ->countAllResults();

            if ($regCount >= $capacity) {
                return $this->error('This event is full.', 409);
            }
        }

        $this->regModel->save([
            'user_id'           => $user['user_id'],
            'event_id'          => $eventId,
            'status'            => 'confirmed',
            'registration_date' => date('Y-m-d'),
        ]);

        $newId = $this->regModel->getInsertID();

        return $this->respond(
            $this->regModel->find($newId),
            201,
            'Successfully registered for the event'
        );
    }

    /**
     * DELETE /api/v1/registrations/{id}
     * Returns 200 with message (or 204 No Content if you prefer).
     */
    public function deleteRegistration(int $id): ResponseInterface
    {
        $user = $this->requireAuth();
        if ($user instanceof ResponseInterface) {
            return $user;
        }

        $reg = $this->regModel->find($id);
        if (!$reg) {
            return $this->error("Registration #{$id} not found.", 404);
        }

        // Ownership check
        if ($user['role'] !== 'admin' && (int) $reg['user_id'] !== (int) $user['user_id']) {
            return $this->error('Forbidden. You do not own this registration.', 403);
        }

        $this->regModel->delete($id);

        return $this->respond(null, 200, "Registration #{$id} cancelled successfully");
    }

    // =========================================================================
    //  CATEGORIES
    // =========================================================================

    /**
     * GET /api/v1/categories
     */
    public function getCategories(): ResponseInterface
    {
        $db  = \Config\Database::connect();
        $rows = $db->table('categories')
            ->select('category_id, name, description')
            ->orderBy('name', 'ASC')
            ->get()
            ->getResultArray();

        return $this->respond($rows);
    }

    // =========================================================================
    //  STATS  (admin only)
    // =========================================================================

    /**
     * GET /api/v1/stats
     */
    public function getStats(): ResponseInterface
    {
        $admin = $this->requireAdmin();
        if ($admin instanceof ResponseInterface) {
            return $admin;
        }

        $db = \Config\Database::connect();

        $totalEvents = (int) $db->table('events')->countAllResults();
        $totalUsers  = (int) $db->table('users')->countAllResults();
        $totalRegs   = (int) $db->table('registrations')
            ->where('status !=', 'cancelled')
            ->countAllResults();

        $byStatus = $db->table('events')
            ->select('status, COUNT(*) as count')
            ->groupBy('status')
            ->get()
            ->getResultArray();

        $regByStatus = $db->table('registrations')
            ->select('status, COUNT(*) as count')
            ->groupBy('status')
            ->get()
            ->getResultArray();

        $upcoming = (int) $db->table('events')
            ->where('event_date >=', date('Y-m-d'))
            ->where('status', 'scheduled')
            ->countAllResults();

        return $this->respond([
            'events' => [
                'total'    => $totalEvents,
                'upcoming' => $upcoming,
                'by_status'=> array_column($byStatus, 'count', 'status'),
            ],
            'users' => [
                'total' => $totalUsers,
            ],
            'registrations' => [
                'total'    => $totalRegs,
                'by_status'=> array_column($regByStatus, 'count', 'status'),
            ],
        ]);
    }
}