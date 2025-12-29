<?php

namespace App\Models;

use CodeIgniter\Model;

class KlaimModel extends Model
{
    protected $db;

    public function __construct()
    {
        $this->db = \Config\Database::connect();
    }

    // Mengambil Data Poli untuk Dropdown
    public function getPoli()
    {
        return $this->db->table('poliklinik')
            ->select('kd_poli, nm_poli')
            ->where('status', '1')
            ->orderBy('nm_poli', 'ASC')
            ->get()->getResultArray();
    }

    // Logika Utama Rawat Jalan (Ralan)
    public function getRalan($tglAwal, $tglAkhir, $keyword = null, $kdPoli = null, $limit = 100)
    {
        $builder = $this->db->table('reg_periksa');
        $builder->select('reg_periksa.*, pasien.nm_pasien, pasien.no_rkm_medis, 
                          poliklinik.nm_poli, dokter.nm_dokter, 
                          bridging_sep.no_sep, bridging_sep.tglsep, bridging_sep.tglpulang,
                          tt_status_digital_klaim.status_verif, tt_status_digital_klaim.status_koding, 
                          tt_status_digital_klaim.status_kirim, tt_status_digital_klaim.status_download,
                          (SELECT count(no_rawat) FROM tt_berkasdigital WHERE no_rawat=reg_periksa.no_rawat AND jenis_file="sep") as file_sep,
                          (SELECT count(no_rawat) FROM tt_berkasdigital WHERE no_rawat=reg_periksa.no_rawat AND jenis_file="resume") as file_resume,
                          (SELECT count(no_rawat) FROM tt_berkasdigital WHERE no_rawat=reg_periksa.no_rawat AND jenis_file="laboratorium") as file_lab,
                          (SELECT count(no_rawat) FROM tt_berkasdigital WHERE no_rawat=reg_periksa.no_rawat AND jenis_file="radiologi") as file_rad,
                          (SELECT count(no_rawat) FROM tt_berkasdigital WHERE no_rawat=reg_periksa.no_rawat AND jenis_file="billing") as file_bill
                          ');

        $builder->join('pasien', 'reg_periksa.no_rkm_medis = pasien.no_rkm_medis');
        $builder->join('poliklinik', 'reg_periksa.kd_poli = poliklinik.kd_poli');
        $builder->join('bridging_sep', 'reg_periksa.no_rawat = bridging_sep.no_rawat');
        $builder->join('dokter', 'reg_periksa.kd_dokter = dokter.kd_dokter');
        $builder->join('tt_status_digital_klaim', 'reg_periksa.no_rawat = tt_status_digital_klaim.no_rawat', 'left');

        $builder->where('reg_periksa.status_lanjut', 'Ralan');
        $builder->where('bridging_sep.jnspelayanan', '2'); // 2 = Ralan
        $builder->where("bridging_sep.tglsep BETWEEN '$tglAwal' AND '$tglAkhir'");

        if ($kdPoli) {
            $builder->where('reg_periksa.kd_poli', $kdPoli);
        }

        if ($keyword) {
            $builder->groupStart()
                ->like('reg_periksa.no_rawat', $keyword)
                ->orLike('pasien.nm_pasien', $keyword)
                ->orLike('pasien.no_rkm_medis', $keyword)
                ->orLike('bridging_sep.no_sep', $keyword)
                ->groupEnd();
        }

        if ($limit != 'Semua') {
            $builder->limit($limit);
        }

        return $builder->get()->getResultArray();
    }

    // Logika Utama Rawat Inap (Ranap)
    public function getRanap($tglAwal, $tglAkhir, $keyword = null, $limit = 100)
    {
        // Subquery untuk mendapatkan Bangsal/Kamar terakhir
        $subKamar = "(SELECT bangsal.nm_bangsal FROM kamar_inap 
                      JOIN kamar ON kamar_inap.kd_kamar=kamar.kd_kamar 
                      JOIN bangsal ON kamar.kd_bangsal=bangsal.kd_bangsal 
                      WHERE kamar_inap.no_rawat = reg_periksa.no_rawat 
                      ORDER BY kamar_inap.tgl_masuk DESC LIMIT 1) as nm_bangsal";

        $builder = $this->db->table('reg_periksa');
        $builder->select("reg_periksa.no_rawat, reg_periksa.no_rkm_medis, reg_periksa.tgl_registrasi,
                          pasien.nm_pasien, bridging_sep.no_sep, bridging_sep.tglsep, bridging_sep.tglpulang,
                          $subKamar,
                          tt_status_digital_klaim.status_verif, tt_status_digital_klaim.status_koding,
                          (SELECT count(no_rawat) FROM berkas_digital_perawatan WHERE no_rawat=reg_periksa.no_rawat AND jenis_file='sep') as file_sep,
                          (SELECT count(no_rawat) FROM berkas_digital_perawatan WHERE no_rawat=reg_periksa.no_rawat AND jenis_file='resume') as file_resume,
                          (SELECT count(no_rawat) FROM berkas_digital_perawatan WHERE no_rawat=reg_periksa.no_rawat AND jenis_file='laboratorium') as file_lab,
                          (SELECT count(no_rawat) FROM berkas_digital_perawatan WHERE no_rawat=reg_periksa.no_rawat AND jenis_file='radiologi') as file_rad
                          ");

        $builder->join('pasien', 'reg_periksa.no_rkm_medis = pasien.no_rkm_medis');
        $builder->join('bridging_sep', 'reg_periksa.no_rawat = bridging_sep.no_rawat');
        $builder->join('tt_status_digital_klaim', 'reg_periksa.no_rawat = tt_status_digital_klaim.no_rawat', 'left');

        $builder->where('reg_periksa.status_lanjut', 'Ranap');
        $builder->where('bridging_sep.jnspelayanan', '1'); // 1 = Ranap
        $builder->where("bridging_sep.tglsep BETWEEN '$tglAwal' AND '$tglAkhir'");

        if ($keyword) {
            $builder->groupStart()
                ->like('reg_periksa.no_rawat', $keyword)
                ->orLike('pasien.nm_pasien', $keyword)
                ->orLike('bridging_sep.no_sep', $keyword)
                ->groupEnd();
        }

        $builder->orderBy('reg_periksa.tgl_registrasi', 'DESC');

        if ($limit != 'Semua') {
            $builder->limit($limit);
        }

        return $builder->get()->getResultArray();
    }
}