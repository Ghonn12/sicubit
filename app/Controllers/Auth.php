<?php

namespace App\Controllers;

class Auth extends BaseController
{
    public function login()
    {
        $data = ['title' => 'Login - SI CUBIT'];
        return view('auth/login', $data);
    }

    public function register()
    {
        $data = ['title' => 'Registrasi Akun - SI CUBIT'];
        return view('auth/register', $data);
    }
}