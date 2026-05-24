<?php

namespace App\Controllers\Api;

use App\Controllers\BaseController;
use App\Models\CategoryModel;
use App\Models\EventModel;
use App\Models\RegistrationModel;
use App\Models\UserModel;
use CodeIgniter\API\ResponseTrait;
use CodeIgniter\HTTP\ResponseInterface;

class AdminApiController extends BaseController
{
    use ResponseTrait;

    protected UserModel         $userModel;
    protected EventModel        $eventModel;
    protected RegistrationModel $registrationModel;
    protected CategoryModel     $categoryModel;

    public function __construct()
    {
        $this->userModel         = new UserModel();
        $this->eventModel        = new EventModel();
        $this->registrationModel = new RegistrationModel();
        $this->categoryModel     = new CategoryModel();
    }

    // ──────────────────────────────────────────────────────────
    // Helpers
    // ──────────────────────────────────────────────────────────

    private function paginate(array $items, int $page, int $perPage): array
    {
        $total  = count($items);
        $offset = ($page - 1) * $perPage;
        return [
            'data' => array_slice($items, $offset, $perPage),
            'meta' => [
                'total'        => $total,
                'per_page'     => $perPage,
                'current_page' => $page,
                'last_page'    => max(1, (int) ceil($total / $perPage)),
            ],
        ];
    }

    private function page(): int    { return max(1, (int) ($this->request->getGet('page')     ?? 1)); }
    private function perPage(): int { return min(100, max(1, (int) ($this->request->getGet('per_page') ?? 15))); }

    // ══════════════════════════════════════════════════════════
    // DASHBOARD
    // ══════════════════════════════════════════════════════════

