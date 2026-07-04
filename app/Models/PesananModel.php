<?php
namespace App\Models;
use CodeIgniter\Model;

class PesananModel extends Model
{
    protected $table      = 'pesanan';
    protected $primaryKey = 'id_pesanan';
    // Kolom yang diizinkan untuk diisi data (Create)
    protected $allowedFields = ['nama_pemesan', 'nama_menu', 'jumlah', 'total_harga'];
}