<?php

namespace App\Controllers;

class Riwayat extends BaseController
{
    public function index()
    {
        $data = ['title' => 'Riwayat Medis Ibu - SI CUBIT'];
        return view('riwayat/index', $data);
    }
}