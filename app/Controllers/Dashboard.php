<?php

namespace App\Controllers;

class Dashboard extends BaseController
{
    public function index()
    {
        $data = [
            'title' => 'Dashboard SI CUBIT',
            'nama_ibu' => 'Sarah' // Nantinya ini diambil dari session/database
        ];
        
        return view('dashboard/index', $data);
    }
}