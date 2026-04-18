<?php

namespace App\Controllers;

use App\Models\ModelBerita;

class BeritaUser extends BaseController
{
    public function index()
    {
        helper('text');

        $model = new ModelBerita();
        $data = [
            'judul' => 'BeritaUser',
            'page'  => 'v_berita',
            'berita' => $model->orderBy('tgl_berita', 'DESC')->findAll() // Urutkan dari terbaru
        ];
        return view('v_front_end', $data);
    }

    public function detail($id)
{
    
    $model = new ModelBerita();
    $komentarModel = new \App\Models\ModelKomentar();

    $berita = $model->find($id);
    if (!$berita) {
        throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound();
    }

    // Ambil semua komentar untuk berita ini
    $komentarMentah = $komentarModel
        ->where('id_berita', $id)
        ->orderBy('created_at', 'ASC')
        ->findAll();

    // Susun komentar bersarang (nested) 1 tingkat
    $komentar = [];
    foreach ($komentarMentah as $row) {
        if ($row['parent_id']) {
            // Ini balasan komentar
            $komentar[$row['parent_id']]['balasan'][] = $row;
        } else {
            // Ini komentar utama
            $komentar[$row['id_komentar']] = $row + ['balasan' => []];
        }
    }

    $data = [
        'judul'    => 'Detail Berita',
        'page'     => 'v_detail_berita',
        'berita'   => $berita,
        'komentar' => array_values($komentar) // Reset array index agar rapi di view
    ];

    return view('v_front_end', $data);
}

    
}
