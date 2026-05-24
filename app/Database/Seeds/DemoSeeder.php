<?php

namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;

class DemoSeeder extends Seeder
{
    public function run()
    {
        $users = [
            [
                'username'  => 'admin',
                'email'     => 'admin@system.com',
                'password'  => password_hash('admin123', PASSWORD_BCRYPT),
                'full_name' => 'System Administrator',
                'role'      => 'admin',
            ],
            [
                'username'  => 'student1',
                'email'     => 'student@test.com',
                'password'  => password_hash('user123', PASSWORD_BCRYPT),
                'full_name' => 'John Doe',
                'role'      => 'user',
            ],
        ];

        $table = $this->db->table('users');

        foreach ($users as $user) {
            $existing = $table->select('user_id')
                ->where('email', $user['email'])
                ->get()
                ->getRowArray();

            if ($existing) {
                $table->where('user_id', (int) $existing['user_id'])->update($user);
            } else {
                $table->insert($user);
            }
        }
    }
}

