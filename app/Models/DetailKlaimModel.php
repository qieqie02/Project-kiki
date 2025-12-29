<?php

namespace App\Models;

use CodeIgniter\Model;

class DetailKlaimModel extends Model
{
    protected $table = 'reg_periksa';
    protected $primaryKey = 'no_rawat';
    protected $useAutoIncrement = false;
    protected $db;

    public function __construct()
    {
        parent::__construct();
        $this->db = \Config\Database::connect();
    }

    /**
     * Mengambil informasi data pasien, SEP, dan Registrasi
     */
    public function getInfoPasien($noRawat)
    {
        return $this->db->table('reg_periksa')
            ->select('reg_periksa.no_rawat, reg_periksa.no_rkm_medis, reg_periksa.tgl_registrasi, 
                      reg_periksa.jam_reg, reg_periksa.status_lanjut, reg_periksa.kd_dokter, 
                      dokter.nm_dokter, pasien.nm_pasien, pasien.no_peserta, pasien.tgl_lahir, pasien.jk,
                      bridging_sep.no_sep, bridging_sep.tglpulang, bridging_sep.jnspelayanan')
            ->join('pasien', 'reg_periksa.no_rkm_medis = pasien.no_rkm_medis')
            ->join('dokter', 'reg_periksa.kd_dokter = dokter.kd_dokter')
            ->join('bridging_sep', 'reg_periksa.no_rawat = bridging_sep.no_rawat', 'left')
            ->where('reg_periksa.no_rawat', $noRawat)
            ->get()->getRowArray();
    }

    /**
     * Ambil Tensi Terakhir (Cek Ralan dulu, jika kosong cek Ranap)
     */
    public function getTensi($noRawat)
    {
        $ralan = $this->db->table('pemeriksaan_ralan')
            ->select('tensi')->where('no_rawat', $noRawat)
            ->orderBy('tgl_perawatan', 'DESC')->limit(1)->get()->getRowArray();
        
        if ($ralan) return $ralan['tensi'];

        $ranap = $this->db->table('pemeriksaan_ranap')
            ->select('tensi')->where('no_rawat', $noRawat)
            ->orderBy('tgl_perawatan', 'DESC')->limit(1)->get()->getRowArray();

        return $ranap ? $ranap['tensi'] : '-';
    }

    /**
     * Rekapitulasi Biaya Berdasarkan Status Lanjut (Ralan/Ranap)
     */
    public function getBillingSummary($noRawat, $statusLanjut)
    {
        $reg = $this->db->table('reg_periksa')->select('biaya_reg')->where('no_rawat', $noRawat)->get()->getRow();
        $biayaReg = $reg ? $reg->biaya_reg : 0;

        $fields = [
            'prosedur_non_bedah', 'prosedur_bedah', 'konsultasi', 'tenaga_ahli', 'keperawatan', 
            'penunjang', 'radiologi', 'laboratorium', 'pelayanan_darah', 'rehabilitasi', 
            'kamar', 'rawat_intensif', 'obat', 'obat_kronis', 'obat_kemoterapi', 'alkes', 'bmhp', 'sewa_alat'
        ];
        $data = array_fill_keys($fields, 0);

        $getSum = function($statuses) use ($noRawat) {
            $row = $this->db->table('billing')->selectSum('totalbiaya')
                ->where('no_rawat', $noRawat)->whereIn('status', $statuses)->get()->getRow();
            return $row ? (float)$row->totalbiaya : 0;
        };

        if ($statusLanjut == 'Ralan') {
            $data['prosedur_non_bedah'] = $getSum(['Ralan Dokter Paramedis']) + $biayaReg; 
            $data['prosedur_bedah']     = $getSum(['Operasi']);
            $data['keperawatan']        = $getSum(['Ralan Paramedis']);
            $data['konsultasi']         = $getSum(['Ralan Dokter']);
            $data['radiologi']          = $getSum(['Radiologi']);
            $data['laboratorium']       = $getSum(['Laborat']);
            $data['obat']               = $getSum(['Obat', 'Resep Pulang']);
        } else {
            $data['prosedur_non_bedah'] = $getSum(['Ralan Dokter Paramedis', 'Ranap Dokter Paramedis']);
            $data['prosedur_bedah']     = $getSum(['Operasi']);
            $data['keperawatan']        = $getSum(['Ralan Paramedis', 'Ranap Paramedis']);
            $data['konsultasi']         = $getSum(['Ralan Dokter', 'Ranap Dokter']);
            $data['radiologi']          = $getSum(['Radiologi']);
            $data['laboratorium']       = $getSum(['Laborat']);
            $data['obat']               = $getSum(['Obat', 'Resep Pulang']);
            $data['kamar']              = $getSum(['Kamar']) + $biayaReg; 
            $data['rawat_intensif']     = $getSum(['Rawat Intensif']);
        }

        return $data;
    }

    // --- GETTER DATA CODING (INACBG & iDRG) ---

    public function getDiagnosaKlaim($noRawat) { // Untuk INACBG
        return $this->db->table('tb_inacbg_diagnose tid')
            ->select('tid.*, p.nm_penyakit')
            ->join('penyakit p', 'tid.code = p.kd_penyakit')
            ->where('tid.no_rawat', $noRawat)->orderBy('tid.prioritas', 'ASC')->get()->getResultArray();
    }

    public function getProsedurKlaim($noRawat) { // Untuk INACBG
        return $this->db->table('tb_inacbg_prosedure tip')
            ->select('tip.*, i.deskripsi_pendek')
            ->join('icd9 i', 'tip.kode = i.kode')
            ->where('tip.no_rawat', $noRawat)->orderBy('tip.prioritas', 'ASC')->get()->getResultArray();
    }

    public function getDiagnosaIDRG($noRawat) {
        return $this->db->table('tb_idrg_diagnose tid')
            ->select('tid.*, p.nm_penyakit')
            ->join('penyakit p', 'tid.code = p.kd_penyakit')
            ->where('tid.no_rawat', $noRawat)->get()->getResultArray();
    }

    public function getProsedurIDRG($noRawat) {
        return $this->db->table('tb_idrg_prosedure tip')
            ->select('tip.*, i.deskripsi_pendek')
            ->join('icd9 i', 'tip.kode = i.kode')
            ->where('tip.no_rawat', $noRawat)->get()->getResultArray();
    }

    /**
     * Fungsi Simpan Diagnosa/Prosedur (Mendukung INACBG & iDRG)
     */
    public function simpanDiagnosa($data)
    {
        $type   = $data['type'];   // 'diagnosa' atau 'prosedur'
        $source = $data['source']; // 'INACBG' atau 'iDRG'
        $kode   = $data['kode'];
        $noRawat= $data['no_rawat'];

        // Tentukan Nama Tabel & Kolom Kode
        if ($source == 'INACBG') {
            $table = ($type == 'diagnosa') ? 'tb_inacbg_diagnose' : 'tb_inacbg_prosedure';
            $col   = ($type == 'diagnosa') ? 'code' : 'kode';
        } else {
            $table = ($type == 'diagnosa') ? 'tb_idrg_diagnose' : 'tb_idrg_prosedure';
            $col   = ($type == 'diagnosa') ? 'code' : 'kode';
        }

        // 1. Cek Duplikasi
        $exists = $this->db->table($table)->where('no_rawat', $noRawat)->where($col, $kode)->countAllResults();
        if ($exists > 0) return ['status' => 'warning', 'message' => "Kode '$kode' sudah ada dalam daftar."];

        // 2. Hitung Prioritas
        $prioRow = $this->db->table($table)->selectMax('prioritas')->where('no_rawat', $noRawat)->get()->getRow();
        $prioritas = ($prioRow->prioritas ?? 0) + 1;

        // 3. Persiapkan Data
        $insertData = ['no_rawat' => $noRawat, $col => $kode, 'prioritas' => $prioritas];
        
        // Tambahan Field Khusus INACBG / Khanza
        if ($source == 'INACBG') {
            $insertData['status'] = 'Baru';
            if ($type == 'diagnosa') {
                $insertData['validcode'] = '1';
                $insertData['statuscode'] = 'Ok';
            } else {
                $insertData['vol'] = 1;
            }
        }

        $this->db->table($table)->insert($insertData);
        return ['status' => 'success', 'message' => "Data '$kode' berhasil disimpan."];
    }

    /**
     * Fungsi Hapus Item
     */
    public function hapusItem($noRawat, $kode, $modul)
    {
        switch($modul) {
            case 'ina_diag': $table = 'tb_inacbg_diagnose'; $col = 'code'; break;
            case 'ina_proc': $table = 'tb_inacbg_prosedure'; $col = 'kode'; break;
            case 'idrg_diag': $table = 'tb_idrg_diagnose'; $col = 'code'; break;
            case 'idrg_proc': $table = 'tb_idrg_prosedure'; $col = 'kode'; break;
            default: return false;
        }
        return $this->db->table($table)->where(['no_rawat' => $noRawat, $col => $kode])->delete();
    }
}