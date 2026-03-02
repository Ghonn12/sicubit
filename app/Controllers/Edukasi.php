<?php

namespace App\Controllers;

class Edukasi extends BaseController
{
    public function video()
    {
        $data = [
            'title' => 'Video Edukasi ASI - SI CUBIT',
        ];
        
        return view('edukasi/video', $data);
    }
}