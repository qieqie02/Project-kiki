<?php

namespace App\Controllers;

use App\Controllers\BaseController;
use App\Models\WaktuTungguModel;

class WaktuTunggu extends BaseController
{
    protected $model;

    public function __construct()
    {
        $this->model = new WaktuTungguModel();
    }

    public function index()
    {
        // 1. Ambil data Poliklinik untuk Dropdown
        // Kita gunakan Query Builder langsung di sini atau buat fungsi di model
        $db = \Config\Database::connect();
        
        $list_poli = $db->table('poliklinik')
                        ->select('kd_poli, nm_poli')
                        ->where('status', '1') // Hanya yang aktif
                        ->orderBy('nm_poli', 'ASC')
                        ->get()->getResultArray();

        // 2. Ambil data Dokter untuk Dropdown
        $list_dokter = $db->table('dokter')
                          ->select('kd_dokter, nm_dokter')
                          ->where('status', '1') // Hanya yang aktif
                          ->orderBy('nm_dokter', 'ASC')
                          ->get()->getResultArray();

        // 3. Kirim semua variabel ke View
        $data = [
            'title'       => 'Laporan Waktu Tunggu Pelayanan (SPM)',
            'tgl_awal'    => date('Y-m-d'),
            'tgl_akhir'   => date('Y-m-d'),
            'list_poli'   => $list_poli,   // INI YANG TADI KURANG
            'list_dokter' => $list_dokter  // INI JUGA
        ];

        return view('laporan/waktu_tunggu', $data);
    }

    public function getData()
    {
        if ($this->request->isAJAX()) {
            $tgl_awal  = $this->request->getPost('tgl_awal');
            $tgl_akhir = $this->request->getPost('tgl_akhir');
            $kd_poli   = $this->request->getPost('kd_poli');   
            $kd_dokter = $this->request->getPost('kd_dokter'); 

            $data = $this->model->getLaporan($tgl_awal, $tgl_akhir, $kd_poli, $kd_dokter);

            // Perhitungan Summary Global & Breakdown
            $total_tunggu_dr = 0; $count_dr = 0;
            $total_tunggu_farmasi = 0; $count_farmasi = 0;
            $breakdown = [];

            foreach ($data as $row) {
                // Filter anomali
                $isValidDr = ($row['tunggu_dokter'] > 0 && $row['tunggu_dokter'] < 480);
                $isValidFar = ($row['tunggu_farmasi'] > 0 && $row['tunggu_farmasi'] < 480);

                if ($isValidDr) {
                    $total_tunggu_dr += $row['tunggu_dokter'];
                    $count_dr++;
                }
                if ($isValidFar) {
                    $total_tunggu_farmasi += $row['tunggu_farmasi'];
                    $count_farmasi++;
                }

                // Logika Breakdown per Dokter
                $key = $row['nm_poli'] . '|' . $row['nm_dokter'];
                if (!isset($breakdown[$key])) {
                    $breakdown[$key] = [
                        'nm_poli'   => $row['nm_poli'],
                        'nm_dokter' => $row['nm_dokter'],
                        'jml_pasien'=> 0,
                        'sum_dr'    => 0, 'c_dr' => 0,
                        'sum_far'   => 0, 'c_far' => 0
                    ];
                }
                $breakdown[$key]['jml_pasien']++;
                if ($isValidDr) {
                    $breakdown[$key]['sum_dr'] += $row['tunggu_dokter'];
                    $breakdown[$key]['c_dr']++;
                }
                if ($isValidFar) {
                    $breakdown[$key]['sum_far'] += $row['tunggu_farmasi'];
                    $breakdown[$key]['c_far']++;
                }
            }

            // Rapikan data breakdown untuk dikirim ke JS
            $final_breakdown = [];
            foreach ($breakdown as $b) {
                $final_breakdown[] = [
                    'nm_poli'   => $b['nm_poli'],
                    'nm_dokter' => $b['nm_dokter'],
                    'jml_pasien'=> $b['jml_pasien'],
                    'avg_dr'    => ($b['c_dr'] > 0) ? round($b['sum_dr'] / $b['c_dr']) : 0,
                    'avg_far'   => ($b['c_far'] > 0) ? round($b['sum_far'] / $b['c_far']) : 0,
                ];
            }

            return $this->response->setJSON([
                'data'      => $data,
                'breakdown' => $final_breakdown,
                'avg'       => [
                    'dokter'  => ($count_dr > 0) ? round($total_tunggu_dr / $count_dr) : 0,
                    'farmasi' => ($count_farmasi > 0) ? round($total_tunggu_farmasi / $count_farmasi) : 0
                ],
                'token'     => csrf_hash()
            ]);
        }
    }
}