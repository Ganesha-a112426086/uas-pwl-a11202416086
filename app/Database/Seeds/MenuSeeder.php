<?php

namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;

class MenuSeeder extends Seeder
{
    public function run()
    {
        // Disable foreign key checks temporarily if needed, but menu has no FK
        $this->db->table('menu')->truncate();

        $data = [
            [
                'nama_menu'  => 'Indomie Dok-Dok',
                'kategori'   => 'Makanan',
                'deskripsi'  => 'Indomie kuah kental dengan telur dan sayur.',
                'foto'       => 'default.jpg',
                'harga'      => 12000,
                'created_at' => date('Y-m-d H:i:s'),
                'updated_at' => date('Y-m-d H:i:s'),
            ],
            [
                'nama_menu'  => 'Nasi Goreng Telur',
                'kategori'   => 'Makanan',
                'deskripsi'  => 'Nasi goreng special dengan telur mata sapi dan kerupuk.',
                'foto'       => 'default.jpg',
                'harga'      => 12000,
                'created_at' => date('Y-m-d H:i:s'),
                'updated_at' => date('Y-m-d H:i:s'),
            ],
            [
                'nama_menu'  => 'Es Teh Manis',
                'kategori'   => 'Minuman',
                'deskripsi'  => 'Teh manis dingin menyegarkan.',
                'foto'       => 'default.jpg',
                'harga'      => 3000,
                'created_at' => date('Y-m-d H:i:s'),
                'updated_at' => date('Y-m-d H:i:s'),
            ],
            [
                'nama_menu'  => 'Kopi Susu Burjo',
                'kategori'   => 'Minuman',
                'deskripsi'  => 'Kopi hitam mantap dicampur susu kental manis hangat.',
                'foto'       => 'default.jpg',
                'harga'      => 5000,
                'created_at' => date('Y-m-d H:i:s'),
                'updated_at' => date('Y-m-d H:i:s'),
            ]
        ];

        $this->db->table('menu')->insertBatch($data);
    }
}
