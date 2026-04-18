<?php

namespace App\Models;

use CodeIgniter\Model;

class ModelBerita extends Model
{
    protected $table = 'tbl_berita'; // Nama tabel di database
    protected $primaryKey = 'id_berita'; // Primary key tabel

    protected $allowedFields = ['judul_berita', 'konten', 'gambar_berita'];

    /**
     * Ambil semua data berita
     */
    public function AllData()
    {
        return $this->findAll(); // Menggunakan fungsi bawaan CI4
    }

    /**
     * Simpan data baru ke database
     */
    public function InsertData($data)
    {
        return $this->insert($data); // Lebih sesuai dengan CI4
    }

    /**
     * Update data berita berdasarkan ID
     */
    public function UpdateData($data)
    {
        return $this->update($data['id_berita'], $data);
    }

    /**
     * Hapus data berdasarkan ID berita
     */
    public function DeleteData($id_berita)
    {
        return $this->delete($id_berita);
    }
}
