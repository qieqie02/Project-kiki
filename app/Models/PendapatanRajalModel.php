<?php

namespace App\Models;

use CodeIgniter\Model;

class PendapatanRajalModel extends Model
{
    protected $db;

    public function __construct()
    {
        $this->db = \Config\Database::connect();
    }

    public function getLaporan($tgl_awal, $tgl_akhir)
    {
        // Logika POS Terbaru:
        // 1. IGM Tindakan/Dokter -> Jika kd_poli = 'PUGDM' (atau nama poli mengandung PUGDM)
        // 2. IGD Tindakan/Dokter -> Jika kd_poli = 'IGDK' (atau nama poli mengandung IGDK / IGD)
        // 3. Poli Tindakan/Dokter -> Sisanya
        
        $sql = "
        SELECT POS,
               SUM(CASE WHEN cara_bayar LIKE '%BPJS%' THEN total ELSE 0 END) as bpjs,
               SUM(CASE WHEN cara_bayar NOT LIKE '%BPJS%' THEN total ELSE 0 END) as non_bpjs
        FROM (
            -- 1. BAGIAN JASA DOKTER (tarif_tindakandr)
            SELECT 
                CASE 
                    -- Cek IGM (PUGDM) lebih dulu jika spesifik
                    WHEN pl.kd_poli = 'PUGDM' OR pl.nm_poli LIKE '%PUGDM%' THEN 'IGM Dokter'
                    
                    -- Cek IGD (IGDK atau nama mengandung IGD)
                    WHEN pl.kd_poli = 'IGDK' OR pl.nm_poli LIKE '%IGD%' THEN 'IGD Dokter'
                    
                    -- Sisanya Poli Biasa
                    ELSE 'Poli Dokter'
                END as POS,
                pj.png_jawab as cara_bayar,
                IFNULL(r.tarif_tindakandr, 0) as total
            FROM rawat_jl_drpr r
            JOIN reg_periksa rp ON r.no_rawat = rp.no_rawat
            JOIN poliklinik pl ON rp.kd_poli = pl.kd_poli
            JOIN penjab pj ON rp.kd_pj = pj.kd_pj
            WHERE r.tgl_perawatan BETWEEN ? AND ?
            AND r.tarif_tindakandr > 0

            UNION ALL

            -- 2. BAGIAN TINDAKAN/PETUGAS (tarif_tindakanpr + material + bhp + kso + menejemen)
            SELECT 
                CASE 
                    WHEN pl.kd_poli = 'PUGDM' OR pl.nm_poli LIKE '%PUGDM%' THEN 'IGM Tindakan'
                    WHEN pl.kd_poli = 'IGDK' OR pl.nm_poli LIKE '%IGD%' THEN 'IGD Tindakan'
                    ELSE 'Poli Tindakan'
                END as POS,
                pj.png_jawab as cara_bayar,
                (IFNULL(r.tarif_tindakanpr,0) + IFNULL(r.material,0) + IFNULL(r.bhp,0) + IFNULL(r.kso,0) + IFNULL(r.menejemen,0)) as total
            FROM rawat_jl_drpr r
            JOIN reg_periksa rp ON r.no_rawat = rp.no_rawat
            JOIN poliklinik pl ON rp.kd_poli = pl.kd_poli
            JOIN penjab pj ON rp.kd_pj = pj.kd_pj
            WHERE r.tgl_perawatan BETWEEN ? AND ?
            AND (IFNULL(r.tarif_tindakanpr,0) + IFNULL(r.material,0) + IFNULL(r.bhp,0) + IFNULL(r.kso,0) + IFNULL(r.menejemen,0)) > 0

        ) as gabungan
        GROUP BY POS
        ORDER BY POS ASC
        ";

        return $this->db->query($sql, [$tgl_awal, $tgl_akhir, $tgl_awal, $tgl_akhir])->getResultArray();
    }
}