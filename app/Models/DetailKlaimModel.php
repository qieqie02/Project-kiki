<?php

namespace App\Models;

use CodeIgniter\Model;

class DetailKlaimModel extends Model
{
    protected $db;

    public function __construct()
    {
        $this->db = \Config\Database::connect();
    }

    // --- 1. INFO UTAMA PASIEN ---
    public function getInfoPasien($no_rawat)
    {
        // Query disesuaikan agar aman jika tabel tt_status_eklaim belum ada isinya
        $sql = "SELECT rp.no_rawat, rp.no_rkm_medis, p.nm_pasien, p.jk, p.tgl_lahir, p.no_peserta,
                       bs.no_sep, rp.tgl_registrasi, rp.jam_reg,
                       IFNULL(k.nm_bangsal, pol.nm_poli) as ruang_rawat,
                       d.nm_dokter, bs.jnspelayanan, rp.status_lanjut,
                       
                       -- Ambil status klaim lokal (gunakan IFNULL untuk handle null)
                       IFNULL(st.set_data_klaim, 'false') as set_data_klaim,
                       IFNULL(st.grouping_inacbg, 'false') as grouping_inacbg,
                       IFNULL(st.final_inacbg, 'false') as final_inacbg,
                       IFNULL(st.final_klaim, 'false') as final_klaim,
                       
                       -- Ambil Tgl Pulang
                       IFNULL(
                           (SELECT CONCAT(tgl_keluar,' ',jam_keluar) FROM kamar_inap WHERE no_rawat=rp.no_rawat ORDER BY tgl_keluar DESC LIMIT 1),
                           bs.tglpulang
                       ) as tgl_pulang_real

                FROM reg_periksa rp
                JOIN pasien p ON rp.no_rkm_medis = p.no_rkm_medis
                LEFT JOIN bridging_sep bs ON rp.no_rawat = bs.no_rawat
                LEFT JOIN dokter d ON rp.kd_dokter = d.kd_dokter
                LEFT JOIN poliklinik pol ON rp.kd_poli = pol.kd_poli
                LEFT JOIN kamar_inap ki ON rp.no_rawat = ki.no_rawat
                LEFT JOIN kamar kmr ON ki.kd_kamar = kmr.kd_kamar
                LEFT JOIN bangsal k ON kmr.kd_bangsal = k.kd_bangsal
                
                -- Join ke tabel status custom (Pastikan tabel ini ada di DB Anda)
                LEFT JOIN tt_status_eklaim st ON rp.no_rawat = st.no_rawat
                
                WHERE rp.no_rawat = ?
                GROUP BY rp.no_rawat";

        return $this->db->query($sql, [$no_rawat])->getRowArray();
    }

