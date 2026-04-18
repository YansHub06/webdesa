<?php

namespace App\Models;

use CodeIgniter\Model;

class ModelAuth extends Model
{
    // Tentukan nama tabel dan primary key
    protected $table = 'tbl_user';
    protected $primaryKey = 'id_user';
    protected $allowedFields = ['username', 'password', 'nama', 'gambar'];

    // Ambil user berdasarkan username
    public function getUserByUsername($username)
    {
        return $this->where('username', $username)->first();
    }
}