    public function dashboard(): ResponseInterface
    {
        $totalUsers  = $this->userModel->where('role', 'user')->countAllResults();
        $totalEvents = $this->eventModel->countAllResults();
        $totalRegs   = $this->registrationModel->countAllResults();

        $regStatuses = $this->registrationModel
            ->select('status, COUNT(*) as count')
            ->groupBy('status')
            ->findAll();
        $regByStatus = array_column($regStatuses, 'count', 'status');

        $evtStatuses = $this->eventModel
            ->select('status, COUNT(*) as count')
            ->groupBy('status')
            ->findAll();
        $evtByStatus = array_column($evtStatuses, 'count', 'status');

        // fixed: full_name instead of name, registered_at instead of registration_date
        $recentRegs = $this->registrationModel
            ->select('registrations.*, users.full_name AS user_name, events.title AS event_title')
            ->join('users',  'users.user_id   = registrations.user_id',  'left')
            ->join('events', 'events.event_id = registrations.event_id', 'left')
            ->orderBy('registrations.registered_at', 'DESC')
            ->limit(10)
            ->findAll();

        $topEvents = $this->eventModel
            ->select('events.event_id, events.title, events.event_date,
                      COUNT(registrations.registration_id) AS registration_count')
            ->join('registrations', 'registrations.event_id = events.event_id', 'left')
            ->groupBy('events.event_id')
            ->orderBy('registration_count', 'DESC')
            ->limit(5)
            ->findAll();

        return $this->respond([
            'status' => 'success',
            'data'   => [
                'total_users'             => $totalUsers,
                'total_events'            => $totalEvents,
                'total_registrations'     => $totalRegs,
                'registrations_by_status' => $regByStatus,
                'events_by_status'        => $evtByStatus,
                'recent_registrations'    => $recentRegs,
                'top_events'              => $topEvents,
            ],
        ]);
    }

    public function stats(): ResponseInterface
    {
        return $this->dashboard();
    }

    // ══════════════════════════════════════════════════════════
    // USERS
    // ══════════════════════════════════════════════════════════

    public function userIndex(): ResponseInterface
    {
        $q    = $this->request->getGet('q');
        $role = $this->request->getGet('role');

        // fixed: full_name instead of name
        $builder = $this->userModel
            ->select('user_id, username, full_name, email, role, status, created_at');

        if ($q) {
            $builder->groupStart()
                ->like('full_name', $q)
                ->orLike('email', $q)
                ->groupEnd();
        }
        if ($role) $builder->where('role', $role);

        $all    = $builder->orderBy('created_at', 'DESC')->findAll();
        $result = $this->paginate($all, $this->page(), $this->perPage());

        return $this->respond(['status' => 'success'] + $result);
    }

    public function userShow(int $id): ResponseInterface
    {
        // fixed: full_name instead of name
        $user = $this->userModel
            ->select('user_id, username, full_name, email, role, status, created_at')
            ->find($id);

        if (!$user) return $this->failNotFound("User #{$id} not found.");

        $user['registration_count'] = $this->registrationModel
            ->where('user_id', $id)
            ->countAllResults();

        return $this->respond(['status' => 'success', 'data' => $user]);
    }

    public function userCreate(): ResponseInterface
    {
        $json  = $this->request->getJSON(true);
        $rules = [
            'full_name' => 'required|min_length[2]|max_length[100]',  // fixed
            'email'     => 'required|valid_email|is_unique[users.email]',
            'password'  => 'required|min_length[8]',
            'role'      => 'required|in_list[admin,user]',
        ];

        if (!$this->validateData($json ?? [], $rules)) {
            return $this->failValidationErrors($this->validator->getErrors());
        }

        $id = $this->userModel->insert([
            'username'  => esc($json['full_name']),           // fixed
            'full_name' => esc($json['full_name']),           // fixed
            'email'     => esc($json['email']),
            'password'  => password_hash($json['password'], PASSWORD_BCRYPT),
            'role'      => $json['role'],
        ]);

        return $this->respondCreated([
            'status'  => 'success',
            'message' => 'User created.',
            'data'    => ['user_id' => $id],
        ]);
    }

    public function userUpdate(int $id): ResponseInterface
    {
        if (!$this->userModel->find($id)) return $this->failNotFound("User #{$id} not found.");

        $json  = $this->request->getJSON(true);
        $rules = [
            'full_name' => 'if_exist|min_length[2]|max_length[100]',  // fixed
            'email'     => "if_exist|valid_email|is_unique[users.email,user_id,{$id}]",
            'role'      => 'if_exist|in_list[admin,user]',
        ];

        if (!$this->validateData($json ?? [], $rules)) {
            return $this->failValidationErrors($this->validator->getErrors());
        }

        // fixed: full_name instead of name
        $updateData = array_intersect_key($json ?? [], array_flip(['full_name', 'email', 'role']));
        foreach (['full_name', 'email'] as $f) {
            if (isset($updateData[$f])) $updateData[$f] = esc($updateData[$f]);
        }

        $this->userModel->update($id, $updateData);

        return $this->respond(['status' => 'success', 'message' => 'User updated.']);
    }

    public function userDelete(int $id): ResponseInterface
    {
        if (!$this->userModel->find($id)) return $this->failNotFound("User #{$id} not found.");

        if ($id === (int) session()->get('user_id')) {
            return $this->failForbidden('You cannot delete your own account.');
        }

        $this->userModel->delete($id);

        return $this->respond(['status' => 'success', 'message' => 'User deleted.']);
    }

    // ══════════════════════════════════════════════════════════
    // EVENTS
    // ══════════════════════════════════════════════════════════

    public function eventIndex(): ResponseInterface
    {
        $q          = $this->request->getGet('q');
        $status     = $this->request->getGet('status');
        $categoryId = $this->request->getGet('category_id');

        $builder = $this->eventModel
            ->select('events.*, categories.name AS category_name,
                      COUNT(registrations.registration_id) AS registration_count')
            ->join('categories',    'categories.category_id = events.category_id', 'left')
            ->join('registrations', 'registrations.event_id = events.event_id',    'left')
            ->groupBy('events.event_id');

        if ($q) {
            $builder->groupStart()
                ->like('events.title', $q)
                ->orLike('events.description', $q)
                ->groupEnd();
        }
        if ($status)     $builder->where('events.status', $status);
        if ($categoryId) $builder->where('events.category_id', $categoryId);

        $all    = $builder->orderBy('events.event_date', 'DESC')->findAll();
        $result = $this->paginate($all, $this->page(), $this->perPage());

        return $this->respond(['status' => 'success'] + $result);
    }

    public function eventShow(int $id): ResponseInterface
    {
        $event = $this->eventModel
            ->select('events.*, categories.name AS category_name')
            ->join('categories', 'categories.category_id = events.category_id', 'left')
            ->find($id);

        if (!$event) return $this->failNotFound("Event #{$id} not found.");

        $event['registration_count'] = $this->registrationModel
            ->where('event_id', $id)->countAllResults();

        return $this->respond(['status' => 'success', 'data' => $event]);
    }

    public function eventCreate(): ResponseInterface
    {
        $json  = $this->request->getJSON(true);
        $rules = [
            'title'       => 'required|min_length[3]|max_length[200]',
            'description' => 'permit_empty|max_length[1000]',
            'category_id' => 'required|integer|is_not_unique[categories.category_id]',
            'event_date'  => 'required|valid_date[Y-m-d]',
            'start_time'  => 'permit_empty',
            'end_time'    => 'permit_empty',
            'location'    => 'permit_empty|max_length[255]',
            'capacity'    => 'permit_empty|integer|greater_than[0]',
            'status'      => 'required|in_list[scheduled,ongoing,completed,cancelled]',
        ];

        if (!$this->validateData($json ?? [], $rules)) {
            return $this->failValidationErrors($this->validator->getErrors());
        }

        $id = $this->eventModel->insert([
            'title'       => esc($json['title']),
            'description' => esc($json['description'] ?? ''),
            'category_id' => (int) $json['category_id'],
            'event_date'  => $json['event_date'],
            'start_time'  => $json['start_time'] ?? null,
            'end_time'    => $json['end_time']   ?? null,
            'location'    => esc($json['location'] ?? ''),
            'capacity'    => isset($json['capacity']) ? (int) $json['capacity'] : null,
            'status'      => $json['status'],
            'created_by'  => (int) session()->get('user_id'),
        ]);

        return $this->respondCreated([
            'status'  => 'success',
            'message' => 'Event created.',
            'data'    => ['event_id' => $id],
        ]);
    }

    public function eventUpdate(int $id): ResponseInterface
    {
        if (!$this->eventModel->find($id)) return $this->failNotFound("Event #{$id} not found.");

        $json  = $this->request->getJSON(true);
        $rules = [
            'title'       => 'if_exist|min_length[3]|max_length[200]',
            'description' => 'if_exist|max_length[1000]',
            'category_id' => 'if_exist|integer|is_not_unique[categories.category_id]',
            'event_date'  => 'if_exist|valid_date[Y-m-d]',
            'location'    => 'if_exist|max_length[255]',
            'capacity'    => 'if_exist|integer|greater_than[0]',
            'status'      => 'if_exist|in_list[scheduled,ongoing,completed,cancelled]',
        ];

        if (!$this->validateData($json ?? [], $rules)) {
            return $this->failValidationErrors($this->validator->getErrors());
        }

        $allowed = ['title','description','category_id','event_date','start_time','end_time','location','capacity','status'];
        $data    = array_intersect_key($json ?? [], array_flip($allowed));
        foreach (['title','description','location'] as $f) {
            if (isset($data[$f])) $data[$f] = esc($data[$f]);
        }

        $this->eventModel->update($id, $data);

        return $this->respond(['status' => 'success', 'message' => 'Event updated.']);
    }

    public function eventDelete(int $id): ResponseInterface
    {
        if (!$this->eventModel->find($id)) return $this->failNotFound("Event #{$id} not found.");
        $this->eventModel->delete($id);
        return $this->respond(['status' => 'success', 'message' => 'Event deleted.']);
    }

    // ══════════════════════════════════════════════════════════
    // REGISTRATIONS
    // ══════════════════════════════════════════════════════════

    public function registrationIndex(): ResponseInterface
    {
        $q       = $this->request->getGet('q');
        $eventId = $this->request->getGet('event_id');
        $status  = $this->request->getGet('status');

        // fixed: full_name, registered_at
        $builder = $this->registrationModel
            ->select('registrations.*, users.full_name AS user_name, users.email AS user_email,
                      events.title AS event_title, events.event_date')
            ->join('users',  'users.user_id   = registrations.user_id',  'left')
            ->join('events', 'events.event_id = registrations.event_id', 'left');

        if ($q) {
            $builder->groupStart()
                ->like('users.full_name', $q)
                ->orLike('users.email',   $q)
                ->groupEnd();
        }
        if ($eventId) $builder->where('registrations.event_id', $eventId);
        if ($status)  $builder->where('registrations.status',   $status);

        $all    = $builder->orderBy('registrations.registered_at', 'DESC')->findAll();
        $result = $this->paginate($all, $this->page(), $this->perPage());

        return $this->respond(['status' => 'success'] + $result);
    }

    public function registrationShow(int $id): ResponseInterface
    {
        // fixed: full_name
        $reg = $this->registrationModel
            ->select('registrations.*, users.full_name AS user_name, users.email AS user_email,
                      events.title AS event_title, events.event_date, events.location')
            ->join('users',  'users.user_id   = registrations.user_id',  'left')
            ->join('events', 'events.event_id = registrations.event_id', 'left')
            ->find($id);

        if (!$reg) return $this->failNotFound("Registration #{$id} not found.");

        return $this->respond(['status' => 'success', 'data' => $reg]);
    }

    public function registrationCreate(): ResponseInterface
    {
        $json  = $this->request->getJSON(true);
        $rules = [
            'user_id'  => 'required|integer|is_not_unique[users.user_id]',
            'event_id' => 'required|integer|is_not_unique[events.event_id]',
            'status'   => 'permit_empty|in_list[confirmed,pending,cancelled,waitlist]',
        ];

        if (!$this->validateData($json ?? [], $rules)) {
            return $this->failValidationErrors($this->validator->getErrors());
        }

        $id = $this->registrationModel->insert([
            'user_id'       => (int) $json['user_id'],
            'event_id'      => (int) $json['event_id'],
            'status'        => $json['status'] ?? 'confirmed',
            'registered_at' => date('Y-m-d H:i:s'),
        ]);

        return $this->respondCreated([
            'status'  => 'success',
            'message' => 'Registration created.',
            'data'    => ['registration_id' => $id],
        ]);
    }

    public function registrationUpdate(int $id): ResponseInterface
    {
        return $this->registrationUpdateStatus($id);
    }

    public function registrationUpdateStatus(int $id): ResponseInterface
    {
        if (!$this->registrationModel->find($id)) return $this->failNotFound("Registration #{$id} not found.");

        $json  = $this->request->getJSON(true);
        $rules = ['status' => 'required|in_list[confirmed,pending,cancelled,waitlist]'];

        if (!$this->validateData($json ?? [], $rules)) {
            return $this->failValidationErrors($this->validator->getErrors());
        }

        $this->registrationModel->update($id, ['status' => $json['status']]);

        return $this->respond(['status' => 'success', 'message' => 'Registration status updated.']);
    }

    public function registrationDelete(int $id): ResponseInterface
    {
        if (!$this->registrationModel->find($id)) return $this->failNotFound("Registration #{$id} not found.");
        $this->registrationModel->delete($id);
        return $this->respond(['status' => 'success', 'message' => 'Registration deleted.']);
    }

    // ══════════════════════════════════════════════════════════
    // CATEGORIES
    // ══════════════════════════════════════════════════════════

    public function categoryIndex(): ResponseInterface
    {
        $categories = $this->categoryModel
            ->select('categories.*, COUNT(events.event_id) AS event_count')
            ->join('events', 'events.category_id = categories.category_id', 'left')
            ->groupBy('categories.category_id')
            ->orderBy('categories.name', 'ASC')
            ->findAll();

        return $this->respond(['status' => 'success', 'data' => $categories]);
    }

    public function categoryShow(int $id): ResponseInterface
    {
        $category = $this->categoryModel->find($id);
        if (!$category) return $this->failNotFound("Category #{$id} not found.");
        return $this->respond(['status' => 'success', 'data' => $category]);
    }

    public function categoryCreate(): ResponseInterface
    {
        $json  = $this->request->getJSON(true);
        $rules = [
            'name'        => 'required|min_length[2]|max_length[100]|is_unique[categories.name]',
            'description' => 'permit_empty|max_length[500]',
        ];

        if (!$this->validateData($json ?? [], $rules)) {
            return $this->failValidationErrors($this->validator->getErrors());
        }

        $id = $this->categoryModel->insert([
            'name'        => esc($json['name']),
            'description' => esc($json['description'] ?? ''),
        ]);

        return $this->respondCreated([
            'status'  => 'success',
            'message' => 'Category created.',
            'data'    => ['category_id' => $id],
        ]);
    }

    public function categoryUpdate(int $id): ResponseInterface
    {
        if (!$this->categoryModel->find($id)) return $this->failNotFound("Category #{$id} not found.");

        $json  = $this->request->getJSON(true);
        $rules = [
            'name'        => "if_exist|min_length[2]|max_length[100]|is_unique[categories.name,category_id,{$id}]",
            'description' => 'if_exist|max_length[500]',
        ];

        if (!$this->validateData($json ?? [], $rules)) {
            return $this->failValidationErrors($this->validator->getErrors());
        }

        $data = array_intersect_key($json ?? [], array_flip(['name', 'description']));
        foreach ($data as $k => $v) $data[$k] = esc($v);

        $this->categoryModel->update($id, $data);

        return $this->respond(['status' => 'success', 'message' => 'Category updated.']);
    }

    public function categoryDelete(int $id): ResponseInterface
    {
        if (!$this->categoryModel->find($id)) return $this->failNotFound("Category #{$id} not found.");

        $eventCount = $this->eventModel->where('category_id', $id)->countAllResults();
        if ($eventCount > 0) {
            return $this->fail("Cannot delete: {$eventCount} event(s) use this category.", 409);
        }

        $this->categoryModel->delete($id);
        return $this->respond(['status' => 'success', 'message' => 'Category deleted.']);
    }

    // ══════════════════════════════════════════════════════════
    // ATTENDANCE
    // ══════════════════════════════════════════════════════════

    public function attendanceIndex(): ResponseInterface
    {
        $eventId = $this->request->getGet('event_id');
        $db      = \Config\Database::connect();
        $builder = $db->table('attendance')
            ->select('attendance.*, users.full_name AS user_name, events.title AS event_title')
            ->join('users',  'users.user_id   = attendance.user_id',  'left')
            ->join('events', 'events.event_id = attendance.event_id', 'left');

        if ($eventId) $builder->where('attendance.event_id', $eventId);

        $rows   = $builder->orderBy('attendance.check_in', 'DESC')->get()->getResultArray();
        $result = $this->paginate($rows, $this->page(), $this->perPage());

        return $this->respond(['status' => 'success'] + $result);
    }

    public function attendanceByEvent(int $id): ResponseInterface
    {
        $db   = \Config\Database::connect();
        $rows = $db->table('attendance')
            ->select('attendance.*, users.full_name AS user_name')
            ->join('users', 'users.user_id = attendance.user_id', 'left')
            ->where('attendance.event_id', $id)
            ->orderBy('attendance.check_in', 'ASC')
            ->get()->getResultArray();

        return $this->respond(['status' => 'success', 'data' => $rows]);
    }

    public function attendanceShow(int $id): ResponseInterface
    {
        $db  = \Config\Database::connect();
        $row = $db->table('attendance')->where('attendance_id', $id)->get()->getRowArray();
        if (!$row) return $this->failNotFound("Attendance #{$id} not found.");
        return $this->respond(['status' => 'success', 'data' => $row]);
    }

    public function attendanceCheckIn(): ResponseInterface
    {
        $json = $this->request->getJSON(true);
        $rules = ['registration_id' => 'required|integer'];

        if (!$this->validateData($json ?? [], $rules)) {
            return $this->failValidationErrors($this->validator->getErrors());
        }

        $reg = $this->registrationModel->find((int) $json['registration_id']);
        if (!$reg) return $this->failNotFound('Registration not found.');

        $db = \Config\Database::connect();
        $db->table('attendance')->insert([
            'registration_id' => $reg['registration_id'],
            'event_id'        => $reg['event_id'],
            'user_id'         => $reg['user_id'],
            'check_in'        => date('Y-m-d H:i:s'),
            'status'          => 'present',
        ]);

        return $this->respondCreated(['status' => 'success', 'message' => 'Checked in.']);
    }

    public function attendanceCheckOut(): ResponseInterface
    {
        $json  = $this->request->getJSON(true);
        $rules = ['registration_id' => 'required|integer'];

        if (!$this->validateData($json ?? [], $rules)) {
            return $this->failValidationErrors($this->validator->getErrors());
        }

        $db  = \Config\Database::connect();
        $row = $db->table('attendance')
            ->where('registration_id', (int) $json['registration_id'])
            ->get()->getRowArray();

        if (!$row) return $this->failNotFound('Attendance record not found.');

        $db->table('attendance')
            ->where('attendance_id', $row['attendance_id'])
            ->update(['check_out' => date('Y-m-d H:i:s')]);

        return $this->respond(['status' => 'success', 'message' => 'Checked out.']);
    }

    public function attendanceUpdate(int $id): ResponseInterface
    {
        $db  = \Config\Database::connect();
        $row = $db->table('attendance')->where('attendance_id', $id)->get()->getRowArray();
        if (!$row) return $this->failNotFound("Attendance #{$id} not found.");

        $json = $this->request->getJSON(true);
        $allowed = ['check_in','check_out','status','notes'];
        $data    = array_intersect_key($json ?? [], array_flip($allowed));

        $db->table('attendance')->where('attendance_id', $id)->update($data);

        return $this->respond(['status' => 'success', 'message' => 'Attendance updated.']);
    }

    public function attendanceDelete(int $id): ResponseInterface
    {
        $db  = \Config\Database::connect();
        $row = $db->table('attendance')->where('attendance_id', $id)->get()->getRowArray();
        if (!$row) return $this->failNotFound("Attendance #{$id} not found.");

        $db->table('attendance')->where('attendance_id', $id)->delete();
        return $this->respond(['status' => 'success', 'message' => 'Attendance deleted.']);
    }

    // ══════════════════════════════════════════════════════════
    // REPORTS
    // ══════════════════════════════════════════════════════════

    public function reportEvents(): ResponseInterface
    {
        $dateFrom = $this->request->getGet('date_from');
        $dateTo   = $this->request->getGet('date_to');
        $status   = $this->request->getGet('status');

        $builder = $this->eventModel
            ->select('events.event_id, events.title, events.event_date, events.status,
                      events.capacity, categories.name AS category_name,
                      COUNT(registrations.registration_id) AS total_registrations,
                      SUM(registrations.status = "confirmed") AS confirmed,
                      SUM(registrations.status = "pending")   AS pending,
                      SUM(registrations.status = "cancelled") AS cancelled')
            ->join('categories',    'categories.category_id = events.category_id', 'left')
            ->join('registrations', 'registrations.event_id = events.event_id',    'left')
            ->groupBy('events.event_id');

        if ($dateFrom) $builder->where('events.event_date >=', $dateFrom);
        if ($dateTo)   $builder->where('events.event_date <=', $dateTo);
        if ($status)   $builder->where('events.status', $status);

        $rows = $builder->orderBy('events.event_date', 'DESC')->findAll();

        foreach ($rows as &$row) {
            $cap = (int) ($row['capacity'] ?? 0);
            $row['fill_rate'] = $cap > 0
                ? round((int) $row['total_registrations'] / $cap * 100, 1) . '%'
                : 'N/A';
        }
        unset($row);

        return $this->respond([
            'status' => 'success',
            'data'   => $rows,
            'meta'   => ['generated_at' => date('Y-m-d H:i:s')],
        ]);
    }

    public function reportRegistrations(): ResponseInterface
    {
        $dateFrom = $this->request->getGet('date_from');
        $dateTo   = $this->request->getGet('date_to');
        $status   = $this->request->getGet('status');
        $eventId  = $this->request->getGet('event_id');

        // fixed: full_name, registered_at
        $builder = $this->registrationModel
            ->select('registrations.registration_id, registrations.status,
                      registrations.registered_at,
                      users.full_name AS user_name, users.email AS user_email,
                      events.title AS event_title, events.event_date,
                      events.location, categories.name AS category_name')
            ->join('users',      'users.user_id          = registrations.user_id',  'left')
            ->join('events',     'events.event_id        = registrations.event_id', 'left')
            ->join('categories', 'categories.category_id = events.category_id',     'left');

        if ($dateFrom) $builder->where('registrations.registered_at >=', $dateFrom . ' 00:00:00');
        if ($dateTo)   $builder->where('registrations.registered_at <=', $dateTo   . ' 23:59:59');
        if ($status)   $builder->where('registrations.status', $status);
        if ($eventId)  $builder->where('registrations.event_id', $eventId);

        $rows = $builder->orderBy('registrations.registered_at', 'DESC')->findAll();

        return $this->respond([
            'status' => 'success',
            'data'   => $rows,
            'meta'   => ['total' => count($rows), 'generated_at' => date('Y-m-d H:i:s')],
        ]);
    }

    public function reportAttendance(): ResponseInterface
    {
        $eventId  = $this->request->getGet('event_id');
        $dateFrom = $this->request->getGet('date_from');
        $dateTo   = $this->request->getGet('date_to');

        $db      = \Config\Database::connect();
        $builder = $db->table('attendance')
            ->select('attendance.*, users.full_name AS user_name, events.title AS event_title')
            ->join('users',  'users.user_id   = attendance.user_id',  'left')
            ->join('events', 'events.event_id = attendance.event_id', 'left');

        if ($eventId)  $builder->where('attendance.event_id', $eventId);
        if ($dateFrom) $builder->where('attendance.check_in >=', $dateFrom . ' 00:00:00');
        if ($dateTo)   $builder->where('attendance.check_in <=', $dateTo   . ' 23:59:59');

        $rows = $builder->orderBy('attendance.check_in', 'DESC')->get()->getResultArray();

        return $this->respond([
            'status' => 'success',
            'data'   => $rows,
            'meta'   => ['total' => count($rows), 'generated_at' => date('Y-m-d H:i:s')],
        ]);
    }

    public function reportUsers(): ResponseInterface
    {
        $users = $this->userModel
            ->select('users.user_id, users.full_name, users.email, users.role,
                      users.created_at, COUNT(registrations.registration_id) AS total_registrations')
            ->join('registrations', 'registrations.user_id = users.user_id', 'left')
            ->groupBy('users.user_id')
            ->orderBy('total_registrations', 'DESC')
            ->findAll();

        return $this->respond([
            'status' => 'success',
            'data'   => $users,
            'meta'   => ['generated_at' => date('Y-m-d H:i:s')],
        ]);
    }

    public function reportSummary(): ResponseInterface
    {
        return $this->dashboard();
    }

    // ══════════════════════════════════════════════════════════
    // EXPORT
    // ══════════════════════════════════════════════════════════

    public function exportEvents(): ResponseInterface        { return $this->eventIndex(); }
    public function exportRegistrations(): ResponseInterface { return $this->reportRegistrations(); }
    public function exportAttendance(): ResponseInterface    { return $this->reportAttendance(); }
    public function exportUsers(): ResponseInterface         { return $this->reportUsers(); }
}