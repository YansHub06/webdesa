<?php

namespace App\Controllers;

use App\Models\ModelAdmin;
use App\Models\ModelStruktur;

class Admin extends BaseController
{
    protected $dataModel;

    public function __construct()
    {
        $this->dataModel = new ModelAdmin();
    }

    

    public function index()
    {
        $data = [
            'judul' => 'Dashboard',
            'page' => 'v_admin',  // Pastikan nama view sesuai dengan file view yang ada
            'jumlahStruktur' => $this->dataModel->getStrukturCount(),
            'jumlahBerita' => $this->dataModel->getBeritaCount(),
            'jumlahPenduduk' => $this->dataModel->getPendudukCount(),
            'jumlahGaleri' => $this->dataModel->getGaleriCount(),
        ];

        return view('v_back_end', $data);  // Pastikan view yang dimaksud ada
    }

}
