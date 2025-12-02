<?php

namespace App\Models;

use CodeIgniter\Model;

class WaktuTungguModel extends Model
{
    protected $db;

    public function __construct()
    {
        $this->db = \Config\Database::connect();
    }

    public function getLaporan($tgl_awal, $tgl_akhir, $nm_poli = null, $nm_dokter = null)
    {
        // Query Dasar
        $sql = "
        SELECT 
            rp.no_rawat, rp.no_rkm_medis, p.nm_pasien, pl.nm_poli, d.nm_dokter,
            rp.tgl_registrasi, rp.jam_reg,
            (SELECT MIN(jam_rawat) FROM pemeriksaan_ralan pr WHERE pr.no_rawat = rp.no_rawat) as jam_perawat,
            IFNULL(ro.jam_peresepan, (SELECT MAX(jam_rawat) FROM pemeriksaan_ralan pr2 WHERE pr2.no_rawat = rp.no_rawat)) as jam_dokter,
            ro.jam_peresepan as jam_resep_masuk,
            ro.jam as jam_penyerahan_obat,
            TIMESTAMPDIFF(MINUTE, CONCAT(rp.tgl_registrasi,' ',rp.jam_reg), CONCAT(rp.tgl_registrasi,' ', IFNULL(ro.jam_peresepan, '23:59:00'))) as tunggu_dokter,
            TIMESTAMPDIFF(MINUTE, CONCAT(ro.tgl_peresepan,' ',ro.jam_peresepan), CONCAT(ro.tgl_perawatan,' ',ro.jam)) as tunggu_farmasi
        FROM reg_periksa rp
        JOIN pasien p ON rp.no_rkm_medis = p.no_rkm_medis
        JOIN poliklinik pl ON rp.kd_poli = pl.kd_poli
        JOIN dokter d ON rp.kd_dokter = d.kd_dokter
        LEFT JOIN resep_obat ro ON rp.no_rawat = ro.no_rawat
        
        WHERE rp.tgl_registrasi BETWEEN ? AND ?
        AND rp.status_lanjut = 'Ralan'
        AND rp.stts != 'Batal' ";

        // Binding Parameter Awal
        $params = [$tgl_awal, $tgl_akhir];

        // Tambahan Filter Poli
        if (!empty($nm_poli)) {
            $sql .= " AND pl.nm_poli LIKE ? ";
            $params[] = "%$nm_poli%";
        }

        // Tambahan Filter Dokter
        if (!empty($nm_dokter)) {
            $sql .= " AND d.nm_dokter LIKE ? ";
            $params[] = "%$nm_dokter%";
        }

        $sql .= " ORDER BY rp.tgl_registrasi DESC, rp.jam_reg DESC";

        return $this->db->query($sql, $params)->getResultArray();
    }
}