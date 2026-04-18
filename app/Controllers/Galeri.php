<?php

namespace App\Controllers;

use App\Models\ModelGaleri;

class Galeri extends BaseController
{
    public function index()
    {
        $model = new ModelGaleri();
        $data = [
            'judul' => 'Galeri Foto',
            'page' => 'v_galeri',
            'galeri' => $model->orderBy('id_galeri', 'DESC')->findAll() // Mengambil testimoni dari database
        ];

        return view('v_front_end', $data);
    }
}
