<?php

namespace App\Controllers;

use App\Models\ModelPesan;

class Pesan extends BaseController
{
    public function __construct()
    {
        $this->ModelPesan = new ModelPesan();
    }

    public function index()
    {
        $data = [
            'judul' => 'Pesan Pengguna',
            'page' => 'pesan/v_index',
            'pesan' => $this->ModelPesan->AllData(),
        ];
        return view('v_back_end', $data);
    }

    public function show($id)
    {
        $pesan = $this->ModelPesan->find($id);

        if (!$pesan) {
            return redirect()->to(base_url('Pesan'))->with('error', 'Pesan tidak ditemukan.');
        }

        $data = [
            'judul' => 'Detail Pesan',
            'page' => 'pesan/v_detail',
            'pesan' => $pesan,
        ];
        return view('v_back_end', $data);
    }

    public function delete($id)
    {
        $pesan = $this->ModelPesan->find($id);

        if (!$pesan) {
            return redirect()->to(base_url('Pesan'))->with('error', 'Pesan tidak ditemukan.');
        }

        // Hapus gambar jika ada
        if (!empty($pesan['gambar'])) {
            $gambarPath = 'uploads/pesan/' . $pesan['gambar'];
            if (file_exists($gambarPath) && is_file($gambarPath)) {
                unlink($gambarPath);
            }
        }

        // Hapus data dari database
        $this->ModelPesan->delete($id);

        return redirect()->to(base_url('Pesan'))->with('success', 'Pesan berhasil dihapus.');
    }

    // ✅ Tampilkan form tanggapan
    public function reply($id)
    {
        $pesan = $this->ModelPesan->find($id);

        if (!$pesan) {
            return redirect()->to(base_url('Pesan'))->with('error', 'Pesan tidak ditemukan.');
        }

        $data = [
            'judul' => 'Tanggapi Pesan',
            'page' => 'pesan/v_reply',
            'pesan' => $pesan,
        ];
        return view('v_back_end', $data);
    }

    // ✅ Simpan tanggapan
    public function updateReply($id)
{
    $pesan = $this->ModelPesan->find($id);

    if (!$pesan) {
        return redirect()->to(base_url('Pesan'))->with('error', 'Pesan tidak ditemukan.');
    }

    $tanggapan = $this->request->getPost('tanggapan');

    // Validasi: Tidak boleh kosong
    if (!$tanggapan) {
        return redirect()->back()->with('error', 'Tanggapan tidak boleh kosong.');
    }

    // Validasi: Tidak sama dengan yang lama
    if (trim($pesan['tanggapan'] ?? '') === trim($tanggapan)) {
        return redirect()->back()->with('error', 'Tanggapan tidak berubah.');
    }

    $this->ModelPesan->update($id, ['tanggapan' => $tanggapan]);

    return redirect()->to(base_url('Pesan'))->with('success', 'Tanggapan berhasil dikirim.');
    }

}
