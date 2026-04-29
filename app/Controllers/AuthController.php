<?php

namespace App\Controllers;

use App\Controllers\BaseController;
use CodeIgniter\HTTP\ResponseInterface;

class AuthController extends BaseController
{
    public function login()
    {
        helper('form');
        if ($this->request->getPost()) {
            $username = $this->request->getVar('username');
            $password = $this->request->getVar('password');

            $dataUser = ['username' => 'Rizky Cahya Ramadhan', 'password' => '202cb962ac59075b964b07152d234b70', 'role' => 'admin']; // passw 123

            if ($username == $dataUser['username']) {
                if (md5($password) == $dataUser['password']) {
                   session()->set([
                   'username'   => $dataUser['username'],
                   'role'       => $dataUser['role'],
                   'isLoggedIn' => TRUE,
                   'email'      => '111202415854@mhs.dinus.ac.id', // tambah ini
                   'login_time' => date('Y-m-d H:i:s'),             // tambah ini
                   ]);

                    return redirect()->to(base_url('/'));
                } else {
                    session()->setFlashdata('failed', 'Username & Password Salah');
                    return redirect()->back();
                }
            } else {
                session()->setFlashdata('failed', 'Username Tidak Ditemukan');
                return redirect()->back();
            }
        } else {
            return view('v_login');
        }
    }

    public function logout()
    {
        session()->destroy();
        return redirect()->to(base_url('login'));
    }

}
