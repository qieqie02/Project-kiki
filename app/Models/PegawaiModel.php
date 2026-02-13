<?php

namespace App\Models;

use CodeIgniter\Model;

class PegawaiModel extends Model
{
    protected $table      = 'pegawai_jasa';
    // PERBAIKAN: Ubah dari 'id' ke 'nomor_rekening'
    protected $primaryKey = 'nomor_rekening'; 

    protected $allowedFields = [
        'nomor_rekening', 'nama_pegawai', 'email', 
        'nama_bank', 'golongan_status', 'kategori_staf'
    ];

    // Beritahu model bahwa Primary Key bukan tipe angka (Integer) melainkan String
    protected $useAutoIncrement = false;
    protected $returnType       = 'array';
}