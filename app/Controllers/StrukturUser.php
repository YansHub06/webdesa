<?php

namespace App\Controllers;

use App\Models\ModelStruktur;

class StrukturUser extends BaseController
{
    protected $ModelStruktur;

    public function __construct()
    {
        $this->ModelStruktur = new ModelStruktur();
    }

    public function index()
    {
        $data = [
            'judul' => 'StrukturUser',
            'page' => 'admin/v_index',
            'struktur' => $this->ModelStruktur->AllData(),
        ];
        return view('v_back_end', $data);
    }

    public function Input()
    {
        $data = [
            'judul' => 'Input Struktur',
            'page' => 'admin/v_input',
        ];
        return view('v_back_end', $data);
    }

    public function simpan()
    {
        $validation = \Config\Services::validation();
        $validation->setRules([
            'nama' => 'required',
            'jabatan' => 'required',
            'gambar' => 'uploaded[gambar]|is_image[gambar]|max_size[gambar,1024]|ext_in[gambar,jpg,jpeg,png]'
        ]);

        if (!$validation->withRequest($this->request)->run()) {
            return redirect()->back()->with('error', implode('<br>', $validation->getErrors()));
        }

        // Ambil data dari form
        $nama = $this->request->getPost('nama');
        $jabatan = $this->request->getPost('jabatan');
        $gambar = $this->request->getFile('gambar');

        // Proses gambar jika valid
        if ($gambar->isValid() && !$gambar->hasMoved()) {
            $newName = $gambar->getRandomName();
            $gambar->move('uploads/struktur/', $newName);
        } else {
            return redirect()->back()->with('error', 'Gagal mengunggah gambar.');
        }

        // Simpan data ke database
        $data = [
            'nama' => $nama,
            'jabatan' => $jabatan,
            'gambar' => $newName,
            'created_at' => date('Y-m-d H:i:s'),
            'updated_at' => date('Y-m-d H:i:s'),
        ];

        $this->ModelStruktur->insert($data); // <-- Pastikan ModelBerita terhubung

        return redirect()->to(base_url('StrukturUser'))->with('success', 'Data berhasil disimpan.');
    }

    public function edit($id_struktur)
{
    $struktur = $this->ModelStruktur->find($id_struktur);

    if (!$struktur) {
        return redirect()->to(base_url('StrukturUser'))->with('error', 'Data tidak ditemukan.');
    }

    $data = [
        'judul' => 'Edit Struktur',
        'page' => 'admin/v_edit',
        'struktur' => $struktur,
    ];
    return view('v_back_end', $data);
}

public function update($id_struktur)
{
    $struktur = $this->ModelStruktur->find($id_struktur);

    if (!$struktur) {
        return redirect()->to(base_url('StrukturUser'))->with('error', 'Data tidak ditemukan.');
    }

    $validation = \Config\Services::validation();
    $validation->setRules([
        'nama' => 'required',
        'jabatan' => 'required',
        'gambar' => 'max_size[gambar,1024]|is_image[gambar]|ext_in[gambar,jpg,jpeg,png]'
    ]);

    if (!$validation->withRequest($this->request)->run()) {
        return redirect()->back()->with('error', implode('<br>', $validation->getErrors()));
    }

    // Ambil data dari form
    $nama = $this->request->getPost('nama');
    $jabatan = $this->request->getPost('jabatan');
    $gambar = $this->request->getFile('gambar');

    $dataUpdate = [
        'nama' => $nama,
        'jabatan' => $jabatan,
        'gambar' => 'max_size[gambar,1024]|is_image[gambar]|ext_in[gambar,jpg,jpeg,png]',
    ];

    // Jika user upload gambar baru
    if ($gambar->isValid() && !$gambar->hasMoved()) {
        // Hapus gambar lama
        $gambarPath = 'uploads/struktur/' . $struktur['gambar'];
        if (file_exists($gambarPath) && is_file($gambarPath)) {
            unlink($gambarPath);
        }

        // Simpan gambar baru
        $newName = $gambar->getRandomName();
        $gambar->move('uploads/struktur/', $newName);
        $dataUpdate['gambar'] = $newName;
    }

    // Update data ke database
    $this->ModelStruktur->update($id_struktur, $dataUpdate);

    return redirect()->to(base_url('StrukturUser'))->with('success', 'Data berhasil diperbarui.');
}


    public function delete($id_struktur)
{
    // Ambil data struktur berdasarkan ID
    $struktur = $this->ModelStruktur->find($id_struktur);

    if (!$struktur) {
        return redirect()->to(base_url('StrukturUser'))->with('error', 'Data tidak ditemukan.');
    }

    // Hapus data dari database
    $this->ModelStruktur->delete($id_struktur);

    return redirect()->to(base_url('StrukturUser'))->with('success', 'Data berhasil dihapus.');
}

}
