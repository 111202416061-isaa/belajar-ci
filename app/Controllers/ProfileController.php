<?php

namespace App\Controllers;

use App\Controllers\BaseController;

class ProfileController extends BaseController
{
    public function index()
    {
        $session = session();

        $data = [
            'username'  => $session->get('username'),
            'role'      => $session->get('role'),
            'email'     => $session->get('email'),
            'loginTime' => $session->get('loginTime'),
            'isLoggedIn'=> $session->get('isLoggedIn') ? 'Sudah Login' : 'Belum Login',
        ];

        return view('v_profile', $data);
    }
}