<?php

namespace App\Controllers;

class Profil extends BaseController
{
    public function index()
    {
        $data = ['title' => 'Profil Saya - SI CUBIT'];
        return view('profil/index', $data);
    }
}