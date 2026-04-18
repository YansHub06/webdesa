<?php

namespace App\Controllers;
use App\Models\ModelPenduduk;

class Dusun extends BaseController
{
    public function index()
    {
        $model = new ModelPenduduk();
        $data = [
            'judul' => 'Batas Dusun',
            'page' => 'v_dusun',
            'penduduk' => $model->AllData(),
        ];
        
        return view('v_front_end', $data);
    }
}
