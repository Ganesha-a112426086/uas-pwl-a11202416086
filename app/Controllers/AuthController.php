<?php

namespace App\Controllers;

use App\Controllers\BaseController;
use App\Models\UserModel;

class AuthController extends BaseController
{
    function __construct()
    {
        helper(['form', 'url']);
    }
    public function login()
    {
        if ($this->request->getPost()) {
            // Validasi input form login (Soal 03)
            $rules = [
                'username' => [
                    'rules'  => 'required|min_length[3]',
                    'errors' => [
                        'required'   => 'Username wajib diisi.',
                        'min_length' => 'Username minimal berisi 3 karakter.'
                    ]
                ],
                'password' => [
                    'rules'  => 'required|min_length[3]',
                    'errors' => [
                        'required'   => 'Password wajib diisi.',
                        'min_length' => 'Password minimal berisi 3 karakter.'
                    ]
                ]
            ];

            if (!$this->validate($rules)) {
                return view('v_login', [
                    'validation' => $this->validator
                ]);
            }

            $username = $this->request->getVar('username');
            $password = $this->request->getVar('password');

            // Ambil data user dari database (Soal 03)
            $userModel = new UserModel();
            $dataUser = $userModel->where('username', $username)->first();

            if ($dataUser) {
                if (md5($password) == $dataUser['password']) {
                    session()->set([
                        'username'   => $dataUser['username'],
                        'role'       => $dataUser['role'],
                        'isLoggedIn' => TRUE
                    ]);

                    return redirect()->to(base_url('/'));
                } else {
                    session()->setFlashdata('failed', 'Password Salah!');
                    return redirect()->back()->withInput();
                }
            } else {
                session()->setFlashdata('failed', 'Username Tidak Ditemukan!');
                return redirect()->back()->withInput();
            }
        } else {
            return view('v_login');
        }
    }
    public function logout()
    {
        session()->destroy();
        return redirect()->to('login');
    }
}
