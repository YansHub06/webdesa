<?php

namespace App\Controllers;

class KontakResmi extends BaseController
{
    public function index()
    {
        $data = [
            'judul' => 'Kontak Resmi',
            'page' => 'v_kontak_resmi',  // nama view yang akan kamu buat
        ];
        return view('v_front_end', $data);
    }
}
