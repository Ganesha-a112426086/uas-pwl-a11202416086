<?php

namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;

class PesananSeeder extends Seeder
{
    public function run()
    {
        $this->db->table('pesanan')->truncate();

        $data = [
            [
                'nama_pemesan' => 'Sena',
                'nama_menu'    => 'Nasi Goreng Telur',
                'jumlah'       => 2,
                'total_harga'  => 24000,
                'created_at'   => date('Y-m-d H:i:s'),
                'updated_at'   => date('Y-m-d H:i:s'),
            ]
        ];

        $this->db->table('pesanan')->insertBatch($data);
    }
}
