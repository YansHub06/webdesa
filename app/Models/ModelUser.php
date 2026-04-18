<?php

namespace App\Models;

use CodeIgniter\Model;

class ModelUser extends Model
{
    // Tentukan tabel yang digunakan
    protected $table = 'tbl_user';

    // Tentukan primary key
    protected $primaryKey = 'id_user';

    // Tentukan kolom yang dapat diubah
    protected $allowedFields = ['username', 'password', 'nama', 'gambar'];

    /**
     * Menampilkan semua data dari tabel tbl_user
     * 
     * @return array
     */
    public function AllData()
    {
        return $this->findAll();  // Menggunakan metode `findAll()` untuk mengambil semua data
    }

    /**
     * Menyimpan data pengguna baru
     * 
     * @param array $data
     * @return void
     */
    public function InsertData($data)
    {
        $this->insert($data);  // Menggunakan metode `insert()` untuk menambahkan data
    }

    /**
     * Mengupdate data pengguna
     * 
     * @param array $data
     * @return void
     */
    public function UpdateData($data)
    {
        $this->update($data['id_user'], $data);  // Menggunakan metode `update()` dengan ID pengguna dan data yang diupdate
    }

    /**
     * Menghapus data pengguna
     * 
     * @param int $id_user
     * @return void
     */
    public function DeleteData($id_user)
    {
        $this->delete($id_user);  // Menggunakan metode `delete()` dengan ID pengguna yang akan dihapus
    }
}
