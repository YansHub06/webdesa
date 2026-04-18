<?php

namespace App\Models;

use CodeIgniter\Model;

class ModelKontak extends Model
{
    protected $table = 'tbl_kontak';
    protected $primaryKey = 'id';
    protected $allowedFields = ['nama', 'email', 'subject', 'pesan', 'gambar'];
}
