<?php

namespace App\Controllers;

class Dashboard extends BaseController
{
    public function index()
    {
        // 1. Koneksi Database
        $db = \Config\Database::connect();
        
        // Ambil Bulan & Tahun saat ini untuk statistik default
        $bulan_ini = date('m');
        $tahun_ini = date('Y');

        // ---------------------------------------------------------
        // QUERY 1: STATISTIK UTAMA (Bulan Ini)
        // ---------------------------------------------------------
        $sqlStat = "
            SELECT 
                COUNT(bs.no_sep) AS total_pasien,
                SUM(dk.biaya_inacbg) AS total_inacbg,
                SUM(dk.biaya_rs) AS total_rs,
                SUM(dk.biaya_inacbg - dk.biaya_rs) AS total_selisih
            FROM bridging_sep bs
            LEFT JOIN data_klaim dk ON bs.no_sep = dk.no_sep
            WHERE MONTH(bs.tglsep) = ? AND YEAR(bs.tglsep) = ?
        ";
        $queryStat = $db->query($sqlStat, [$bulan_ini, $tahun_ini]);
        $stat = $queryStat->getRowArray();

        // Handle jika data kosong (agar tidak error di view saat perhitungan)
        if (!$stat) {
            $stat = [
                'total_pasien' => 0, 
                'total_inacbg' => 0, 
                'total_rs' => 0, 
                'total_selisih' => 0
            ];
        }

        // ---------------------------------------------------------
        // QUERY 2: CEK DATA PENDING (Belum ada biaya RS / Belum Import)
        // ---------------------------------------------------------
        $sqlPending = "
            SELECT COUNT(bs.no_sep) AS jum_pending
            FROM bridging_sep bs
            LEFT JOIN data_klaim dk ON bs.no_sep = dk.no_sep
            WHERE (dk.no_sep IS NULL OR dk.biaya_rs = 0 OR dk.biaya_rs IS NULL)
            AND MONTH(bs.tglsep) = ? AND YEAR(bs.tglsep) = ?
        ";
        $queryPending = $db->query($sqlPending, [$bulan_ini, $tahun_ini]);
        $pending = $queryPending->getRowArray();

        // ---------------------------------------------------------
        // QUERY 3: GRAFIK BULANAN (12 Bulan Terakhir)
        // ---------------------------------------------------------
        $sqlGrafik = "
            SELECT 
                YEAR(bs.tglsep) AS thn,
                MONTH(bs.tglsep) AS bln,
                COUNT(bs.no_sep) AS jml_pasien,
                SUM(dk.biaya_inacbg) AS total_inacbg,
                SUM(dk.biaya_rs) AS total_rs,
                SUM(dk.biaya_inacbg - dk.biaya_rs) AS total_selisih
            FROM bridging_sep bs 
            JOIN data_klaim dk ON bs.no_sep = dk.no_sep 
            GROUP BY YEAR(bs.tglsep), MONTH(bs.tglsep)
            ORDER BY thn DESC, bln DESC
            LIMIT 12
        ";
        $queryGrafik = $db->query($sqlGrafik);
        $grafik = $queryGrafik->getResultArray();

        // ---------------------------------------------------------
        // KIRIM DATA KE VIEW
        // ---------------------------------------------------------
        $data = [
            'title'     => 'Dashboard Eksekutif',
            'stat'      => $stat,
            'pending'   => $pending,
            'grafik'    => $grafik,
            'bulan_ini' => $bulan_ini,
            'tahun_ini' => $tahun_ini,
            
            // PENTING: Set filter null agar Layout Main tidak error
            'filter'    => null 
        ];

        return view('dashboard/index', $data);
    }
}