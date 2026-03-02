<?php

namespace App\Controllers;

class Laktasi extends BaseController
{
    public function cek()
    {
        $data = [
            'title' => 'Cek Kelancaran ASI - SI CUBIT',
        ];
        
        return view('laktasi/cek', $data);
    }
}