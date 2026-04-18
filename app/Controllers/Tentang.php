<?php

namespace App\Controllers;

use App\Models\ModelKontak;

class Tentang extends BaseController
{
    public function index()
    {
        $model = new ModelKontak();
        $data = [
            'judul' => 'Tentang',
            'page' => 'v_tentang',
            'testimoni' => $model->orderBy('created_at', 'DESC')->findAll() // Mengambil testimoni dari database
        ];

        return view('v_front_end', $data);
    }
}
