<?php

namespace App\Controllers;

use App\Models\ModelKontak;

class Sejarah extends BaseController
{
    public function index()
    {
        $model = new ModelKontak();
        $data = [
            'judul' => 'Sejarah',
            'page' => 'v_sejarah',
            'testimoni' => $model->orderBy('created_at', 'DESC')->findAll() // Mengambil testimoni dari database
        ];

        return view('v_front_end', $data);
    }
}
