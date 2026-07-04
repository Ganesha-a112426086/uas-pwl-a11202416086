<?php

namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;

class PelangganSeeder extends Seeder
{
    public function run()
    {
        $this->db->table('pelanggan')->truncate();

        $data = [
            [
                'nama_pelanggan' => 'Sena',
                'no_hp'          => '081234567890',
                'alamat'         => 'Jl. Imam Bonjol No. 207, Semarang',
                'created_at'     => date('Y-m-d H:i:s'),
                'updated_at'     => date('Y-m-d H:i:s'),
            ],
            [
                'nama_pelanggan' => 'Defri',
                'no_hp'          => '089876543210',
                'alamat'         => 'Jl. Nakula I, Semarang',
                'created_at'     => date('Y-m-d H:i:s'),
                'updated_at'     => date('Y-m-d H:i:s'),
            ],
            [
                'nama_pelanggan' => 'Aprilia',
                'no_hp'          => '085612345678',
                'alamat'         => 'Kintelan, Semarang',
                'created_at'     => date('Y-m-d H:i:s'),
                'updated_at'     => date('Y-m-d H:i:s'),
            ]
        ];

        $this->db->table('pelanggan')->insertBatch($data);
    }
}
