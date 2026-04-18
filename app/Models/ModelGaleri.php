<?php

namespace App\Models;

use CodeIgniter\Model;

class ModelGaleri extends Model
{
    protected $table = 'tbl_galeri'; // Nama tabel di database
    protected $primaryKey = 'id_galeri'; // Primary key tabel
    protected $allowedFields = ['judul', 'deskripsi', 'gambar'];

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
     * Update data galeri berdasarkan ID
     */
    public function UpdateData($data)
    {
        return $this->update($data['id_galeri'], $data);
    }

    /**
     * Hapus data berdasarkan ID galeri
     */
    public function DeleteData($id_galeri)
    {
        return $this->delete($id_geleri);
    }
}
