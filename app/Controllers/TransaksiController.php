<?php

namespace App\Controllers;

use App\Controllers\BaseController;
use App\Models\MenuModel;
use App\Models\PesananModel;
use App\Libraries\Cart;

class TransaksiController extends BaseController
{
    protected $cart;
    protected $menuModel;
    protected $pesananModel;

    public function __construct()
    {
        $this->cart = new Cart();
        $this->menuModel = new MenuModel();
        $this->pesananModel = new PesananModel();
    }

    // Tampilkan halaman keranjang belanja
    public function index()
    {
        $data = [
            'title'     => 'Keranjang Pesanan - Burjo Kekinian',
            'cartItems' => $this->cart->contents(),
            'cartTotal' => $this->cart->total()
        ];
        return view('v_keranjang', $data);
    }

    // Tambah item ke keranjang belanja
    public function tambah($id)
    {
        $menu = $this->menuModel->find($id);
        if ($menu) {
            $this->cart->insert([
                'id'    => $menu['id_menu'],
                'name'  => $menu['nama_menu'],
                'price' => $menu['harga'],
                'qty'   => 1,
                'foto'  => $menu['foto']
            ]);
            session()->setFlashdata('success', $menu['nama_menu'] . ' berhasil ditambahkan ke keranjang.');
        } else {
            session()->setFlashdata('failed', 'Menu tidak ditemukan.');
        }
        return redirect()->to(base_url('/menu'));
    }

    // Update quantity barang/layanan
    public function update()
    {
        $id = $this->request->getPost('id');
        $qty = intval($this->request->getPost('qty'));
        
        if ($id && $qty !== null) {
            $this->cart->update($id, $qty);
            session()->setFlashdata('success', 'Keranjang berhasil diperbarui.');
        } else {
            session()->setFlashdata('failed', 'Gagal memperbarui keranjang.');
        }
        return redirect()->to(base_url('/cart'));
    }

    // Hapus item dari cart
    public function hapus($id)
    {
        if ($id) {
            $this->cart->remove($id);
            session()->setFlashdata('success', 'Item berhasil dihapus dari keranjang.');
        }
        return redirect()->to(base_url('/cart'));
    }

    // Mengosongkan keranjang belanja
    public function kosongkan()
    {
        $this->cart->destroy();
        session()->setFlashdata('success', 'Keranjang belanja dikosongkan.');
        return redirect()->to(base_url('/cart'));
    }

    // Checkout keranjang (Proses checkout memasukkan semua item ke pesanan)
    public function checkout()
    {
        $cartItems = $this->cart->contents();
        $namaPemesan = $this->request->getPost('nama_pemesan');

        if (empty($cartItems)) {
            session()->setFlashdata('failed', 'Keranjang masih kosong!');
            return redirect()->to(base_url('/cart'));
        }

        if (empty($namaPemesan)) {
            session()->setFlashdata('failed', 'Nama pemesan wajib diisi untuk checkout.');
            return redirect()->to(base_url('/cart'))->withInput();
        }

        // Loop dan simpan ke database tabel pesanan
        foreach ($cartItems as $item) {
            $this->pesananModel->save([
                'nama_pemesan' => $namaPemesan,
                'nama_menu'    => $item['name'],
                'jumlah'       => $item['qty'],
                'total_harga'  => $item['subtotal']
            ]);
        }

        // Kosongkan keranjang setelah checkout sukses
        $this->cart->destroy();

        session()->setFlashdata('success', 'Pesanan berhasil dikirim! Silakan menunggu.');
        return redirect()->to(base_url('/pesanan'));
    }
}
