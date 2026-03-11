<?php

namespace App\Controllers;

class Dashboard extends BaseController
{
    public function index()
    {
        $db = \Config\Database::connect();
        $hari_ini = date('Y-m-d');
        $bulan_ini = date('m');
        $tahun_ini = date('Y');

        // 1. STATISTIK KUNJUNGAN HARI INI (Umum)
        $sqlToday = "
            SELECT 
                COUNT(no_rawat) as total,
                SUM(CASE WHEN status_lanjut = 'Ralan' THEN 1 ELSE 0 END) as ralan,
                SUM(CASE WHEN status_lanjut = 'Ranap' THEN 1 ELSE 0 END) as ranap,
                SUM(CASE WHEN stts = 'Batal' THEN 1 ELSE 0 END) as batal
            FROM reg_periksa 
            WHERE tgl_registrasi = ?
        ";
        $dataToday = $db->query($sqlToday, [$hari_ini])->getRowArray();

        // 2. TREN KUNJUNGAN 7 HARI TERAKHIR (Untuk Grafik)
        $sqlTrend = "
            SELECT tgl_registrasi, COUNT(no_rawat) as jumlah
            FROM reg_periksa 
            WHERE tgl_registrasi BETWEEN DATE_SUB(?, INTERVAL 6 DAY) AND ?
            GROUP BY tgl_registrasi
            ORDER BY tgl_registrasi ASC
        ";
        $trendKunjungan = $db->query($sqlTrend, [$hari_ini, $hari_ini])->getResultArray();

        // 3. TOP 5 POLIKLINIK (Paling Ramai Hari Ini)
        $sqlPoli = "
            SELECT p.nm_poli, COUNT(r.no_rawat) as jumlah
            FROM reg_periksa r
            JOIN poliklinik p ON r.kd_poli = p.kd_poli
            WHERE r.tgl_registrasi = ?
            GROUP BY r.kd_poli
            ORDER BY jumlah DESC
            LIMIT 5
        ";
        $topPoli = $db->query($sqlPoli, [$hari_ini])->getResultArray();

        // 4. DATA FINANSIAL (Hanya jika admin/eksekutif)
        $dataFinance = null;
        if (session()->get('role') == 'admin') {
            $sqlStat = "
                SELECT 
                    COUNT(bs.no_sep) AS total_pasien,
                    SUM(COALESCE(dk.biaya_inacbg, 0)) AS total_inacbg,
                    SUM(COALESCE(dk.biaya_rs, 0)) AS total_rs
                FROM bridging_sep bs
                LEFT JOIN data_klaim dk ON bs.no_sep = dk.no_sep
                WHERE MONTH(bs.tglsep) = ? AND YEAR(bs.tglsep) = ?
            ";
            $dataFinance = $db->query($sqlStat, [$bulan_ini, $tahun_ini])->getRowArray();
        }

        $data = [
            'title'     => 'Dashboard Sistem',
            'today'     => $dataToday,
            'trend'     => $trendKunjungan,
            'topPoli'   => $topPoli,
            'finance'   => $dataFinance, // Akan bernilai null jika bukan admin
            'role'      => session()->get('role')
        ];

        return view('dashboard/index', $data);
    }
}