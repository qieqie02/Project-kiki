<?php

namespace App\Models;

use CodeIgniter\Model;

class KamarModel extends Model
{
    protected $table      = 'kamar';
    protected $primaryKey = 'kd_kamar';

    public function getRekapKetersediaan()
    {
        return $this->db->query("
            SELECT 
                CASE k.kd_bangsal
                    WHEN 'AGK' THEN 'ANGGREK'
                    WHEN 'AGR' THEN 'ANGGUR'
                    WHEN 'ANY' THEN 'ANYELIR'
                    WHEN 'APL' THEN 'APEL'
                    WHEN 'DLM' THEN 'DELIMA'
                    WHEN 'DK'  THEN 'DUKU'
                    WHEN 'FLB' THEN 'FLAMBOYAN'
                    WHEN 'HCU' THEN 'HCU'
                    WHEN 'ICU V' THEN 'ICU'
                    WHEN 'IGD' THEN 'INTERMEDIET/TRANSIT'
                    WHEN 'IGM' THEN 'IGD MATERN'
                    WHEN 'MGS' THEN 'MANGGIS'
                    WHEN 'MRK' THEN 'MARKISA'
                    WHEN 'NICU' THEN 'NICU'
                    WHEN 'PICU' THEN 'PICU'
                    WHEN 'SLK' THEN 'SALAK'
                    WHEN 'VK'  THEN 'VK BERSALIN'
                    ELSE k.kd_bangsal 
                END AS nama_bangsal,
                k.kelas,
                COUNT(DISTINCT k.kd_kamar) as total_kapasitas,
                COUNT(DISTINCT ki.kd_kamar) as bed_terisi,
                COUNT(ki.no_rawat) as total_pasien /* NAMA ALIAS HARUS INI */
            FROM kamar k
            LEFT JOIN kamar_inap ki ON k.kd_kamar = ki.kd_kamar 
                AND (ki.tgl_keluar IS NULL OR ki.tgl_keluar = '0000-00-00') 
                AND ki.stts_pulang = '-'
            WHERE k.statusdata = '1'
            GROUP BY nama_bangsal, k.kelas
            ORDER BY nama_bangsal ASC, k.kelas ASC
        ")->getResultArray();
    }
}