<?php

namespace App\Controllers;

use App\Models\ModelKontak;

class Kontak extends BaseController
{
    protected $ModelKontak;

    public function __construct()
    {
        $this->ModelKontak = new ModelKontak();
    }

    public function index()
{
    $testimoni = $this->ModelKontak
        ->orderBy('id', 'DESC')
        ->findAll();

    $data = [
        'judul' => 'Kontak',
        'page' => 'v_kontak',
        'testimoni' => $testimoni, // ini kuncinya!
    ];

    return view('v_front_end', $data);
}

    public function sendMessage()
    {
        $nama    = $this->request->getPost('nama');
        $email   = $this->request->getPost('email');
        $subject = $this->request->getPost('subject');
        $pesan   = $this->request->getPost('pesan');

        // Mengambil file gambar
        $file = $this->request->getFile('gambar');
        $gambar = null;

        if ($file && $file->isValid() && !$file->hasMoved()) {
            $gambar = $file->getRandomName(); // Generate nama unik
            $file->move('uploads/pesan/', $gambar); // Simpan gambar ke folder uploads/
        }

        // Simpan ke database
        $this->ModelKontak->save([
            'nama'    => $nama,
            'email'   => $email,
            'subject' => $subject,
            'pesan'   => $pesan,
            'gambar'  => $gambar,
            'created_at' => date('Y-m-d H:i:s')
        ]);

        session()->setFlashdata('success', 'Pesan berhasil dikirim!');
        return redirect()->to(base_url('kontak'));
    }

    public function kontak()
{
    $kontakModel = new \App\Models\KontakModel(); // sesuaikan nama modelmu
    $data['testimoni'] = $kontakModel->where('status', 1)->findAll(); // atau query sesuai kebutuhan
    return view('kontak', $data);
}

}
