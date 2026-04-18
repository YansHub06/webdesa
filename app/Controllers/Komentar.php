<?php

namespace App\Controllers;

use App\Models\ModelKomentar;

class Komentar extends BaseController
{
    protected $komentarModel;

    public function __construct()
    {
        $this->komentarModel = new ModelKomentar();
    }

    public function simpan()
    {
        $data = [
            'id_berita'    => $this->request->getPost('id_berita'),
            'parent_id'    => $this->request->getPost('parent_id') ?: null,
            'nama'         => $this->request->getPost('nama'),
            'isi_komentar' => $this->request->getPost('isi_komentar'),
            'created_at'   => date('Y-m-d H:i:s')
        ];

        // Simpan nama ke session agar bisa edit/hapus sendiri
        session()->set('nama_pengguna', $data['nama']);

        $this->komentarModel->save($data);
        return redirect()->back()->with('success', 'Komentar berhasil ditambahkan.');
    }

    public function update()
    {
        $id = $this->request->getPost('id_komentar');
        $isi = $this->request->getPost('isi_komentar');

        // Cek komentar lama
        $komentar = $this->komentarModel->find($id);
        if (!$komentar) {
            return redirect()->back()->with('error', 'Komentar tidak ditemukan.');
        }

        // Validasi apakah yang mengedit adalah pemilik komentar
        if (session()->get('nama_pengguna') !== $komentar['nama']) {
            return redirect()->back()->with('error', 'Anda tidak diizinkan mengedit komentar ini.');
        }

        $this->komentarModel->update($id, ['isi_komentar' => $isi]);
        return redirect()->back()->with('success', 'Komentar berhasil diperbarui.');
    }

    public function delete($id)
    {
        $komentar = $this->komentarModel->find($id);
        if (!$komentar) {
            return redirect()->back()->with('error', 'Komentar tidak ditemukan.');
        }

        if (session()->get('nama_pengguna') !== $komentar['nama']) {
            return redirect()->back()->with('error', 'Anda tidak diizinkan menghapus komentar ini.');
        }

        $this->komentarModel->delete($id);
        return redirect()->back()->with('success', 'Komentar berhasil dihapus.');
    }
}
