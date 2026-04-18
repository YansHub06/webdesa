<?php

namespace App\Models;
use CodeIgniter\Model;

class ModelPenduduk extends Model
{
    protected $table = 'tbl_penduduk';
    protected $primaryKey = 'id';
    protected $allowedFields = ['nama_dusun', 'kepala_dusun', 'laki_laki', 'perempuan', 'jumlah_penduduk'];

    /**
     * Ambil semua data penduduk
     */
    public function AllData()
    {
        return $this->findAll();
    }
}
