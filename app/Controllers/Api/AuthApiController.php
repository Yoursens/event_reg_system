<?php

namespace App\Controllers\Api;

use App\Controllers\BaseController;
use App\Models\UserModel;
use CodeIgniter\API\ResponseTrait;
use CodeIgniter\HTTP\ResponseInterface;

/**
 * AuthApiController
 * Base URL: /api/v1/auth
 *
 * Public endpoints (no token required):
 *   POST /api/v1/auth/login
 *   POST /api/v1/auth/register
 *
 * Protected endpoint:
 *   POST /api/v1/auth/logout   (requires valid token)
 *   GET  /api/v1/auth/me       (requires valid token)
 */
class AuthApiController extends BaseController
{
    use ResponseTrait;

    protected UserModel $userModel;

    public function __construct()
    {
        $this->userModel = new UserModel();
    }

    // ──────────────────────────────────────────────────────────
    // Token helper
    // ──────────────────────────────────────────────────────────

    private function generateToken(array $user): string
    {
        $payload = base64_encode(json_encode([
            'user_id' => $user['user_id'],
            'role'    => $user['role'],
            'exp'     => time() + (int) env('JWT_TTL', 86400),
        ]));

        $secret    = env('JWT_SECRET', 'change_this_secret_in_production');
        $signature = hash_hmac('sha256', $payload, $secret);

        return $payload . '.' . $signature;
    }

    public static function verifyToken(string $token): ?array
    {
        $parts = explode('.', $token);
        if (count($parts) !== 2) return null;

        [$payload, $signature] = $parts;
        $secret   = env('JWT_SECRET', 'change_this_secret_in_production');
        $expected = hash_hmac('sha256', $payload, $secret);

        if (!hash_equals($expected, $signature)) return null;

        $data = json_decode(base64_decode($payload), true);
        if (!$data || $data['exp'] < time()) return null;

        return $data;
    }

    // ──────────────────────────────────────────────────────────
    // POST /api/v1/auth/login
    // ──────────────────────────────────────────────────────────
    public function login(): ResponseInterface
    {
        $json  = $this->request->getJSON(true);
        $rules = [
            'email'    => 'required|valid_email',
            'password' => 'required',
        ];

        if (!$this->validateData($json ?? [], $rules)) {
            return $this->failValidationErrors($this->validator->getErrors());
        }

        $user = $this->userModel->where('email', $json['email'])->first();

        if (!$user || !password_verify($json['password'], $user['password'])) {
            return $this->failUnauthorized('Invalid credentials.');
        }

        $token = $this->generateToken($user);

        // Store in session — uses full_name (DB column) mapped to user_name
        session()->set([
            'user_id'    => $user['user_id'],
            'user_name'  => $user['full_name'],  // fixed: was $user['name']
            'user_email' => $user['email'],
            'user_role'  => $user['role'],
            'api_token'  => $token,
        ]);

        return $this->respond([
            'status'  => 'success',
            'message' => 'Login successful.',
            'data'    => [
                'token'      => $token,
                'token_type' => 'Bearer',
                'expires_in' => (int) env('JWT_TTL', 86400),
                'user'       => [
                    'user_id' => $user['user_id'],
                    'name'    => $user['full_name'],  // fixed: was $user['name']
                    'email'   => $user['email'],
                    'role'    => $user['role'],
                ],
            ],
        ]);
    }

    // ──────────────────────────────────────────────────────────
    // POST /api/v1/auth/register
    // ──────────────────────────────────────────────────────────
    public function register(): ResponseInterface
    {
        $json  = $this->request->getJSON(true);
        $rules = [
            'name'             => 'required|min_length[2]|max_length[100]',
            'email'            => 'required|valid_email|is_unique[users.email]',
            'password'         => 'required|min_length[8]',
            'confirm_password' => 'required|matches[password]',
        ];

        if (!$this->validateData($json ?? [], $rules)) {
            return $this->failValidationErrors($this->validator->getErrors());
        }

        $id = $this->userModel->insert([
            'username'  => esc($json['name']),   // fixed: DB requires username
            'full_name' => esc($json['name']),   // fixed: DB column is full_name
            'email'     => esc($json['email']),
            'password'  => password_hash($json['password'], PASSWORD_BCRYPT),
            'role'      => 'user',
        ]);

        return $this->respondCreated([
            'status'  => 'success',
            'message' => 'Account created. You may now log in.',
            'data'    => ['user_id' => $id],
        ]);
    }

    // ──────────────────────────────────────────────────────────
    // POST /api/v1/auth/logout
    // ──────────────────────────────────────────────────────────
    public function logout(): ResponseInterface
    {
        session()->destroy();

        return $this->respond([
            'status'  => 'success',
            'message' => 'Logged out.',
        ]);
    }

    // ──────────────────────────────────────────────────────────
    // GET /api/v1/auth/me
    // ──────────────────────────────────────────────────────────
    public function me(): ResponseInterface
    {
        $userModel = new UserModel();
        $user      = $userModel
            ->select('user_id, full_name as name, email, role, created_at')  // fixed: full_name as name
            ->find(session()->get('user_id'));

        if (!$user) {
            return $this->failUnauthorized('Not authenticated.');
        }

        return $this->respond(['status' => 'success', 'data' => $user]);
    }
}