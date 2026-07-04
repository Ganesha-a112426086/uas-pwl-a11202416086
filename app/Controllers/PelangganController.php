<?php

namespace App\Controllers;

use App\Controllers\BaseController;
use App\Models\PelangganModel;

class PelangganController extends BaseController
{
    protected $pelangganModel;

    public function __construct()
    {
        $this->pelangganModel = new PelangganModel();
    }

    // List all active customers
    public function index()
    {
        $data = [
            'title'     => 'Kelola Data Pelanggan',
            'pelanggan' => $this->pelangganModel->findAll()
        ];
        return view('v_pelanggan', $data);
    }

    // Save new customer
    public function simpan()
    {
        $rules = [
            'nama_pelanggan' => 'required',
            'no_hp'          => 'required|numeric',
            'alamat'         => 'required'
        ];

        if (!$this->validate($rules)) {
            session()->setFlashdata('failed', 'Data tidak valid. Silakan isi form dengan benar.');
            return redirect()->back()->withInput();
        }

        $this->pelangganModel->save([
            'nama_pelanggan' => $this->request->getPost('nama_pelanggan'),
            'no_hp'          => $this->request->getPost('no_hp'),
            'alamat'         => $this->request->getPost('alamat')
        ]);

        session()->setFlashdata('success', 'Data pelanggan berhasil disimpan.');
        return redirect()->to('/pelanggan');
    }

    // Update customer data
    public function update($id)
    {
        $rules = [
            'nama_pelanggan' => 'required',
            'no_hp'          => 'required|numeric',
            'alamat'         => 'required'
        ];

        if (!$this->validate($rules)) {
            session()->setFlashdata('failed', 'Data tidak valid. Gagal memperbarui data.');
            return redirect()->back()->withInput();
        }

        $this->pelangganModel->update($id, [
            'nama_pelanggan' => $this->request->getPost('nama_pelanggan'),
            'no_hp'          => $this->request->getPost('no_hp'),
            'alamat'         => $this->request->getPost('alamat')
        ]);

        session()->setFlashdata('success', 'Data pelanggan berhasil diperbarui.');
        return redirect()->to('/pelanggan');
    }

    // Soft delete customer
    public function hapus($id)
    {
        $this->pelangganModel->delete($id);

        session()->setFlashdata('success', 'Data pelanggan berhasil dihapus (Soft Delete).');
        return redirect()->to('/pelanggan');
    }
}
