<?php

namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;

class UserSeeder extends Seeder
{
    public function run()
    {
        // Hapus user lama (opsional, biar bersih)
        $this->db->table('users')->truncate();

        $data = [
            'username' => 'admin',
            // Password asli: admin123
            'password' => password_hash('admin123', PASSWORD_DEFAULT), 
            'nama'     => 'Super Admin',
            'role'     => 'admin',
            'created_at' => date('Y-m-d H:i:s')
        ];

        $this->db->table('users')->insert($data);
    }
}