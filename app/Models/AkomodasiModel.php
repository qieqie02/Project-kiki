<?php

namespace App\Models;

use CodeIgniter\Model;

class AkomodasiModel extends Model
{
    protected $db;

    public function __construct()
    {
        $this->db = \Config\Database::connect();
    }

    public function getLaporanAkomodasi($tgl_awal, $tgl_akhir)
    {
        $sql = "SELECT 
                    b.nm_bangsal,
                    SUM(CASE WHEN pj.png_jawab LIKE '%BPJS%' THEN ki.ttl_biaya ELSE 0 END) as total_bpjs,
                    SUM(CASE WHEN pj.png_jawab NOT LIKE '%BPJS%' THEN ki.ttl_biaya ELSE 0 END) as total_non_bpjs,
                    SUM(ki.ttl_biaya) as total_semua
                FROM kamar_inap ki
                INNER JOIN kamar k ON ki.kd_kamar = k.kd_kamar
                INNER JOIN bangsal b ON k.kd_bangsal = b.kd_bangsal
                INNER JOIN reg_periksa rp ON ki.no_rawat = rp.no_rawat
                INNER JOIN penjab pj ON rp.kd_pj = pj.kd_pj
                
                -- PERUBAHAN DI SINI: Filter berdasarkan tgl_keluar
                WHERE ki.tgl_keluar BETWEEN ? AND ?  
                
                GROUP BY b.nm_bangsal
                ORDER BY b.nm_bangsal ASC";

        return $this->db->query($sql, [$tgl_awal, $tgl_akhir])->getResultArray();
    }
}