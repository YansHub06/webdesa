<?php

namespace App\Models;

use CodeIgniter\Model;

class ModelStruktur extends Model
{
    protected $table = 'tbl_struktur'; // Nama tabel di database
    protected $primaryKey = 'id_struktur'; // Primary key tabel

    protected $allowedFields = ['nama', 'jabatan', 'gambar', 'created_at', 'updated_at'];

    /**
     * Ambil semua data struktur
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
     * Update data struktur berdasarkan ID
     */
    public function UpdateData($data)
    {
        return $this->update($data['id_struktur'], $data);
    }

    /**
     * Hapus data berdasarkan ID struktur
     */
    public function DeleteData($id_struktur)
    {
        return $this->delete($id_struktur);
    }
}
