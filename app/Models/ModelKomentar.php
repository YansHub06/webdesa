<?php

namespace App\Models;

use CodeIgniter\Model;

class ModelKomentar extends Model
{
    protected $table      = 'tbl_komentar';
    protected $primaryKey = 'id_komentar';
    protected $allowedFields = ['id_berita', 'parent_id', 'nama', 'isi_komentar', 'created_at'];
    public $timestamps = false;
}
