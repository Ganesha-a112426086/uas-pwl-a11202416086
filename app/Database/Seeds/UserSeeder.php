<?php

namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;

class UserSeeder extends Seeder
{
    public function run()
    {
        // Clear existing data to avoid duplicates
        $this->db->table('users')->truncate();

        $data = [
            'username'   => 'april',
            'password'   => md5('123'), // 202cb962ac59075b964b07152d234b70
            'role'       => 'admin',
            'created_at' => date('Y-m-d H:i:s'),
            'updated_at' => date('Y-m-d H:i:s'),
        ];

        $this->db->table('users')->insert($data);
    }
}
