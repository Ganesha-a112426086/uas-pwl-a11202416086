<?php

namespace App\Controllers;

// Memanggil kedua model yang kita butuhkan
use App\Models\MenuModel; 
use App\Models\PesananModel; 

class Home extends BaseController
{
    // 1. Halaman Utama (Home)
    public function index(): string
    {
        $data = [
            'title' => 'Selamat Datang di Burjo Kekinian'
        ];
        return view('home', $data);
    }

    // 2. Halaman Menu (Menampilkan daftar makanan dari database)
    public function menu(): string
    {
        $menuModel = new MenuModel();
        $data = [
            'title' => 'Daftar Menu - Burjo Kekinian',
            'semua_menu' => $menuModel->findAll() 
        ];
        return view('v_menu', $data);
    }

    // 3. Fungsi Simpan Pesanan (Proses INSERT data ke database)
    public function simpan_pesanan()
    {
        $pesananModel = new PesananModel();
        
        // Ambil data dari form modal
        $jumlah = $this->request->getPost('jumlah');
        $harga_satuan = $this->request->getPost('harga_satuan');
        
        // Hitung total harga otomatis di sisi server
        $total_harga = $jumlah * $harga_satuan; 

        // Simpan ke database tabel 'pesanan'
        $pesananModel->save([
            'nama_pemesan' => $this->request->getPost('nama_pemesan'),
            'nama_menu'    => $this->request->getPost('nama_menu'),
            'jumlah'       => $jumlah,
            'total_harga'  => $total_harga
        ]);

        // Setelah sukses menyimpan, langsung dialihkan ke halaman daftar pesanan
        return redirect()->to('/pesanan');
    }

    // 4. Halaman Pesanan (Menampilkan tabel semua pesanan masuk)
    public function pesanan(): string
    {
        $pesananModel = new PesananModel();
        $data = [
            'title'   => 'Data Pesanan Masuk',
            'pesanan' => $pesananModel->findAll() // Ambil semua data dari tabel pesanan
        ];
        
        return view('v_pesanan', $data);
    }
    // --- FUNGSI UNTUK MENAMPILKAN FORM TAMBAH MENU ---
   // --- FUNGSI UNTUK MENAMPILKAN FORM & TABEL MENU ---
    public function tambah_menu()
    {
        $menuModel = new MenuModel();
        $data = [
            'title' => 'Kelola Menu',
            'semua_menu' => $menuModel->findAll() // Ambil data untuk ditampilkan di tabel
        ];
        return view('v_tambah_menu', $data);
    }

    // --- FUNGSI BARU UNTUK MENGHAPUS MENU (SOFT DELETE) ---
    public function hapus_menu($id_menu)
    {
        $menuModel = new MenuModel();
        
        // Hapus data dari database (akan ter-soft-delete otomatis karena useSoftDeletes = true)
        $menuModel->delete($id_menu);
        
        // Kembalikan ke halaman kelola menu
        return redirect()->to('/tambah-menu');
    }

    // --- FUNGSI UNTUK MENGUPLOAD FOTO & SIMPAN KE DATABASE ---
    public function simpan_menu()
    {
        $menuModel = new MenuModel();
        
        // Mengambil file foto yang diupload
        $fileFoto = $this->request->getFile('foto');
        
        // Cek apakah ada foto yang diupload (kode 4 berarti tidak ada file)
        if ($fileFoto->getError() == 4) {
            $namaFoto = 'default.jpg';
        } else {
            // Generate nama acak agar file tidak bentrok, lalu pindahkan ke folder public/img
            $namaFoto = $fileFoto->getRandomName();
            $fileFoto->move('img', $namaFoto);
        }

        // Simpan semua data ke database
        $menuModel->save([
            'nama_menu' => $this->request->getPost('nama_menu'),
            'kategori'  => $this->request->getPost('kategori'),
            'deskripsi' => $this->request->getPost('deskripsi'),
            'harga'     => $this->request->getPost('harga'),
            'foto'      => $namaFoto
        ]);

        return redirect()->to('/menu');
    }
}