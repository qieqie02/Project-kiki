<?php

namespace App\Controllers;

use App\Models\JasaMedisModel;

class LaporanJasa extends BaseController
{
    public function index()
    {
        $model = new JasaMedisModel();
        
        // Ambil filter dari tanggal atau default hari ini
        $tgl_awal = $this->request->getGet('tgl_awal') ?? date('Y-m-d');
        $tgl_akhir = $this->request->getGet('tgl_akhir') ?? date('Y-m-d');

        $dataPasien = $model->getDataPasien($tgl_awal, $tgl_akhir);
        $laporan = [];

        foreach ($dataPasien as $p) {
            $tindakan = $model->getTindakanDokter($p['no_rawat']);
            
            // Hitung jumlah dokter yang terlibat untuk logika Konsul
            $listDokterUnik = array_unique(array_column($tindakan, 'kd_dokter'));
            $jmlDokter = count($listDokterUnik);
            
            $detailJasa = [];
            
            foreach ($tindakan as $idx => $t) {
                $nominal = 0;
                $skema = "";

                // --- LOGIKA IDENTIFIKASI: Konsultasi atau Tindakan? ---
                // (Sesuaikan kata 'Konsul' dengan nama kategori di RS Anda)
                $isKonsul = (strpos($t['nm_perawatan'], 'Konsul') !== false);

                if ($isKonsul) {
                    // --- SISI KANAN (LOGIKA KONSULTASI) ---
                    if ($jmlDokter == 1) {
                        $nominal = 40000;
                        $skema = "DPJP Tunggal";
                    } elseif ($jmlDokter == 2) {
                        $nominal = ($idx == 0) ? 30000 : 10000;
                        $skema = "Konsul 1 (30:10)";
                    } elseif ($jmlDokter == 3) {
                        $nominal = ($idx == 0) ? 20000 : 10000;
                        $skema = "Konsul 2 (20:10:10)";
                    } else {
                        $nominal = 10000;
                        $skema = "Konsul 3 (Flat 10)";
                    }
                } else {
                    // --- SISI KIRI (LOGIKA TINDAKAN & TOP UP) ---
                    if ($p['png_jawab'] == 'BPJS') {
                        $tarifInacbg = $p['tarif_inacbg'] ?? 0;
                        
                        if ($t['kd_dokter'] == $p['kd_dpjp']) {
                            // Dokter sama dengan DPJP Utama
                            $nominal = 0.25 * $tarifInacbg;
                            $skema = "Tindakan DPJP (25% INACBG)";
                        } else {
                            // Dokter Berbeda
                            $nominal = 40000 + (0.20 * $tarifInacbg);
                            $skema = "Tindakan Bersama (40k + 20%)";
                        }
                    } else {
                        // Pasien Umum/Reguler
                        $nominal = 40000;
                        $skema = "Reguler Flat";
                    }
                }

                $detailJasa[] = [
                    'nm_dokter' => $t['nm_dokter'],
                    'nm_perawatan' => $t['nm_perawatan'],
                    'skema' => $skema,
                    'nominal' => $nominal
                ];
            }

            $p['rincian'] = $detailJasa;
            $laporan[] = $p;
        }

        return view('laporan_jasa_view', [
            'laporan' => $laporan, 
            'tgl_awal' => $tgl_awal, 
            'tgl_akhir' => $tgl_akhir
        ]);
    }
}