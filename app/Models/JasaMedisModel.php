<?php

namespace App\Models;

use CodeIgniter\Model;

class JasaMedisModel extends Model
{
    public function getDataPasien($tgl_awal, $tgl_akhir)
    {
        return $this->db->table('reg_periksa rp')
            ->select('rp.no_rawat, rp.no_reg, rp.tgl_registrasi, p.nm_pasien, d.nm_dokter as dpjp_utama, rp.kd_dokter as kd_dpjp, s.no_sep, i.tarif_inacbg, pj.png_jawab')
            ->join('pasien p', 'p.no_rkm_medis = rp.no_rkm_medis')
            ->join('dokter d', 'd.kd_dokter = rp.kd_dokter')
            ->join('penjab pj', 'pj.kd_pj = rp.kd_pj')
            ->join('bridging_sep s', 's.no_rawat = rp.no_rawat', 'left')
            ->join('inacbg_respon_gruping i', 'i.no_sep = s.no_sep', 'left')
            ->where('rp.tgl_registrasi >=', $tgl_awal)
            ->where('rp.tgl_registrasi <=', $tgl_akhir)
            ->where('rp.status_lanjut', 'Ralan') // Hanya Rawat Jalan
            ->get()->getResultArray();
    }

    public function getTindakanDokter($no_rawat)
    {
        return $this->db->table('rawat_jl_drpr r')
            ->select('r.kd_dokter, dr.nm_dokter, r.kd_jenis_prw, j.nm_perawatan, j.kategori_tindakan')
            ->join('dokter dr', 'dr.kd_dokter = r.kd_dokter')
            ->join('jns_perawatan j', 'j.kd_jenis_prw = r.kd_jenis_prw')
            ->where('r.no_rawat', $no_rawat)
            ->get()->getResultArray();
    }
}