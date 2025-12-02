<?php

namespace App\Models;

use CodeIgniter\Model;

class CekDoubleModel extends Model
{
    protected $db;

    public function __construct()
    {
        $this->db = \Config\Database::connect();
    }

    // Helper Filter Tindakan (Kode ATAU Nama)
    // $input: string inputan user (bisa kode dipisah koma, atau kata kunci nama)
    // $colKode: nama kolom kode tindakan di tabel (misal: r.kd_jenis_prw)
    // $colNama: nama kolom nama tindakan di tabel join (misal: jp.nm_perawatan)
    private function getFilterQuery($input, $colKode, $colNama)
    {
        if (empty($input)) return ""; 

        $input = trim($input);
        $db = $this->db; // Simpan instance DB di variabel lokal

        // Skenario 1: Input mengandung koma (Daftar Kode)
        if (strpos($input, ',') !== false) {
            $codes = array_map('trim', explode(',', $input));
            
            // Manual escape array loop agar aman dari error closure scope
            $escaped_codes = [];
            foreach ($codes as $c) {
                if (!empty($c)) {
                    $escaped_codes[] = $db->escape($c);
                }
            }
            
            if (empty($escaped_codes)) return "";

            $codes_string = implode(", ", $escaped_codes);
            return " AND $colKode IN ($codes_string) ";
        } 
        
        // Skenario 2: Input tunggal (Bisa Kode atau Nama)
        // Cek apakah input terlihat seperti kode (P + angka) atau teks bebas
        // Logika: Cari berdasarkan Kode ATAU Nama (LIKE)
        
        $k = $db->escapeLikeString($input);
        // Tambahkan tanda kutip manual untuk exact match kode
        $exactInput = $db->escape($input); 
        
        return " AND ($colKode = $exactInput OR $colNama LIKE '%$k%') ";
    }

    // 1. Ralan
    public function getDoubleRalan($tgl1, $tgl2, $input_tindakan = '')
    {
        // colKode: r.kd_jenis_prw, colNama: jp.nm_perawatan
        $filter = $this->getFilterQuery($input_tindakan, 'r.kd_jenis_prw', 'jp.nm_perawatan');

        $sql = "SELECT r.no_rawat, reg.no_rkm_medis, p.nm_pasien, d.nm_dokter, r.kd_dokter, 
                    r.kd_jenis_prw, jp.nm_perawatan, r.tgl_perawatan, r.biaya_rawat,
                    COUNT(*) as jumlah_input
                FROM rawat_jl_drpr r
                INNER JOIN reg_periksa reg ON r.no_rawat = reg.no_rawat
                INNER JOIN pasien p ON reg.no_rkm_medis = p.no_rkm_medis
                INNER JOIN dokter d ON r.kd_dokter = d.kd_dokter
                INNER JOIN jns_perawatan jp ON r.kd_jenis_prw = jp.kd_jenis_prw
                WHERE r.tgl_perawatan BETWEEN ? AND ? 
                $filter
                GROUP BY r.no_rawat, r.kd_jenis_prw, r.kd_dokter, r.tgl_perawatan
                HAVING COUNT(*) > 1
                ORDER BY r.tgl_perawatan DESC";

        return $this->db->query($sql, [$tgl1, $tgl2])->getResultArray();
    }

    // 2. Ranap
    public function getDoubleRanap($tgl1, $tgl2, $input_tindakan = '')
    {
        $filter = $this->getFilterQuery($input_tindakan, 'r.kd_jenis_prw', 'jp.nm_perawatan');

        $sql = "SELECT r.no_rawat, reg.no_rkm_medis, p.nm_pasien, d.nm_dokter, r.kd_dokter,
                    r.kd_jenis_prw, jp.nm_perawatan, r.tgl_perawatan, r.biaya_rawat,
                    COUNT(*) as jumlah_input
                FROM rawat_inap_drpr r
                INNER JOIN reg_periksa reg ON r.no_rawat = reg.no_rawat
                INNER JOIN pasien p ON reg.no_rkm_medis = p.no_rkm_medis
                INNER JOIN dokter d ON r.kd_dokter = d.kd_dokter
                INNER JOIN jns_perawatan_inap jp ON r.kd_jenis_prw = jp.kd_jenis_prw
                WHERE r.tgl_perawatan BETWEEN ? AND ? 
                $filter
                GROUP BY r.no_rawat, r.kd_jenis_prw, r.kd_dokter, r.tgl_perawatan
                HAVING COUNT(*) > 1
                ORDER BY r.tgl_perawatan DESC";

        return $this->db->query($sql, [$tgl1, $tgl2])->getResultArray();
    }

