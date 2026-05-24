<?php
namespace App\Controllers;

use App\Models\UserModel;

class Auth extends BaseController
{
    public function login()
    {
        if (session()->get('isLoggedIn')) {
            return $this->redirectByRole(session()->get('role'));
        }
        return view('auth/login');
    }

    public function attemptLogin()
    {
        $email    = $this->request->getPost('email');
        $password = $this->request->getPost('password');

        if (empty($email) || empty($password)) {
            return redirect()->to('/auth/login')
                ->with('error', 'Email and password are required.');
        }

        $model = new UserModel();
        $user  = $model->getUserByEmail($email);

        if (!$user) {
            return redirect()->to('/auth/login')
                ->with('error', 'Invalid email or password.');
        }

        // Auto-fix plain text passwords on first login
        if (!str_starts_with($user['password'], '$2y$')) {
            if ($user['password'] === $password) {
                $hashed = password_hash($password, PASSWORD_BCRYPT);
                $model->update($user['user_id'], ['password' => $hashed]);
                $user['password'] = $hashed;
            } else {
                return redirect()->to('/auth/login')
                    ->with('error', 'Invalid email or password.');
            }
        }

        if (!password_verify($password, $user['password'])) {
            return redirect()->to('/auth/login')
                ->with('error', 'Invalid email or password.');
        }

        session()->set([
            'user_id'    => $user['user_id'],
            'username'   => $user['username'],
            'email'      => $user['email'],
            'role'       => $user['role'],
            'isLoggedIn' => true,
        ]);

        return $this->redirectByRole($user['role']);
    }

    public function debugLogin()
    {
        $model = new UserModel();
        $user  = $model->getUserByEmail('admin@system.com');

        echo '<pre>';
        echo 'User found: '   . ($user ? 'YES' : 'NO')  . "\n";
        if ($user) {
            echo 'user_id:   ' . $user['user_id']  . "\n";
            echo 'email:     ' . $user['email']    . "\n";
            echo 'username:  ' . $user['username'] . "\n";
            echo 'role:      ' . $user['role']     . "\n";
            echo 'is bcrypt: ' . (str_starts_with($user['password'], '$2y$') ? 'YES' : 'NO') . "\n";
            echo 'verify admin123: ' . (password_verify('admin123', $user['password']) ? 'PASS ✓' : 'FAIL ✗') . "\n";
        }
        echo '</pre>';
        exit;
    }

    public function logout()
    {
        session()->destroy();
        return redirect()->to('/auth/login');
    }

    private function redirectByRole(string $role)
    {
        return $role === 'admin'
            ? redirect()->to('/admin/dashboard')
            : redirect()->to('/dashboard');
    }
}