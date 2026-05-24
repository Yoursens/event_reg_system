<?php

namespace App\Controllers\Api;

use App\Controllers\BaseController;
use App\Models\EventModel;
use App\Models\RegistrationModel;
use App\Models\UserModel;
use CodeIgniter\API\ResponseTrait;
use CodeIgniter\HTTP\ResponseInterface;

class UserApiController extends BaseController
{
    use ResponseTrait;

    protected UserModel        $userModel;
    protected EventModel       $eventModel;
    protected RegistrationModel $registrationModel;

    public function __construct()
    {
        $this->userModel         = new UserModel();
        $this->eventModel        = new EventModel();
        $this->registrationModel = new RegistrationModel();
    }

    // ──────────────────────────────────────────────────────────
    // Helpers
    // ──────────────────────────────────────────────────────────

    private function authUserId(): int
    {
        return (int) session()->get('user_id');
    }

    private function paginate(array $items, int $page, int $perPage): array
    {
        $total  = count($items);
        $offset = ($page - 1) * $perPage;
        $data   = array_slice($items, $offset, $perPage);

        return [
            'data' => $data,
            'meta' => [
                'total'        => $total,
                'per_page'     => $perPage,
                'current_page' => $page,
                'last_page'    => (int) ceil($total / $perPage),
            ],
        ];
    }

    // ──────────────────────────────────────────────────────────
    // GET /api/v1/user/profile
    // ──────────────────────────────────────────────────────────
    public function profile(): ResponseInterface
    {
        $user = $this->userModel
            ->select('user_id, username, full_name, email, phone, role, status, created_at')
            ->find($this->authUserId());

        if (!$user) {
            return $this->failNotFound('User not found.');
        }

        return $this->respond([
            'status' => 'success',
            'data'   => $user,
        ]);
    }

    // ──────────────────────────────────────────────────────────
    // PUT /api/v1/user/profile
    // ──────────────────────────────────────────────────────────
    public function updateProfile(): ResponseInterface
    {
        $userId = $this->authUserId();
        $json   = $this->request->getJSON(true);

        $rules = [
            'full_name' => 'required|min_length[2]|max_length[100]',  // fixed: full_name
            'email'     => "required|valid_email|is_unique[users.email,user_id,{$userId}]",
        ];

        if (!$this->validateData($json ?? [], $rules)) {
            return $this->failValidationErrors($this->validator->getErrors());
        }

        $this->userModel->update($userId, [
            'full_name' => esc($json['full_name']),  // fixed: full_name
            'email'     => esc($json['email']),
        ]);

        return $this->respond([
            'status'  => 'success',
            'message' => 'Profile updated.',
        ]);
    }

    // ──────────────────────────────────────────────────────────
    // PUT /api/v1/user/password
    // ──────────────────────────────────────────────────────────
    public function changePassword(): ResponseInterface
    {
        $userId = $this->authUserId();
        $json   = $this->request->getJSON(true);

        $rules = [
            'current_password' => 'required',
            'new_password'     => 'required|min_length[8]',
            'confirm_password' => 'required|matches[new_password]',
        ];

        if (!$this->validateData($json ?? [], $rules)) {
            return $this->failValidationErrors($this->validator->getErrors());
        }

        $user = $this->userModel->find($userId);

        if (!password_verify($json['current_password'], $user['password'])) {
            return $this->failValidationErrors(['current_password' => 'Current password is incorrect.']);
        }

        $this->userModel->update($userId, [
            'password' => password_hash($json['new_password'], PASSWORD_BCRYPT),
        ]);

        return $this->respond([
            'status'  => 'success',
            'message' => 'Password changed.',
        ]);
    }

    // ──────────────────────────────────────────────────────────
    // GET /api/v1/user/events
    // ──────────────────────────────────────────────────────────
    public function events(): ResponseInterface
    {
        $q       = $this->request->getGet('q');
        $status  = $this->request->getGet('status');
        $page    = max(1, (int) ($this->request->getGet('page') ?? 1));
        $perPage = min(50, max(1, (int) ($this->request->getGet('per_page') ?? 10)));

        $builder = $this->eventModel
            ->select('events.*, categories.name AS category_name')
            ->join('categories', 'categories.category_id = events.category_id', 'left');

        if ($q) {
            $builder->groupStart()
                ->like('events.title', $q)
                ->orLike('events.description', $q)
                ->groupEnd();
        }

        if ($status) {
            $builder->where('events.status', $status);
        }

        $all    = $builder->findAll();
        $result = $this->paginate($all, $page, $perPage);

        return $this->respond([
            'status' => 'success',
            'data'   => $result['data'],
            'meta'   => $result['meta'],
        ]);
    }

    // ──────────────────────────────────────────────────────────
    // GET /api/v1/user/events/{id}
    // ──────────────────────────────────────────────────────────
    public function eventDetail(int $id): ResponseInterface
    {
        $event = $this->eventModel
            ->select('events.*, categories.name AS category_name')
            ->join('categories', 'categories.category_id = events.category_id', 'left')
            ->find($id);

        if (!$event) {
            return $this->failNotFound("Event #{$id} not found.");
        }

        $userId     = $this->authUserId();
        $slotsTaken = $this->registrationModel
            ->where('event_id', $id)
            ->whereIn('status', ['confirmed', 'pending'])
            ->countAllResults();

        $capacity = (int) ($event['capacity'] ?? 0);
        $isReg    = (bool) $this->registrationModel
            ->where('event_id', $id)
            ->where('user_id', $userId)
            ->first();

        $event['slots_taken']   = $slotsTaken;
        $event['slots_left']    = $capacity > 0 ? max(0, $capacity - $slotsTaken) : null;
        $event['is_registered'] = $isReg;

        return $this->respond([
            'status' => 'success',
            'data'   => $event,
        ]);
    }

