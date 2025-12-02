<?php

namespace App\Models;

use CodeIgniter\Model;

class ListKlaimModel extends Model
{
    protected $db;

    public function __construct()
    {
        $this->db = \Config\Database::connect();
    }

    // 1. Get Data Rawat Jalan (Ralan)
    public function getRalan($tgl_awal, $tgl_akhir, $keyword = null, $limit = 100)
    {
        $key = $this->db->escapeLikeString($keyword);
        $limitSql = ($limit == 'Semua') ? "" : " LIMIT " . intval($limit);

        // Menggunakan LEFT JOIN ke tt_status_digital_klaim agar lebih cepat dan aman
        $sql = "SELECT rp.no_rawat, rp.no_rkm_medis, p.nm_pasien, pol.nm_poli, d.nm_dokter, 
                       bs.no_sep, bs.tglsep, rp.tgl_registrasi, bs.tglpulang,
                       
                       -- Status Klaim dari tabel join
                       IFNULL(sk.status_verif, 'Belum') as status_verif,
                       CONCAT(sk.tgl_verif,' ',sk.jam_verif) as tgl_verif,
                       IFNULL(sk.status_koding, 'Belum') as status_koding,
                       CONCAT(sk.tgl_koding,' ',sk.jam_koding) as tgl_koding,
                       IFNULL(sk.status_kirim, 'Belum') as status_kirim,
                       CONCAT(sk.tgl_kirim,' ',sk.jam_kirim) as tgl_kirim,
                       
                       -- Cek Berkas Digital (Subquery tetap oke untuk count)
                       (SELECT COUNT(*) FROM tt_berkasdigital WHERE no_rawat=rp.no_rawat AND jenis_file='sep') as file_sep,
                       (SELECT COUNT(*) FROM tt_berkasdigital WHERE no_rawat=rp.no_rawat AND jenis_file='resume') as file_resume,
                       (SELECT COUNT(*) FROM tt_berkasdigital WHERE no_rawat=rp.no_rawat AND jenis_file='billing') as file_billing

                FROM reg_periksa rp
                JOIN pasien p ON rp.no_rkm_medis = p.no_rkm_medis
                JOIN poliklinik pol ON rp.kd_poli = pol.kd_poli
                JOIN bridging_sep bs ON rp.no_rawat = bs.no_rawat
                JOIN dokter d ON rp.kd_dokter = d.kd_dokter
                
                -- Join Tabel Status Klaim
                LEFT JOIN tt_status_digital_klaim sk ON rp.no_rawat = sk.no_rawat

                WHERE rp.status_lanjut = 'Ralan' 
                AND bs.jnspelayanan = '2' 
                AND bs.tglsep BETWEEN ? AND ?
                AND (
                    rp.no_rawat LIKE '%$key%' OR 
                    p.nm_pasien LIKE '%$key%' OR 
                    p.no_rkm_medis LIKE '%$key%' OR 
                    bs.no_sep LIKE '%$key%'
                )
                ORDER BY bs.tglsep DESC 
                $limitSql";

        return $this->db->query($sql, [$tgl_awal, $tgl_akhir])->getResultArray();
    }

    // 2. Get Data Rawat Inap (Ranap)
    public function getRanap($tgl_awal, $tgl_akhir, $keyword = null, $limit = 100)
    {
        $key = $this->db->escapeLikeString($keyword);
        $limitSql = ($limit == 'Semua') ? "" : " LIMIT " . intval($limit);

        $sql = "SELECT rp.no_rawat, rp.no_rkm_medis, p.nm_pasien, 
                       bs.no_sep, bs.tglsep, rp.tgl_registrasi, bs.tglpulang,
                       
                       -- Ambil Kamar Terakhir (Subquery)
                       (SELECT b.nm_bangsal FROM kamar_inap ki 
                        JOIN kamar k ON ki.kd_kamar = k.kd_kamar 
                        JOIN bangsal b ON k.kd_bangsal = b.kd_bangsal 
                        WHERE ki.no_rawat = rp.no_rawat 
                        ORDER BY ki.tgl_masuk DESC, ki.jam_masuk DESC LIMIT 1) as nm_bangsal,

                       -- Status Klaim dari tabel join
                       IFNULL(sk.status_verif, 'Belum') as status_verif,
                       CONCAT(sk.tgl_verif,' ',sk.jam_verif) as tgl_verif,
                       IFNULL(sk.status_koding, 'Belum') as status_koding,
                       CONCAT(sk.tgl_koding,' ',sk.jam_koding) as tgl_koding,
                       IFNULL(sk.status_kirim, 'Belum') as status_kirim,
                       
                       -- Cek Berkas (Jika Ranap pakai tabel berkas_digital_perawatan)
                       (SELECT COUNT(*) FROM berkas_digital_perawatan WHERE no_rawat=rp.no_rawat AND jenis_file='sep') as file_sep,
                       (SELECT COUNT(*) FROM berkas_digital_perawatan WHERE no_rawat=rp.no_rawat AND jenis_file='resume') as file_resume

                FROM reg_periksa rp
                INNER JOIN pasien p ON rp.no_rkm_medis = p.no_rkm_medis
                INNER JOIN bridging_sep bs ON rp.no_rawat = bs.no_rawat
                
                -- Join Tabel Status Klaim
                LEFT JOIN tt_status_digital_klaim sk ON rp.no_rawat = sk.no_rawat

                WHERE rp.status_lanjut = 'Ranap' 
                AND bs.jnspelayanan = '1' 
                AND bs.tglsep BETWEEN ? AND ?
                AND (
                    rp.no_rawat LIKE '%$key%' OR 
                    p.nm_pasien LIKE '%$key%' OR 
                    p.no_rkm_medis LIKE '%$key%' OR 
                    bs.no_sep LIKE '%$key%'
                )
                ORDER BY bs.tglsep DESC
                $limitSql";

        return $this->db->query($sql, [$tgl_awal, $tgl_akhir])->getResultArray();
    }
}