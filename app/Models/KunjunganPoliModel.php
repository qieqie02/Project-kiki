<?php

namespace App\Models;

use CodeIgniter\Model;

class KunjunganPoliModel extends Model
{
    protected $db;

    public function __construct()
    {
        $this->db = \Config\Database::connect();
    }

    public function getLaporanRajal($tgl_awal, $tgl_akhir)
    {
        // RAWAT JALAN
        // Logika Status:
        // 1. Jika Poli IGDK: Hitung SEMUA status (kecuali Batal)
        // 2. Jika Poli Lain: Hanya hitung stts = 'Sudah'
        
           $sql = "SELECT pl.nm_poli, COUNT(rp.no_rawat) as jumlah
                FROM reg_periksa rp
                JOIN poliklinik pl ON rp.kd_poli = pl.kd_poli
                JOIN pasien p ON rp.no_rkm_medis = p.no_rkm_medis
                WHERE rp.tgl_registrasi BETWEEN ? AND ?
                AND rp.stts != 'Batal'

                AND (
                    -- 1. IGDK & PYAN (Hitung Semua Status Asal Tidak Batal)
                    (pl.kd_poli IN ('IGDK', 'PYAN', 'AMBUL') OR pl.nm_poli LIKE '%IGD%')
                    
                    OR 
                    
                    -- 2. PUJI (Hitung Sudah/Belum, TAPI Wajib Sudah Bayar/Validasi)
                    (
                        pl.kd_poli = 'PUJI' 
                        AND rp.status_bayar != 'Belum Bayar' 
                    )

                    OR 
                    
                    -- 3. Poli Lain (Default: Hanya hitung stts Sudah)
                    (
                        pl.kd_poli NOT IN ('IGDK', 'PYAN', 'PUJI') 
                        AND pl.nm_poli NOT LIKE '%IGD%' 
                        AND rp.stts = 'Sudah'
                    )
                )
                
                -- Filter Khusus PUGDM (Jangan hitung Bayi)
                AND NOT (
                    (pl.kd_poli = 'PUGDM' OR pl.nm_poli LIKE '%PUGDM%') 
                    AND (p.nm_pasien LIKE 'BY %' OR p.nm_pasien LIKE 'NY %' OR p.nm_pasien LIKE '% BAYI %')
                )

                GROUP BY pl.nm_poli
                ORDER BY nm_poli ASC";

        return $this->db->query($sql, [$tgl_awal, $tgl_akhir])->getResultArray();
    }

    public function getLaporanRanap($tgl_awal, $tgl_akhir)
    {
        // RAWAT INAP
        // Dihitung berdasarkan pasien yang masuk kamar (kamar_inap)
        // Group by Bangsal
        
        $sql = "SELECT b.nm_bangsal, COUNT(DISTINCT ki.no_rawat) as jumlah
                FROM kamar_inap ki
                JOIN kamar k ON ki.kd_kamar = k.kd_kamar
                JOIN bangsal b ON k.kd_bangsal = b.kd_bangsal
                WHERE ki.tgl_masuk BETWEEN ? AND ?
                AND ki.stts_pulang != 'Batal'
                GROUP BY b.nm_bangsal
                ORDER BY nm_bangsal ASC";

        return $this->db->query($sql, [$tgl_awal, $tgl_akhir])->getResultArray();
    }
}