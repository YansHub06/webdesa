<?php

namespace App\Controllers;

use App\Models\ModelGaleri;

class GaleriAdmin extends BaseController
{
    protected $ModelGaleri;

    public function __construct()
    {
        $this->ModelGaleri = new ModelGaleri();
    }

    public function index()
    {
        $data = [
            'judul' => 'Galeri Admin',
            'page'  => 'galeri/v_index',
            'galeri' => $this->ModelGaleri->AllData(), 
        ];
        return view('v_back_end', $data);
    }

    public function Input()
    {
        $data = [
            'judul' => 'Input Galeri',
            'page'  => 'galeri/v_input',
        ];
        return view('v_back_end', $data);
    }

    public function simpan()
    {
        $validation = \Config\Services::validation();
        $validation->setRules([
            'judul'     => 'required',
            'deskripsi' => 'required',
            'gambar'    => 'uploaded[gambar]|is_image[gambar]|max_size[gambar,1024]|ext_in[gambar,jpg,jpeg,png]'
        ]);

        if (!$validation->withRequest($this->request)->run()) {
            return redirect()->back()->with('error', implode('<br>', $validation->getErrors()));
        }

        // Ambil data dari form
        $judul = $this->request->getPost('judul');
        $deskripsi = $this->request->getPost('deskripsi'); // fix: sebelumnya tertulis 'galeri'
        $gambar = $this->request->getFile('gambar');

        if ($gambar->isValid() && !$gambar->hasMoved()) {
            $newName = $gambar->getRandomName();
            $gambar->move('uploads/galeri/', $newName);
        } else {
            return redirect()->back()->with('error', 'Gagal mengunggah gambar.');
        }

        $data = [
            'judul'     => $judul,
            'deskripsi' => $deskripsi,
            'gambar'    => $newName,
        ];

        $this->ModelGaleri->insert($data);

        return redirect()->to(base_url('GaleriAdmin'))->with('success', 'Data berhasil disimpan.');
    }

    public function edit($id_galeri)
    {
        $galeri = $this->ModelGaleri->find($id_galeri);

        if (!$galeri) {
            return redirect()->to(base_url('GaleriAdmin'))->with('error', 'Data tidak ditemukan.');
        }

        $data = [
            'judul'  => 'Edit Galeri',
            'page'   => 'galeri/v_edit',
            'galeri' => $galeri,
        ];
        return view('v_back_end', $data);
    }

    public function update($id_galeri)
    {
        $galeri = $this->ModelGaleri->find($id_galeri);

        if (!$galeri) {
            return redirect()->to(base_url('GaleriAdmin'))->with('error', 'Data tidak ditemukan.');
        }

        $validation = \Config\Services::validation();
        $validation->setRules([
            'judul'     => 'required',
            'deskripsi' => 'required',
            'gambar'    => 'max_size[gambar,1024]|is_image[gambar]|ext_in[gambar,jpg,jpeg,png]'
        ]);

        if (!$validation->withRequest($this->request)->run()) {
            return redirect()->back()->with('error', implode('<br>', $validation->getErrors()));
        }

        $judul     = $this->request->getPost('judul');
        $deskripsi = $this->request->getPost('deskripsi');
        $gambar    = $this->request->getFile('gambar');

        $dataUpdate = [
            'judul'     => $judul,
            'deskripsi' => $deskripsi,
        ];

        // Jika user upload gambar baru
        if ($gambar->isValid() && !$gambar->hasMoved()) {
            // Hapus gambar lama
            $oldPath = 'uploads/galeri/' . $galeri['gambar'];
            if (file_exists($oldPath)) {
                unlink($oldPath);
            }

            // Upload gambar baru
            $newName = $gambar->getRandomName();
            $gambar->move('uploads/galeri/', $newName);
            $dataUpdate['gambar'] = $newName;
        }

        $this->ModelGaleri->update($id_galeri, $dataUpdate);

        return redirect()->to(base_url('GaleriAdmin'))->with('success', 'Data berhasil diperbarui.');
    }

    public function delete($id_galeri)
    {
        $galeri = $this->ModelGaleri->find($id_galeri);

        if (!$galeri) {
            return redirect()->to(base_url('GaleriAdmin'))->with('error', 'Data tidak ditemukan.');
        }

        // Hapus gambar dari folder
        $gambarPath = 'uploads/galeri/' . $galeri['gambar'];
        if (file_exists($gambarPath)) {
            unlink($gambarPath);
        }

        $this->ModelGaleri->delete($id_galeri);

        return redirect()->to(base_url('GaleriAdmin'))->with('success', 'Data berhasil dihapus.');
    }
}