    // 3. Radiologi
    public function getDoubleRadiologi($tgl1, $tgl2, $input_tindakan = '')
    {
        $filter = $this->getFilterQuery($input_tindakan, 'r.kd_jenis_prw', 'jp.nm_perawatan');
        
        $sql = "SELECT r.no_rawat, reg.no_rkm_medis, p.nm_pasien, d.nm_dokter, r.kd_dokter,
                    r.kd_jenis_prw, jp.nm_perawatan, r.tgl_periksa as tgl_perawatan, r.biaya as biaya_rawat,
                    COUNT(*) as jumlah_input
                FROM periksa_radiologi r
                INNER JOIN reg_periksa reg ON r.no_rawat = reg.no_rawat
                INNER JOIN pasien p ON reg.no_rkm_medis = p.no_rkm_medis
                INNER JOIN dokter d ON r.kd_dokter = d.kd_dokter
                INNER JOIN jns_perawatan_radiologi jp ON r.kd_jenis_prw = jp.kd_jenis_prw
                WHERE r.tgl_periksa BETWEEN ? AND ? 
                $filter
                GROUP BY r.no_rawat, r.kd_jenis_prw, r.kd_dokter, r.tgl_periksa
                HAVING COUNT(*) > 1
                ORDER BY r.tgl_periksa DESC";
        return $this->db->query($sql, [$tgl1, $tgl2])->getResultArray();
    }

    // 4. Laborat
    public function getDoubleLaborat($tgl1, $tgl2, $input_tindakan = '')
    {
        $filter = $this->getFilterQuery($input_tindakan, 'r.kd_jenis_prw', 'jp.nm_perawatan');
        
        $sql = "SELECT r.no_rawat, reg.no_rkm_medis, p.nm_pasien, d.nm_dokter, r.kd_dokter,
                    r.kd_jenis_prw, jp.nm_perawatan, r.tgl_periksa as tgl_perawatan, r.biaya as biaya_rawat,
                    COUNT(*) as jumlah_input
                FROM periksa_lab r
                INNER JOIN reg_periksa reg ON r.no_rawat = reg.no_rawat
                INNER JOIN pasien p ON reg.no_rkm_medis = p.no_rkm_medis
                INNER JOIN dokter d ON r.kd_dokter = d.kd_dokter
                INNER JOIN jns_perawatan_lab jp ON r.kd_jenis_prw = jp.kd_jenis_prw
                WHERE r.tgl_periksa BETWEEN ? AND ? 
                $filter
                GROUP BY r.no_rawat, r.kd_jenis_prw, r.kd_dokter, r.tgl_periksa
                HAVING COUNT(*) > 1
                ORDER BY r.tgl_periksa DESC";
        return $this->db->query($sql, [$tgl1, $tgl2])->getResultArray();
    }

    // Detail & Delete tetap sama seperti sebelumnya
    public function getDetailRows($tab, $no_rawat, $kd_jenis_prw, $kd_dokter, $tgl_perawatan)
    {
        $table = ''; $colTgl = 'tgl_perawatan'; $colJam = 'jam_rawat'; $colBiaya = 'biaya_rawat';
        
        if ($tab == 'ralan') $table = 'rawat_jl_drpr';
        elseif ($tab == 'ranap') $table = 'rawat_inap_drpr';
        elseif ($tab == 'radiologi') { $table = 'periksa_radiologi'; $colTgl = 'tgl_periksa'; $colJam = 'jam'; $colBiaya = 'biaya'; }
        elseif ($tab == 'laborat') { $table = 'periksa_lab'; $colTgl = 'tgl_periksa'; $colJam = 'jam'; $colBiaya = 'biaya'; }

        $sql = "SELECT *, $colJam as jam_input, $colTgl as tgl_input, $colBiaya as biaya_final, nip
                FROM $table 
                WHERE no_rawat = ? AND kd_jenis_prw = ? AND kd_dokter = ? AND $colTgl = ?
                ORDER BY $colJam DESC";

        return $this->db->query($sql, [$no_rawat, $kd_jenis_prw, $kd_dokter, $tgl_perawatan])->getResultArray();
    }

    public function deleteItem($tab, $whereData)
    {
        $table = ''; $colTgl = 'tgl_perawatan'; $colJam = 'jam_rawat';
        
        if ($tab == 'ralan') $table = 'rawat_jl_drpr';
        elseif ($tab == 'ranap') $table = 'rawat_inap_drpr';
        elseif ($tab == 'radiologi') { $table = 'periksa_radiologi'; $colTgl = 'tgl_periksa'; $colJam = 'jam'; }
        elseif ($tab == 'laborat') { $table = 'periksa_lab'; $colTgl = 'tgl_periksa'; $colJam = 'jam'; }

        $where = [
            'no_rawat'     => $whereData['no_rawat'],
            'kd_jenis_prw' => $whereData['kd_jenis_prw'],
            'kd_dokter'    => $whereData['kd_dokter'],
            $colTgl        => $whereData['tgl_perawatan'],
            $colJam        => $whereData['jam_rawat']
        ];
        if(isset($whereData['nip']) && !empty($whereData['nip'])) $where['nip'] = $whereData['nip'];

        return $this->db->table($table)->where($where)->delete();
    }
}