<?php

namespace App\Controllers;

use App\Models\ModelStruktur;

class Struktur extends BaseController
{
    public function index()
    {
        $model = new ModelStruktur();
        $data = [
            'judul' => 'Struktur',
            'page' => 'v_struktur',
            'struktur' => $model->findAll() // Mengambil semua data dari tbl_struktur
        ];
        return view('v_front_end', $data);
    }
}
