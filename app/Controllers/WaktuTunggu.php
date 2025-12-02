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
        $data = [
            'title' => 'Laporan Waktu Tunggu Pelayanan (SPM)',
            'tgl_awal' => date('Y-m-d'),
            'tgl_akhir' => date('Y-m-d')
        ];
        return view('laporan/waktu_tunggu', $data);
    }

    public function getData()
    {
        if ($this->request->isAJAX()) {
            $tgl_awal = $this->request->getPost('tgl_awal');
            $tgl_akhir = $this->request->getPost('tgl_akhir');
            $nm_poli = $this->request->getPost('nm_poli');     // Baru
            $nm_dokter = $this->request->getPost('nm_dokter'); // Baru

            $data = $this->model->getLaporan($tgl_awal, $tgl_akhir, $nm_poli, $nm_dokter);

            // Hitung Rata-rata
            $total_tunggu_dr = 0;
            $count_dr = 0;
            $total_tunggu_farmasi = 0;
            $count_farmasi = 0;

            foreach ($data as $row) {
                if ($row['tunggu_dokter'] > 0 && $row['tunggu_dokter'] < 480) { // Filter anomali > 8 jam
                    $total_tunggu_dr += $row['tunggu_dokter'];
                    $count_dr++;
                }
                if ($row['tunggu_farmasi'] > 0 && $row['tunggu_farmasi'] < 480) {
                    $total_tunggu_farmasi += $row['tunggu_farmasi'];
                    $count_farmasi++;
                }
            }

            $avg_dr = ($count_dr > 0) ? round($total_tunggu_dr / $count_dr) : 0;
            $avg_farmasi = ($count_farmasi > 0) ? round($total_tunggu_farmasi / $count_farmasi) : 0;

            return $this->response->setJSON([
                'data' => $data,
                'avg' => [
                    'dokter' => $avg_dr,
                    'farmasi' => $avg_farmasi
                ],
                'token' => csrf_hash()
            ]);
        }
    }
}