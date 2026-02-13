<?php

namespace App\Controllers;

use CodeIgniter\Controller;

class BridgingMonitor extends BaseController
{
    public function index()
    {
        return view('dashboard/bridging_monitor_detail', [
            'title' => 'Detailed Bridging Monitor'
        ]);
    }

    public function get_endpoints_status()
    {
        $bpjs = new \App\Libraries\BpjsApi();
        $tgl = date('Y-m-d');
        // Kartu Dummy Format Valid
        $dummyKartu = '0000000000001'; 
        
        // --- DAFTAR ENDPOINT (SEKARANG ADA 9) ---
        $endpoints = [
            // 1
            [
                'label' => 'Get Peserta',
                'url' => "/Peserta/nokartu/{$dummyKartu}/tglSEP/{$tgl}",
                'method' => 'GET'
            ],
            // 2
            [
                'label' => 'Get Diagnosa (ICD)',
                'url' => "/referensi/diagnosa/A00", 
                'method' => 'GET'
            ],
            // 3
            [
                'label' => 'Get Poli',
                'url' => "/referensi/poli/INT",
                'method' => 'GET'
            ],
            // 4
            [
                'label' => 'Get DPJP',
                'url' => "/referensi/dokter/pelayanan/2/tglPelayanan/{$tgl}/Spesialis/INT", 
                'method' => 'GET'
            ],
            // 5
            [
                'label' => 'Cari SEP (Dummy)',
                'url' => "/SEP/1234567890123456789", 
                'method' => 'GET'
            ],
            // 6
            [
                'label' => 'Get Provinsi',
                'url' => "/referensi/propinsi", 
                'method' => 'GET'
            ],
            // 7 (BARU)
            [
                'label' => 'Get Rujukan',
                'url' => "/Rujukan/Peserta/{$dummyKartu}", 
                'method' => 'GET'
            ],
            // 8 (BARU)
            [
                'label' => 'Get Riwayat Pelayanan',
                'url' => "/monitoring/HistoriPelayanan/NoKartu/{$dummyKartu}/tglMulai/{$tgl}/tglAkhir/{$tgl}", 
                'method' => 'GET'
            ],
            // 9 (BARU)
            [
                'label' => 'Get Kelas Rawat',
                'url' => "/referensi/kelasrawat", 
                'method' => 'GET'
            ],
        ];

        $results = [];

        foreach ($endpoints as $ep) {
            $start = microtime(true);
            
            $status = 'DISCONNECTED';
            $cssClass = 'danger'; 
            $msg = 'Time Out / Error';

            try {
                $res = $bpjs->request($ep['url'], $ep['method']);
                
                if (is_array($res)) {
                    if (isset($res['metaData'])) {
                        $code = $res['metaData']['code'];
                        // 200 = OK, 201 = Data Kosong (Tetap dianggap Connected)
                        if ($code == 200 || $code == 201) {
                            $status = 'CONNECTED';
                            $cssClass = 'success';
                            $msg = ($code == 200) ? 'Data OK' : 'Data Kosong (Koneksi OK)';
                        } else {
                            $status = 'CONNECTED'; 
                            $cssClass = 'warning';
                            $msg = $res['metaData']['message'] ?? 'Error BPJS';
                        }
                    } else {
                        $status = 'CONNECTED';
                        $cssClass = 'success';
                        $msg = 'Connected (Raw)';
                    }
                } else {
                    $msg = "No Response / Null";
                }

            } catch (\Exception $e) {
                $errMsg = $e->getMessage();
                if (stripos($errMsg, 'Tidak Ditemukan') !== false || stripos($errMsg, 'Data Kosong') !== false) {
                    $status = 'CONNECTED';
                    $cssClass = 'success';
                    $msg = 'Data Dummy (OK)';
                } else {
                    $msg = substr($errMsg, 0, 80); 
                }
            }

            $end = microtime(true);
            $timeMs = round(($end - $start) * 1000); 

            if ($status == 'CONNECTED' && $timeMs > 2000) {
                $cssClass = 'warning'; 
                $msg .= " (Slow)";
            }

            $results[] = [
                'label' => $ep['label'],
                'status' => $status,
                'time' => $timeMs,
                'msg' => $msg, 
                'updated' => date('H:i:s'),
                'class' => $cssClass
            ];
        }

        return $this->response->setJSON($results);
    }
}