<?php

namespace App\Models;

use CodeIgniter\Model;

class AntrianFarmasiModel extends Model
{
    protected $db;

    public function __construct()
    {
        parent::__construct();
        $this->db = \Config\Database::connect();
    }

    private function getBaseQuery($isRacikan)
    {
        $racikanLogic = $isRacikan 
            ? "AND EXISTS (SELECT 1 FROM resep_dokter_racikan WHERE resep_dokter_racikan.no_resep = resep_obat.no_resep)" 
            : "AND NOT EXISTS (SELECT 1 FROM resep_dokter_racikan WHERE resep_dokter_racikan.no_resep = resep_obat.no_resep)";

        // UPDATE QUERY:
        // 1. Menambahkan dokter.nm_dokter di SELECT
        // 2. Menambahkan JOIN dokter ON ...
        return "
            SELECT 
                reg_periksa.no_rkm_medis, 
                pasien.nm_pasien, 
                poliklinik.nm_poli,
                dokter.nm_dokter, 
                resep_obat.jam_peresepan,
                resep_obat.jam AS jam_validasi
            FROM resep_obat
            INNER JOIN reg_periksa ON resep_obat.no_rawat = reg_periksa.no_rawat
            INNER JOIN pasien ON reg_periksa.no_rkm_medis = pasien.no_rkm_medis
            INNER JOIN poliklinik ON reg_periksa.kd_poli = poliklinik.kd_poli
            INNER JOIN dokter ON resep_obat.kd_dokter = dokter.kd_dokter 
            WHERE 
                resep_obat.tgl_peresepan = CURDATE()
                AND resep_obat.status = 'ralan'
                $racikanLogic
                AND reg_periksa.kd_poli NOT IN ('IGDK', 'IGDk', 'PUGDM', 'HDL') 
            GROUP BY resep_obat.no_rawat
            ORDER BY resep_obat.jam_peresepan DESC
        ";
    }

    public function getAntrianRacikan()
    {
        return $this->db->query($this->getBaseQuery(true))->getResultArray();
    }

    public function getAntrianNonRacikan()
    {
        return $this->db->query($this->getBaseQuery(false))->getResultArray();
    }
}