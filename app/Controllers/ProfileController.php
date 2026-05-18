<?php

namespace App\Controllers;

use App\Controllers\BaseController;

class ProfileController extends BaseController
{
    public function index()
    {
        $data = [
            'username'   => session()->get('username'),
            'role'       => session()->get('role'),
            'email'      => session()->get('email'),
            'login_time' => date('Y-m-d H:i:s', session()->get('login_time')),
            'isLoggedIn' => (bool) session()->get('logged_in'),
        ];

       return view('v_profile', $data);
    }
}