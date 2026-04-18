<?php

namespace App\Models;

use CodeIgniter\Model;

class ModelPesan extends Model
{
    protected $table = 'tbl_kontak'; // Nama tabel di database
    protected $primaryKey = 'id'; // Primary key tabel

    protected $allowedFields = ['nama', 'email', 'subject', 'pesan', 'created_at', 'gambar', 'tanggapan'];

    /**
     * Ambil semua data kontak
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
        return $this->insert($data);
    }

    /**
     * Update data kontak berdasarkan ID
     */
    public function UpdateData($data)
    {
        return $this->update($data['id'], $data);
    }

    /**
     * Hapus data berdasarkan ID kontak
     */
    public function DeleteData($id)
    {
        return $this->delete($id);
    }
}
