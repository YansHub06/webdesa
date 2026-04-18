<?php

namespace App\Controllers;

use App\Models\ModelBerita;

class Berita extends BaseController
{
    protected $ModelBerita;

    public function __construct()
    {
        $this->ModelBerita = new ModelBerita();
    }

    public function index()
    {
        $data = [
            'judul' => 'Berita',
            'page' => 'berita/v_index',
            'berita' => $this->ModelBerita->AllData(),
        ];
        return view('v_back_end', $data);
    }

    public function Input()
    {
        $data = [
            'judul' => 'Input Berita',
            'page' => 'berita/v_input',
        ];
        return view('v_back_end', $data);
    }

    public function simpan()
{
    // Validasi input teks
    $validation = \Config\Services::validation();
    $validation->setRules([
        'judul_berita' => 'required',
        'konten'       => 'required',
    ]);

    if (!$validation->withRequest($this->request)->run()) {
        return redirect()->back()->withInput()->with('error', implode('<br>', $validation->getErrors()));
    }

    // Ambil input teks
    $judul  = $this->request->getPost('judul_berita');
    $konten = $this->request->getPost('konten');

    // Ambil file upload
    $gambarFiles = $this->request->getFiles()['gambar_berita'];
    $gambarPaths = [];

    // Validasi & simpan tiap file
    foreach ($gambarFiles as $index => $gambar) {
        if ($gambar->isValid() && !$gambar->hasMoved()) {

            // Validasi manual per file
            if (!in_array($gambar->getClientExtension(), ['jpg', 'jpeg', 'png'])) {
                return redirect()->back()->withInput()->with('error', 'File gambar tidak valid di urutan ke-' . ($index + 1));
            }

            if ($gambar->getSize() > 1024 * 1024) { // 1MB
                return redirect()->back()->withInput()->with('error', 'Ukuran gambar terlalu besar di urutan ke-' . ($index + 1));
            }

            $newName = $gambar->getRandomName();
            $gambar->move('uploads/berita/', $newName);
            $gambarPaths[] = $newName;
        }
    }

    if (empty($gambarPaths)) {
        return redirect()->back()->withInput()->with('error', 'Minimal satu gambar harus diunggah.');
    }

    // Simpan ke database
    $data = [
        'judul_berita'  => $judul,
        'konten'        => $konten,
        'gambar_berita' => json_encode($gambarPaths),
    ];

    $this->ModelBerita->insert($data);

    return redirect()->to(base_url('Berita'))->with('success', 'Data berhasil disimpan.');
}

    public function update($id_berita)
    {
        $berita = $this->ModelBerita->find($id_berita);

        if (!$berita) {
            return redirect()->to(base_url('Berita'))->with('error', 'Data tidak ditemukan.');
        }

        $validation = \Config\Services::validation();
        $validation->setRules([
            'judul_berita' => 'required',
            'konten'       => 'required',
            // Tambahkan validasi gambar jika perlu
        ]);

        if (!$validation->withRequest($this->request)->run()) {
            return redirect()->back()->with('error', implode('<br>', $validation->getErrors()));
        }

        $judul = $this->request->getPost('judul_berita');
        $konten = $this->request->getPost('konten');

        // Ambil gambar lama yang sudah tersimpan (array)
        $oldImages = json_decode($berita['gambar_berita'], true);
        if (!is_array($oldImages)) {
            $oldImages = [];
        }

        // Ambil input gambar lama yang mau dihapus (array)
        $hapusGambar = $this->request->getPost('hapus_gambar');
        if (!is_array($hapusGambar)) {
            $hapusGambar = [];
        }

        // Hapus gambar lama yang dipilih
        foreach ($hapusGambar as $hapus) {
            if (in_array($hapus, $oldImages)) {
                $filePath = 'uploads/berita/' . $hapus;
                if (file_exists($filePath)) {
                    unlink($filePath);
                }
                $key = array_search($hapus, $oldImages);
                if ($key !== false) {
                    unset($oldImages[$key]);
                }
            }
        }

        // Ambil file gambar baru (bisa banyak)
        $gambarFiles = $this->request->getFiles()['gambar_berita'] ?? [];

        // Simpan file gambar baru dan tambah ke array gambar lama
        foreach ($gambarFiles as $gambar) {
            if ($gambar->isValid() && !$gambar->hasMoved()) {
                $newName = $gambar->getRandomName();
                $gambar->move('uploads/berita/', $newName);
                $oldImages[] = $newName;
            }
        }

        // Reset indeks array agar rapi saat encode JSON
        $oldImages = array_values($oldImages);

        $dataUpdate = [
            'judul_berita'  => $judul,
            'konten'        => $konten,
            'gambar_berita' => json_encode($oldImages),
        ];

        $this->ModelBerita->update($id_berita, $dataUpdate);

        return redirect()->to(base_url('Berita'))->with('success', 'Data berhasil diperbarui.');
    }

    public function edit($id_berita)
    {
        $berita = $this->ModelBerita->find($id_berita);

        if (!$berita) {
            return redirect()->to(base_url('Berita'))->with('error', 'Data tidak ditemukan.');
        }

        $data = [
            'judul' => 'Edit Berita',
            'page' => 'berita/v_edit', // Pastikan view ini ada
            'berita' => $berita,
        ];
        return view('v_back_end', $data);
    }


    public function delete($id_berita)
    {
        $berita = $this->ModelBerita->find($id_berita);

        if (!$berita) {
            return redirect()->to(base_url('Berita'))->with('error', 'Data tidak ditemukan.');
        }

        // Hapus file gambar terkait sebelum hapus data (opsional)
        $oldImages = json_decode($berita['gambar_berita'], true);
        if (is_array($oldImages)) {
            foreach ($oldImages as $img) {
                $filePath = 'uploads/berita/' . $img;
                if (file_exists($filePath)) {
                    unlink($filePath);
                }
            }
        }

        $this->ModelBerita->delete($id_berita);

        return redirect()->to(base_url('Berita'))->with('success', 'Data berhasil dihapus.');
    }
}
