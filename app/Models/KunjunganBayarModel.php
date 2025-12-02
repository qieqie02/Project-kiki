<?php

namespace App\Models;

use CodeIgniter\Model;

class KunjunganBayarModel extends Model
{
    protected $db;

    public function __construct()
    {
        $this->db = \Config\Database::connect();
    }

    public function getLaporan($tgl_awal, $tgl_akhir, $jenis_rawat)
    {
        // Base Query: Join reg_periksa ke penjab
        // Filter tanggal berdasarkan tgl_registrasi
        
        $builder = $this->db->table('reg_periksa rp');
        $builder->select('pj.png_jawab as cara_bayar, COUNT(rp.no_rawat) as jumlah');
        $builder->join('penjab pj', 'rp.kd_pj = pj.kd_pj');
        $builder->where("rp.tgl_registrasi BETWEEN '$tgl_awal' AND '$tgl_akhir'");
        $builder->where('rp.stts !=', 'Batal'); // Abaikan yang batal

        // Filter Jenis Rawat (Ralan/Ranap)
        if ($jenis_rawat == 'ralan') {
            $builder->where('rp.status_lanjut', 'Ralan');
        } elseif ($jenis_rawat == 'ranap') {
            $builder->where('rp.status_lanjut', 'Ranap');
        }
        // Jika 'semua', tidak perlu where status_lanjut

        $builder->groupBy('pj.png_jawab');
        $builder->orderBy('jumlah', 'DESC');

        return $builder->get()->getResultArray();
    }
}