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

    /**
     * Helper Filter Tindakan (Bisa Kode dipisah koma ATAU Nama Tindakan)
     */
    private function getFilterQuery($input, $colKode, $colNama)
    {
        if (empty($input)) return "";

        $input = trim($input);
        $db = $this->db;

        // Skenario 1: Input mengandung koma (Daftar Kode)
        if (strpos($input, ',') !== false) {
            $codes = array_map('trim', explode(',', $input));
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

        // Skenario 2: Input tunggal (Bisa Kode atau Nama LIKE)
        $k = $db->escapeLikeString($input);
        $exactInput = $db->escape($input);
        return " AND ($colKode = $exactInput OR $colNama LIKE '%$k%') ";
    }

    /**
     * Helper Filter Pasien (No. RM ATAU No. Rawat)
     */
    private function getPasienFilter($input)
    {
        if (empty($input)) return "";
        $input = $this->db->escapeLikeString(trim($input));
        // Menggunakan alias 'reg' karena tabel reg_periksa di-join sebagai reg di semua query utama
        return " AND (reg.no_rawat LIKE '%$input%' OR reg.no_rkm_medis LIKE '%$input%') ";
    }

    // 1. Rawat Jalan - Pastikan ada parameter $search_pasien di ujung
    public function getDoubleRalan($tgl1, $tgl2, $input_tindakan = '', $search_pasien = '')
    {
        $filter = $this->getFilterQuery($input_tindakan, 'r.kd_jenis_prw', 'jp.nm_perawatan');
        $filterPasien = $this->getPasienFilter($search_pasien); // Ini kunci pencariannya

        $sql = "SELECT r.no_rawat, reg.no_rkm_medis, p.nm_pasien, d.nm_dokter, r.kd_dokter, 
                    r.kd_jenis_prw, jp.nm_perawatan, r.tgl_perawatan, r.biaya_rawat,
                    COUNT(*) as jumlah_input
                FROM rawat_jl_drpr r
                INNER JOIN reg_periksa reg ON r.no_rawat = reg.no_rawat
                INNER JOIN pasien p ON reg.no_rkm_medis = p.no_rkm_medis
                INNER JOIN dokter d ON r.kd_dokter = d.kd_dokter
                INNER JOIN jns_perawatan jp ON r.kd_jenis_prw = jp.kd_jenis_prw
                WHERE r.tgl_perawatan BETWEEN ? AND ? 
                $filter $filterPasien
                GROUP BY r.no_rawat, r.kd_jenis_prw, r.kd_dokter, r.tgl_perawatan
                HAVING COUNT(*) > 1
                ORDER BY r.tgl_perawatan DESC";

        return $this->db->query($sql, [$tgl1, $tgl2])->getResultArray();
    }

    // 2. Rawat Inap - Pastikan ada parameter $search_pasien di ujung
    public function getDoubleRanap($tgl1, $tgl2, $input_tindakan = '', $search_pasien = '')
    {
        $filter = $this->getFilterQuery($input_tindakan, 'r.kd_jenis_prw', 'jp.nm_perawatan');
        $filterPasien = $this->getPasienFilter($search_pasien);

        $sql = "SELECT r.no_rawat, reg.no_rkm_medis, p.nm_pasien, d.nm_dokter, r.kd_dokter,
                    r.kd_jenis_prw, jp.nm_perawatan, r.tgl_perawatan, r.biaya_rawat,
                    COUNT(*) as jumlah_input
                FROM rawat_inap_drpr r
                INNER JOIN reg_periksa reg ON r.no_rawat = reg.no_rawat
                INNER JOIN pasien p ON reg.no_rkm_medis = p.no_rkm_medis
                INNER JOIN dokter d ON r.kd_dokter = d.kd_dokter
                INNER JOIN jns_perawatan_inap jp ON r.kd_jenis_prw = jp.kd_jenis_prw
                WHERE r.tgl_perawatan BETWEEN ? AND ? 
                $filter $filterPasien
                GROUP BY r.no_rawat, r.kd_jenis_prw, r.kd_dokter, r.tgl_perawatan
                HAVING COUNT(*) > 1
                ORDER BY r.tgl_perawatan DESC";

        return $this->db->query($sql, [$tgl1, $tgl2])->getResultArray();
    }

    // 3. Radiologi - Pastikan ada parameter $search_pasien di ujung
    public function getDoubleRadiologi($tgl1, $tgl2, $input_tindakan = '', $search_pasien = '')
    {
        $filter = $this->getFilterQuery($input_tindakan, 'r.kd_jenis_prw', 'jp.nm_perawatan');
        $filterPasien = $this->getPasienFilter($search_pasien);
        
        $sql = "SELECT r.no_rawat, reg.no_rkm_medis, p.nm_pasien, d.nm_dokter, r.kd_dokter,
                    r.kd_jenis_prw, jp.nm_perawatan, r.tgl_periksa as tgl_perawatan, r.biaya as biaya_rawat,
                    COUNT(*) as jumlah_input
                FROM periksa_radiologi r
                INNER JOIN reg_periksa reg ON r.no_rawat = reg.no_rawat
                INNER JOIN pasien p ON reg.no_rkm_medis = p.no_rkm_medis
                INNER JOIN dokter d ON r.kd_dokter = d.kd_dokter
                INNER JOIN jns_perawatan_radiologi jp ON r.kd_jenis_prw = jp.kd_jenis_prw
                WHERE r.tgl_periksa BETWEEN ? AND ? 
                $filter $filterPasien
                GROUP BY r.no_rawat, r.kd_jenis_prw, r.kd_dokter, r.tgl_periksa
                HAVING COUNT(*) > 1
                ORDER BY r.tgl_periksa DESC";
        return $this->db->query($sql, [$tgl1, $tgl2])->getResultArray();
    }

    // 4. Laborat - Pastikan ada parameter $search_pasien di ujung
    public function getDoubleLaborat($tgl1, $tgl2, $input_tindakan = '', $search_pasien = '')
    {
        $filter = $this->getFilterQuery($input_tindakan, 'r.kd_jenis_prw', 'jp.nm_perawatan');
        $filterPasien = $this->getPasienFilter($search_pasien);
        
        $sql = "SELECT r.no_rawat, reg.no_rkm_medis, p.nm_pasien, d.nm_dokter, r.kd_dokter,
                    r.kd_jenis_prw, jp.nm_perawatan, r.tgl_periksa as tgl_perawatan, r.biaya as biaya_rawat,
                    COUNT(*) as jumlah_input
                FROM periksa_lab r
                INNER JOIN reg_periksa reg ON r.no_rawat = reg.no_rawat
                INNER JOIN pasien p ON reg.no_rkm_medis = p.no_rkm_medis
                INNER JOIN dokter d ON r.kd_dokter = d.kd_dokter
                INNER JOIN jns_perawatan_lab jp ON r.kd_jenis_prw = jp.kd_jenis_prw
                WHERE r.tgl_periksa BETWEEN ? AND ? 
                $filter $filterPasien
                GROUP BY r.no_rawat, r.kd_jenis_prw, r.kd_dokter, r.tgl_periksa
                HAVING COUNT(*) > 1
                ORDER BY r.tgl_periksa DESC";
        return $this->db->query($sql, [$tgl1, $tgl2])->getResultArray();
    }

    /**
     * Detail Rows: Menampilkan detail data ganda termasuk hasil Lab & Rad
     */
    public function getDetailRows($tab, $no_rawat, $kd_jenis_prw, $kd_dokter, $tgl_perawatan)
    {
        if ($tab == 'radiologi') {
            $sql = "SELECT r.*, r.jam as jam_input, r.tgl_periksa as tgl_input, r.biaya as biaya_final, r.nip,
                        (SELECT hr.hasil FROM hasil_radiologi hr 
                         WHERE hr.no_rawat = r.no_rawat 
                           AND hr.tgl_periksa = r.tgl_periksa 
                           AND hr.jam = r.jam 
                         LIMIT 1) as hasil_pemeriksaan
                    FROM periksa_radiologi r
                    WHERE r.no_rawat = ? 
                      AND r.kd_jenis_prw = ? 
                      AND r.kd_dokter = ? 
                      AND r.tgl_periksa = ?
                    ORDER BY r.jam DESC";
            return $this->db->query($sql, [$no_rawat, $kd_jenis_prw, $kd_dokter, $tgl_perawatan])->getResultArray();

        } elseif ($tab == 'laborat') {
            $sql = "SELECT r.*, r.jam as jam_input, r.tgl_periksa as tgl_input, r.biaya as biaya_final, r.nip,
                        (SELECT GROUP_CONCAT(CONCAT('<b>', tl.Pemeriksaan, '</b>: ', dpl.nilai, ' ', tl.satuan) SEPARATOR '<br>')
                         FROM detail_periksa_lab dpl
                         INNER JOIN template_laboratorium tl ON dpl.id_template = tl.id_template
                         WHERE dpl.no_rawat = r.no_rawat 
                           AND dpl.kd_jenis_prw = r.kd_jenis_prw 
                           AND dpl.tgl_periksa = r.tgl_periksa 
                           AND dpl.jam = r.jam) as hasil_pemeriksaan
                    FROM periksa_lab r
                    WHERE r.no_rawat = ? 
                      AND r.kd_jenis_prw = ? 
                      AND r.kd_dokter = ? 
                      AND r.tgl_periksa = ?
                    ORDER BY r.jam DESC";
            return $this->db->query($sql, [$no_rawat, $kd_jenis_prw, $kd_dokter, $tgl_perawatan])->getResultArray();
        }

        // Default untuk Ralan & Ranap
        $table = ($tab == 'ralan') ? 'rawat_jl_drpr' : 'rawat_inap_drpr';
        $sql = "SELECT *, jam_rawat as jam_input, tgl_perawatan as tgl_input, biaya_rawat as biaya_final, nip
                FROM $table 
                WHERE no_rawat = ? AND kd_jenis_prw = ? AND kd_dokter = ? AND tgl_perawatan = ?
                ORDER BY jam_rawat DESC";

        return $this->db->query($sql, [$no_rawat, $kd_jenis_prw, $kd_dokter, $tgl_perawatan])->getResultArray();
    }

    /**
     * Delete Item: Menghapus 1 baris data ganda
     */
    public function deleteItem($tab, $whereData)
    {
        $table = ''; $colTgl = 'tgl_perawatan'; $colJam = 'jam_rawat';
        
        if ($tab == 'ralan') {
            $table = 'rawat_jl_drpr';
        } elseif ($tab == 'ranap') {
            $table = 'rawat_inap_drpr';
        } elseif ($tab == 'radiologi') { 
            $table = 'periksa_radiologi'; $colTgl = 'tgl_periksa'; $colJam = 'jam'; 
        } elseif ($tab == 'laborat') { 
            $table = 'periksa_lab'; $colTgl = 'tgl_periksa'; $colJam = 'jam'; 
        }

        $where = [
            'no_rawat'     => $whereData['no_rawat'],
            'kd_jenis_prw' => $whereData['kd_jenis_prw'],
            'kd_dokter'    => $whereData['kd_dokter'],
            $colTgl        => $whereData['tgl_perawatan'],
            $colJam        => $whereData['jam_rawat']
        ];
        
        // Tambahkan filter NIP jika dikirim untuk akurasi penghapusan
        if(isset($whereData['nip']) && !empty($whereData['nip'])) {
            $where['nip'] = $whereData['nip'];
        }

        return $this->db->table($table)->where($where)->delete();
    }
}