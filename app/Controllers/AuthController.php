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

            $dataUser = [
                'id'       => 1,
                'username' => 'Rizky Cahya Ramadhan',
                'email'    => '111202415854@mhs.dinus.ac.id',
                'password' => '202cb962ac59075b964b07152d234b70',
                'role'     => 'admin'
            ];

            if ($username == $dataUser['username']) {

                if (md5($password) == $dataUser['password']) {

                    session()->set([
                        'id'         => $dataUser['id'],
                        'username'   => $dataUser['username'],
                        'email'      => $dataUser['email'],
                        'role'       => $dataUser['role'],
                        'login_time' => gmdate('Y-m-d H:i:s'),
                        'logged_in'  => true
                    ]);

                    return redirect()->to(base_url('/'));

                } else {

                    session()->setFlashdata(
                        'failed',
                        'Username & Password Salah'
                    );

                    return redirect()->back();
                }

            } else {

                session()->setFlashdata(
                    'failed',
                    'Username Tidak Ditemukan'
                );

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