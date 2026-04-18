<?php

namespace App\Models;

use CodeIgniter\Model;

class ModelAdmin extends Model
{
  
    protected $tableStruktur = 'tbl_struktur';
    
    protected $tableBerita = 'tbl_berita';

    protected $tablePenduduk = 'tbl_penduduk';

    protected $tableGaleri = 'tbl_galeri';
 
    public function getStrukturCount()
    {
        return $this->db->table($this->tableStruktur)->countAllResults(); 
    }

    public function getBeritaCount()
    {
        return $this->db->table($this->tableBerita)->countAllResults(); 
    }

    public function getPendudukCount()
    {
        return $this->db->table($this->tablePenduduk)->countAllResults(); 
    }

    public function getGaleriCount()
    {
        return $this->db->table($this->tableGaleri)->countAllResults(); 
    }
}
