<?php

namespace App\Models;

use CodeIgniter\Model;

class RekapPendapatanModel extends Model
{
    protected $db;

    public function __construct()
    {
        $this->db = \Config\Database::connect();
    }

    public function getRekapTotal($tgl_awal, $tgl_akhir)
    {
        $tgl1_time = $tgl_awal . ' 00:00:00';
        $tgl2_time = $tgl_akhir . ' 23:59:59';

        // Filter Poli untuk Rajal
        $kd_igd   = 'IGDK';
        $kd_igm   = 'PUGDM';
        $kd_ambul = 'AMBUL';

        $sql = "
        SELECT POS,
               SUM(CASE WHEN cara_bayar LIKE '%BPJS%' THEN total ELSE 0 END) as bpjs,
               SUM(CASE WHEN cara_bayar NOT LIKE '%BPJS%' THEN total ELSE 0 END) as non_bpjs
        FROM (
            
            -- 1. AKOMODASI / KAMAR
            SELECT 'Akomodasi/kamar' as POS, pj.png_jawab as cara_bayar, ki.ttl_biaya as total
            FROM kamar_inap ki
            JOIN reg_periksa rp ON ki.no_rawat = rp.no_rawat
            JOIN penjab pj ON rp.kd_pj = pj.kd_pj
            WHERE ki.tgl_keluar BETWEEN ? AND ?

            UNION ALL

            -- ==============================================================
            -- 2. AMBULANCE (RAJAL + RANAP by KATEGORI)
            -- ==============================================================
            
            -- 2a. Ambulance dari RAJAL (Berdasarkan Poli)
            SELECT 'Ambulance' as POS, pj.png_jawab, 
            (IFNULL(r.tarif_tindakanpr,0) + IFNULL(r.material,0) + IFNULL(r.bhp,0) + IFNULL(r.kso,0) + IFNULL(r.menejemen,0) + IFNULL(r.tarif_tindakandr,0))
            FROM rawat_jl_drpr r
            JOIN reg_periksa rp ON r.no_rawat = rp.no_rawat
            JOIN poliklinik pl ON rp.kd_poli = pl.kd_poli
            JOIN penjab pj ON rp.kd_pj = pj.kd_pj
            WHERE r.tgl_perawatan BETWEEN ? AND ?
            AND (pl.kd_poli = '$kd_ambul' OR pl.nm_poli LIKE '%AMBULANCE%')

            UNION ALL

            -- 2b. Ambulance dari RANAP - DOKTER (Berdasarkan Kategori 'AMBUL')
            SELECT 'Ambulance' as POS, pj.png_jawab, rid.biaya_rawat
            FROM rawat_inap_dr rid 
            JOIN reg_periksa rp ON rid.no_rawat = rp.no_rawat 
            JOIN penjab pj ON rp.kd_pj = pj.kd_pj
            JOIN jns_perawatan_inap jpi ON rid.kd_jenis_prw = jpi.kd_jenis_prw
            JOIN kategori_perawatan kp ON jpi.kd_kategori = kp.kd_kategori
            WHERE rid.tgl_perawatan BETWEEN ? AND ? 
            AND kp.nm_kategori LIKE '%AMBUL%'

            UNION ALL

            -- 2c. Ambulance dari RANAP - PERAWAT (Berdasarkan Kategori 'AMBUL')
            SELECT 'Ambulance' as POS, pj.png_jawab, rip.biaya_rawat
            FROM rawat_inap_pr rip 
            JOIN reg_periksa rp ON rip.no_rawat = rp.no_rawat 
            JOIN penjab pj ON rp.kd_pj = pj.kd_pj
            JOIN jns_perawatan_inap jpi ON rip.kd_jenis_prw = jpi.kd_jenis_prw
            JOIN kategori_perawatan kp ON jpi.kd_kategori = kp.kd_kategori
            WHERE rip.tgl_perawatan BETWEEN ? AND ? 
            AND kp.nm_kategori LIKE '%AMBUL%'

            UNION ALL

            -- 2d. Ambulance dari RANAP - DR & PR (Berdasarkan Kategori 'AMBUL')
            SELECT 'Ambulance' as POS, pj.png_jawab, ridp.biaya_rawat
            FROM rawat_inap_drpr ridp 
            JOIN reg_periksa rp ON ridp.no_rawat = rp.no_rawat 
            JOIN penjab pj ON rp.kd_pj = pj.kd_pj
            JOIN jns_perawatan_inap jpi ON ridp.kd_jenis_prw = jpi.kd_jenis_prw
            JOIN kategori_perawatan kp ON jpi.kd_kategori = kp.kd_kategori
            WHERE ridp.tgl_perawatan BETWEEN ? AND ? 
            AND kp.nm_kategori LIKE '%AMBUL%'

            UNION ALL

            -- 3. APOTIK / OBAT
            SELECT 'Apotik/Obat' as POS, pj.png_jawab, dpo.total
            FROM detail_pemberian_obat dpo
            JOIN reg_periksa rp ON dpo.no_rawat = rp.no_rawat
            JOIN penjab pj ON rp.kd_pj = pj.kd_pj
            WHERE dpo.tgl_perawatan BETWEEN ? AND ?
            
            UNION ALL

            -- 4. BEDAH / OPERASI
            SELECT 'Bedah/Operasi' as POS, pj.png_jawab, 
            (op.biayaoperator1+op.biayaoperator2+op.biayaoperator3+op.biayaasisten_operator1+op.biayaasisten_operator2+op.biayainstrumen+
             op.biayadokter_anak+op.biayaperawaat_resusitas+op.biayadokter_anestesi+op.biayaasisten_anestesi+op.biayabidan+op.biayaperawat_luar+
             op.biayaalat+op.biayasewaok+op.akomodasi+op.bagian_rs+op.biayasarpras)
            FROM operasi op
            JOIN reg_periksa rp ON op.no_rawat = rp.no_rawat
            JOIN penjab pj ON rp.kd_pj = pj.kd_pj
            WHERE op.tgl_operasi BETWEEN ? AND ?

            UNION ALL

            -- 5. LABORATORIUM
            SELECT 'Laboratorium' as POS, pj.png_jawab, pl.biaya
            FROM periksa_lab pl
            JOIN reg_periksa rp ON pl.no_rawat = rp.no_rawat
            JOIN penjab pj ON rp.kd_pj = pj.kd_pj
            WHERE pl.tgl_periksa BETWEEN ? AND ?

            UNION ALL

            -- 6. PENDAFTARAN
            SELECT 'Pendaftaran/Registrasi' as POS, pj.png_jawab, rp.biaya_reg
            FROM reg_periksa rp
            JOIN penjab pj ON rp.kd_pj = pj.kd_pj
            WHERE rp.tgl_registrasi BETWEEN ? AND ?

            UNION ALL

            -- 7. RADIOLOGI
            SELECT 'Radiologi' as POS, pj.png_jawab, pr.biaya
            FROM periksa_radiologi pr
            JOIN reg_periksa rp ON pr.no_rawat = rp.no_rawat
            JOIN penjab pj ON rp.kd_pj = pj.kd_pj
            WHERE pr.tgl_periksa BETWEEN ? AND ?

            UNION ALL

            -- ==============================================================
            -- 8. TINDAKAN RANAP (DIKURANGI KATEGORI AMBULANCE)
            -- ==============================================================
            
            -- 8a. Rawat Inap Dokter
            SELECT 'Tindakan Ranap' as POS, pj.png_jawab, rid.biaya_rawat
            FROM rawat_inap_dr rid 
            JOIN reg_periksa rp ON rid.no_rawat = rp.no_rawat 
            JOIN penjab pj ON rp.kd_pj = pj.kd_pj
            JOIN jns_perawatan_inap jpi ON rid.kd_jenis_prw = jpi.kd_jenis_prw
            JOIN kategori_perawatan kp ON jpi.kd_kategori = kp.kd_kategori
            WHERE rid.tgl_perawatan BETWEEN ? AND ?
            AND kp.nm_kategori NOT LIKE '%AMBUL%' -- Filter OUT Kategori Ambul

            UNION ALL
            
            -- 8b. Rawat Inap Perawat
            SELECT 'Tindakan Ranap' as POS, pj.png_jawab, rip.biaya_rawat
            FROM rawat_inap_pr rip 
            JOIN reg_periksa rp ON rip.no_rawat = rp.no_rawat 
            JOIN penjab pj ON rp.kd_pj = pj.kd_pj
            JOIN jns_perawatan_inap jpi ON rip.kd_jenis_prw = jpi.kd_jenis_prw
            JOIN kategori_perawatan kp ON jpi.kd_kategori = kp.kd_kategori
            WHERE rip.tgl_perawatan BETWEEN ? AND ?
            AND kp.nm_kategori NOT LIKE '%AMBUL%' -- Filter OUT Kategori Ambul

            UNION ALL
            
            -- 8c. Rawat Inap Dokter & Perawat
            SELECT 'Tindakan Ranap' as POS, pj.png_jawab, ridp.biaya_rawat
            FROM rawat_inap_drpr ridp 
            JOIN reg_periksa rp ON ridp.no_rawat = rp.no_rawat 
            JOIN penjab pj ON rp.kd_pj = pj.kd_pj
            JOIN jns_perawatan_inap jpi ON ridp.kd_jenis_prw = jpi.kd_jenis_prw
            JOIN kategori_perawatan kp ON jpi.kd_kategori = kp.kd_kategori
            WHERE ridp.tgl_perawatan BETWEEN ? AND ?
            AND kp.nm_kategori NOT LIKE '%AMBUL%' -- Filter OUT Kategori Ambul

            UNION ALL

            -- ==============================================================
            -- 9. RAJAL (Dipisahkan per Kategori & Komponen Biaya)
            -- ==============================================================
            
            -- 9a. IGD Tindakan (Non-Jasa Dokter)
            SELECT 'IGD Tindakan' as POS, pj.png_jawab, 
            (IFNULL(r.tarif_tindakanpr,0)+IFNULL(r.material,0)+IFNULL(r.bhp,0)+IFNULL(r.kso,0)+IFNULL(r.menejemen,0))
            FROM rawat_jl_drpr r 
            JOIN reg_periksa rp ON r.no_rawat=rp.no_rawat 
            JOIN poliklinik pl ON rp.kd_poli=pl.kd_poli 
            JOIN penjab pj ON rp.kd_pj=pj.kd_pj
            WHERE r.tgl_perawatan BETWEEN ? AND ? 
            AND (pl.kd_poli='$kd_igd' OR pl.nm_poli LIKE '%IGD%')
            AND pl.kd_poli NOT IN ('$kd_ambul', '$kd_igm')
            AND pl.nm_poli NOT LIKE '%AMBULANCE%'

            UNION ALL

            -- 9b. IGD Dokter (Hanya Jasa Dokter)
            SELECT 'IGD Dokter' as POS, pj.png_jawab, IFNULL(r.tarif_tindakandr,0)
            FROM rawat_jl_drpr r 
            JOIN reg_periksa rp ON r.no_rawat=rp.no_rawat 
            JOIN poliklinik pl ON rp.kd_poli=pl.kd_poli 
            JOIN penjab pj ON rp.kd_pj=pj.kd_pj
            WHERE r.tgl_perawatan BETWEEN ? AND ? 
            AND (pl.kd_poli='$kd_igd' OR pl.nm_poli LIKE '%IGD%')
            AND pl.kd_poli NOT IN ('$kd_ambul', '$kd_igm')
            AND pl.nm_poli NOT LIKE '%AMBULANCE%'

            UNION ALL

            -- 9c. IGM Tindakan
            SELECT 'IGM Tindakan' as POS, pj.png_jawab, 
            (IFNULL(r.tarif_tindakanpr,0)+IFNULL(r.material,0)+IFNULL(r.bhp,0)+IFNULL(r.kso,0)+IFNULL(r.menejemen,0))
            FROM rawat_jl_drpr r JOIN reg_periksa rp ON r.no_rawat=rp.no_rawat JOIN poliklinik pl ON rp.kd_poli=pl.kd_poli JOIN penjab pj ON rp.kd_pj=pj.kd_pj
            WHERE r.tgl_perawatan BETWEEN ? AND ? 
            AND (pl.kd_poli='$kd_igm' OR pl.nm_poli LIKE '%PUGDM%')

            UNION ALL

            -- 9d. IGM Dokter
            SELECT 'IGM Dokter' as POS, pj.png_jawab, IFNULL(r.tarif_tindakandr,0)
            FROM rawat_jl_drpr r JOIN reg_periksa rp ON r.no_rawat=rp.no_rawat JOIN poliklinik pl ON rp.kd_poli=pl.kd_poli JOIN penjab pj ON rp.kd_pj=pj.kd_pj
            WHERE r.tgl_perawatan BETWEEN ? AND ? 
            AND (pl.kd_poli='$kd_igm' OR pl.nm_poli LIKE '%PUGDM%')

            UNION ALL

            -- 9e. Poli Tindakan (Selain IGD, IGM, Ambulance)
            SELECT 'Poli Tindakan' as POS, pj.png_jawab, 
            (IFNULL(r.tarif_tindakanpr,0)+IFNULL(r.material,0)+IFNULL(r.bhp,0)+IFNULL(r.kso,0)+IFNULL(r.menejemen,0))
            FROM rawat_jl_drpr r JOIN reg_periksa rp ON r.no_rawat=rp.no_rawat JOIN poliklinik pl ON rp.kd_poli=pl.kd_poli JOIN penjab pj ON rp.kd_pj=pj.kd_pj
            WHERE r.tgl_perawatan BETWEEN ? AND ? 
            AND NOT (pl.kd_poli='$kd_igd' OR pl.nm_poli LIKE '%IGD%')
            AND NOT (pl.kd_poli='$kd_igm' OR pl.nm_poli LIKE '%PUGDM%')
            AND NOT (pl.kd_poli='$kd_ambul' OR pl.nm_poli LIKE '%AMBULANCE%')

            UNION ALL

            -- 9f. Poli Dokter (Selain IGD, IGM, Ambulance)
            SELECT 'Poli Dokter' as POS, pj.png_jawab, IFNULL(r.tarif_tindakandr,0)
            FROM rawat_jl_drpr r JOIN reg_periksa rp ON r.no_rawat=rp.no_rawat JOIN poliklinik pl ON rp.kd_poli=pl.kd_poli JOIN penjab pj ON rp.kd_pj=pj.kd_pj
            WHERE r.tgl_perawatan BETWEEN ? AND ? 
            AND NOT (pl.kd_poli='$kd_igd' OR pl.nm_poli LIKE '%IGD%')
            AND NOT (pl.kd_poli='$kd_igm' OR pl.nm_poli LIKE '%PUGDM%')
            AND NOT (pl.kd_poli='$kd_ambul' OR pl.nm_poli LIKE '%AMBULANCE%')

        ) as gabungan
        WHERE total > 0
        GROUP BY POS
        ORDER BY POS ASC
        ";

        $params = [
            $tgl_awal, $tgl_akhir, // 1. Kamar
            
            $tgl_awal, $tgl_akhir, // 2a. Ambul Rajal
            $tgl_awal, $tgl_akhir, // 2b. Ambul Ranap Dr (Kategori)
            $tgl_awal, $tgl_akhir, // 2c. Ambul Ranap Pr (Kategori)
            $tgl_awal, $tgl_akhir, // 2d. Ambul Ranap DrPr (Kategori)

            $tgl_awal, $tgl_akhir, // 3. Obat
            $tgl1_time, $tgl2_time, // 4. Operasi
            $tgl_awal, $tgl_akhir, // 5. Lab
            $tgl_awal, $tgl_akhir, // 6. Reg
            $tgl_awal, $tgl_akhir, // 7. Rad
            
            $tgl_awal, $tgl_akhir, // 8a. Ranap Dr (Non Ambul)
            $tgl_awal, $tgl_akhir, // 8b. Ranap Pr (Non Ambul)
            $tgl_awal, $tgl_akhir, // 8c. Ranap DrPr (Non Ambul)
            
            $tgl_awal, $tgl_akhir, // 9a. IGD TDK
            $tgl_awal, $tgl_akhir, // 9b. IGD Dr
            $tgl_awal, $tgl_akhir, // 9c. IGM TDK
            $tgl_awal, $tgl_akhir, // 9d. IGM Dr
            $tgl_awal, $tgl_akhir, // 9e. Poli TDK
            $tgl_awal, $tgl_akhir  // 9f. Poli Dr
        ];

        return $this->db->query($sql, $params)->getResultArray();
    }
}