    // ──────────────────────────────────────────────────────────
    // GET /api/v1/user/registrations
    // ──────────────────────────────────────────────────────────
    public function myRegistrations(): ResponseInterface
    {
        $userId  = $this->authUserId();
        $status  = $this->request->getGet('status');
        $page    = max(1, (int) ($this->request->getGet('page') ?? 1));
        $perPage = min(50, max(1, (int) ($this->request->getGet('per_page') ?? 10)));

        $builder = $this->registrationModel
            ->select('registrations.*, events.title AS event_title, events.event_date,
                      events.start_time, events.end_time, events.location,
                      categories.name AS category_name')
            ->join('events', 'events.event_id = registrations.event_id', 'left')
            ->join('categories', 'categories.category_id = events.category_id', 'left')
            ->where('registrations.user_id', $userId);

        if ($status) {
            $builder->where('registrations.status', $status);
        }

        // fixed: use registered_at (DB column) instead of registration_date
        $all    = $builder->orderBy('registrations.registered_at', 'DESC')->findAll();
        $result = $this->paginate($all, $page, $perPage);

        return $this->respond([
            'status' => 'success',
            'data'   => $result['data'],
            'meta'   => $result['meta'],
        ]);
    }

    // ──────────────────────────────────────────────────────────
    // POST /api/v1/user/registrations
    // ──────────────────────────────────────────────────────────
    public function register(): ResponseInterface
    {
        $userId = $this->authUserId();
        $json   = $this->request->getJSON(true);

        $rules = [
            'event_id' => 'required|integer|is_not_unique[events.event_id]',
        ];

        if (!$this->validateData($json ?? [], $rules)) {
            return $this->failValidationErrors($this->validator->getErrors());
        }

        $eventId = (int) $json['event_id'];
        $event   = $this->eventModel->find($eventId);

        if (!in_array($event['status'], ['scheduled', 'ongoing'])) {
            return $this->fail('Registration is closed for this event.', 409);
        }

        $existing = $this->registrationModel
            ->where('event_id', $eventId)
            ->where('user_id', $userId)
            ->first();

        if ($existing) {
            return $this->fail('You are already registered for this event.', 409);
        }

        $capacity = (int) ($event['capacity'] ?? 0);
        if ($capacity > 0) {
            $taken = $this->registrationModel
                ->where('event_id', $eventId)
                ->whereIn('status', ['confirmed', 'pending'])
                ->countAllResults();

            if ($taken >= $capacity) {
                return $this->fail('This event is fully booked.', 409);
            }
        }

        // fixed: use registered_at (DB column) instead of registration_date
        $data = [
            'event_id'    => $eventId,
            'user_id'     => $userId,
            'status'      => 'confirmed',
            'registered_at' => date('Y-m-d H:i:s'),
        ];

        $this->registrationModel->insert($data);
        $data['registration_id'] = $this->registrationModel->getInsertID();

        return $this->respondCreated([
            'status'  => 'success',
            'message' => 'Registered successfully.',
            'data'    => $data,
        ]);
    }

    // ──────────────────────────────────────────────────────────
    // DELETE /api/v1/user/registrations/{id}
    // ──────────────────────────────────────────────────────────
    public function cancelRegistration(int $id): ResponseInterface
    {
        $userId = $this->authUserId();
        $reg    = $this->registrationModel->find($id);

        if (!$reg) {
            return $this->failNotFound("Registration #{$id} not found.");
        }

        if ((int) $reg['user_id'] !== $userId) {
            return $this->failForbidden('You cannot cancel another user\'s registration.');
        }

        $this->registrationModel->delete($id);

        return $this->respond([
            'status'  => 'success',
            'message' => 'Registration cancelled.',
        ]);
    }

    // ──────────────────────────────────────────────────────────
    // GET /api/v1/user/dashboard
    // ──────────────────────────────────────────────────────────
    public function dashboard(): ResponseInterface
    {
        $userId = $this->authUserId();

        $allRegs = $this->registrationModel
            ->where('user_id', $userId)
            ->findAll();

        $counts = array_reduce($allRegs, function ($carry, $r) {
            $s = $r['status'] ?? 'pending';
            $carry[$s] = ($carry[$s] ?? 0) + 1;
            return $carry;
        }, []);

        $upcoming = $this->registrationModel
            ->select('registrations.*, events.title AS event_title, events.event_date,
                      events.start_time, events.location')
            ->join('events', 'events.event_id = registrations.event_id', 'left')
            ->where('registrations.user_id', $userId)
            ->whereIn('registrations.status', ['confirmed', 'pending'])
            ->where('events.event_date >=', date('Y-m-d'))
            ->orderBy('events.event_date', 'ASC')
            ->limit(5)
            ->findAll();

        return $this->respond([
            'status' => 'success',
            'data'   => [
                'total_registrations' => count($allRegs),
                'confirmed'           => $counts['confirmed'] ?? 0,
                'pending'             => $counts['pending']   ?? 0,
                'cancelled'           => $counts['cancelled'] ?? 0,
                'attended'            => $counts['attended']  ?? 0,
                'upcoming_events'     => $upcoming,
            ],
        ]);
    }
}