    // --- 2. HITUNG BILLING ---
    public function getBillingSummary($no_rawat, $status_lanjut)
    {
        $reg = $this->db->query("SELECT IFNULL(biaya_reg, 0) as biaya FROM reg_periksa WHERE no_rawat=?", [$no_rawat])->getRow();
        $biaya_reg = $reg ? $reg->biaya : 0;

        $builder = $this->db->table('billing');
        $builder->select("
            SUM(CASE WHEN status = 'Operasi' THEN totalbiaya ELSE 0 END) as bedah,
            SUM(CASE WHEN status = 'Radiologi' THEN totalbiaya ELSE 0 END) as radiologi,
            SUM(CASE WHEN status = 'Laborat' THEN totalbiaya ELSE 0 END) as laborat,
            SUM(CASE WHEN status IN ('Obat', 'Resep Pulang') THEN totalbiaya ELSE 0 END) as obat,
            SUM(CASE WHEN status = 'Rawat Intensif' THEN totalbiaya ELSE 0 END) as intensif,
            SUM(CASE WHEN status = 'Kamar' THEN totalbiaya ELSE 0 END) as kamar_inap,
            SUM(CASE WHEN status IN ('Harian', 'Retur Obat') THEN totalbiaya ELSE 0 END) as lain_lain
        ");

        if ($status_lanjut == 'Ralan') {
            $builder->select("
                SUM(CASE WHEN status = 'Ralan Dokter Paramedis' THEN totalbiaya ELSE 0 END) as non_bedah,
                SUM(CASE WHEN status = 'Ralan Paramedis' THEN totalbiaya ELSE 0 END) as keperawatan,
                SUM(CASE WHEN status = 'Ralan Dokter' THEN totalbiaya ELSE 0 END) as konsultasi
            ");
        } else {
            $builder->select("
                SUM(CASE WHEN status IN ('Ralan Dokter Paramedis','Ranap Dokter Paramedis') THEN totalbiaya ELSE 0 END) as non_bedah,
                SUM(CASE WHEN status IN ('Ralan Paramedis','Ranap Paramedis') THEN totalbiaya ELSE 0 END) as keperawatan,
                SUM(CASE WHEN status IN ('Ralan Dokter','Ranap Dokter') THEN totalbiaya ELSE 0 END) as konsultasi
            ");
        }

        $builder->where('no_rawat', $no_rawat);
        $result = $builder->get()->getRowArray();

        // Handle jika result NULL (belum ada billing sama sekali)
        if (!$result) {
            $result = [
                'bedah' => 0, 'radiologi' => 0, 'laborat' => 0, 'obat' => 0, 
                'intensif' => 0, 'kamar_inap' => 0, 'lain_lain' => 0,
                'non_bedah' => 0, 'keperawatan' => 0, 'konsultasi' => 0
            ];
        }

        if ($status_lanjut == 'Ralan') {
            $result['non_bedah'] += $biaya_reg;
        } else {
            $result['kamar_inap'] += $biaya_reg;
        }

        return $result;
    }

    // --- 3. GET DIAGNOSA & PROSEDUR TERPILIH ---
    public function getDiagnosa($no_rawat)
    {
        return $this->db->query(
            "SELECT dp.kd_penyakit as kode, p.nm_penyakit as deskripsi, dp.prioritas, 'Simrs' as sumber 
             FROM diagnosa_pasien dp 
             JOIN penyakit p ON dp.kd_penyakit = p.kd_penyakit 
             WHERE dp.no_rawat = ? ORDER BY dp.prioritas ASC", 
            [$no_rawat]
        )->getResultArray();
    }

    public function getProsedur($no_rawat)
    {
        return $this->db->query(
            "SELECT pp.kode, i.deskripsi_pendek as deskripsi, pp.prioritas 
             FROM prosedur_pasien pp 
             JOIN icd9 i ON pp.kode = i.kode 
             WHERE pp.no_rawat = ? ORDER BY pp.prioritas ASC", 
            [$no_rawat]
        )->getResultArray();
    }

    // --- 4. FITUR PENCARIAN (DIGUNAKAN OLEH MODAL) ---
    public function cariPenyakit($keyword)
    {
        return $this->db->table('penyakit')
            ->select('kd_penyakit as kode, nm_penyakit as deskripsi')
            ->like('kd_penyakit', $keyword)
            ->orLike('nm_penyakit', $keyword)
            ->limit(20)
            ->get()->getResultArray();
    }

    public function cariProsedur($keyword)
    {
        return $this->db->table('icd9')
            ->select('kode, deskripsi_pendek as deskripsi')
            ->like('kode', $keyword)
            ->orLike('deskripsi_pendek', $keyword)
            ->orLike('deskripsi_panjang', $keyword)
            ->limit(20)
            ->get()->getResultArray();
    }

    // --- 5. CRUD DIAGNOSA ---
    public function cekDuplikasiDiagnosa($no_rawat, $kode)
    {
        return $this->db->table('diagnosa_pasien')
            ->where(['no_rawat' => $no_rawat, 'kd_penyakit' => $kode])
            ->countAllResults() > 0;
    }

    public function getNextPrioritasDiagnosa($no_rawat)
    {
        $last = $this->db->table('diagnosa_pasien')
            ->selectMax('prioritas')
            ->where('no_rawat', $no_rawat)
            ->get()->getRow();
        return ($last->prioritas ?? 0) + 1;
    }

    public function insertDiagnosa($no_rawat, $kode, $status, $prioritas)
    {
        // Sesuaikan nama kolom status ('Ralan'/'Ranap') jika di DB namanya 'status_lanjut' atau hanya 'status'
        return $this->db->table('diagnosa_pasien')->insert([
            'no_rawat' => $no_rawat,
            'kd_penyakit' => $kode,
            'status' => $status, 
            'prioritas' => $prioritas,
            'status_penyakit' => 'Baru'
        ]);
    }

    public function deleteDiagnosa($no_rawat, $kode)
    {
        return $this->db->table('diagnosa_pasien')
            ->where(['no_rawat' => $no_rawat, 'kd_penyakit' => $kode])
            ->delete();
    }

    // --- 6. CRUD PROSEDUR ---
    public function cekDuplikasiProsedur($no_rawat, $kode)
    {
        return $this->db->table('prosedur_pasien')
            ->where(['no_rawat' => $no_rawat, 'kode' => $kode])
            ->countAllResults() > 0;
    }

    public function getNextPrioritasProsedur($no_rawat)
    {
        $last = $this->db->table('prosedur_pasien')
            ->selectMax('prioritas')
            ->where('no_rawat', $no_rawat)
            ->get()->getRow();
        return ($last->prioritas ?? 0) + 1;
    }

    public function insertProsedur($no_rawat, $kode, $status, $prioritas)
    {
        return $this->db->table('prosedur_pasien')->insert([
            'no_rawat' => $no_rawat,
            'kode' => $kode,
            'status' => $status,
            'prioritas' => $prioritas
        ]);
    }

    public function deleteProsedur($no_rawat, $kode)
    {
        return $this->db->table('prosedur_pasien')
            ->where(['no_rawat' => $no_rawat, 'kode' => $kode])
            ->delete();
    }

    // ... method sebelumnya ...

    // Tambahkan method ini
    public function getListDokter()
    {
        return $this->db->table('dokter')
            ->select('kd_dokter, nm_dokter')
            ->where('status', '1') // Hanya dokter aktif
            ->orderBy('nm_dokter', 'ASC')
            ->get()->getResultArray();
    }
}