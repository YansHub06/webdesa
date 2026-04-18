<?php

namespace App\Models;

use CodeIgniter\Model;

class ModelDusun extends Model
{
    protected $table = 'tbl_penduduk'; // Nama tabel harus sesuai di database
    protected $primaryKey = 'id';
    protected $allowedFields = ['nama_dusun', 'kepala_dusun', 'laki_laki', 'perempuan', 'jumlah_penduduk'];
}
