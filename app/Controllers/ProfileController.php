<?php

namespace App\Controllers;

use App\Models\UserModel;

class ProfileController extends BaseController
{
    protected $userModel;

    public function __construct()
    {
        $this->userModel = new UserModel();
    }

    public function index()
    {
        return view('v_profile');
    }

    public function update()
    {
        $id = session()->get('id_user');

        $data = [
            'nama'     => $this->request->getPost('nama'),
            'username' => $this->request->getPost('username'),
            'email'    => $this->request->getPost('email'),
        ];

        $this->userModel->update($id, $data);

        // update session
        session()->set($data);

        return redirect()->to('/profile')
                         ->with('success', 'Profile berhasil diupdate');
    }

    public function changePassword()
    {
        $id = session()->get('id_user');

        $user = $this->userModel->find($id);

        $oldPassword = $this->request->getPost('old_password');
        $newPassword = $this->request->getPost('new_password');
        $confirmPassword = $this->request->getPost('confirm_password');

        // cek password lama
        if (!password_verify($oldPassword, $user['password'])) {

            return redirect()->back()
                             ->with('error', 'Password lama salah');
        }

        // cek konfirmasi password
        if ($newPassword != $confirmPassword) {

            return redirect()->back()
                             ->with('error', 'Konfirmasi password tidak cocok');
        }

        $this->userModel->update($id, [
            'password' => password_hash($newPassword, PASSWORD_DEFAULT)
        ]);

        return redirect()->to('/profile')
                         ->with('success', 'Password berhasil diubah');
    }
}