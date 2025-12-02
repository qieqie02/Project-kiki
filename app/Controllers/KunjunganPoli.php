<?php

namespace App\Controllers;

use App\Controllers\BaseController;
use App\Models\KunjunganPoliModel;

class KunjunganPoli extends BaseController
{
    protected $model;

    public function __construct()
    {
        $this->model = new KunjunganPoliModel();
    }

    public function index()
    {
        $data = [
            'title' => 'Laporan Kunjungan Per Poli/Ruangan',
            'tgl_awal' => date('Y-m-01'),
            'tgl_akhir' => date('Y-m-d')
        ];
        return view('laporan/kunjungan_poli', $data);
    }

    public function getData()
    {
        if ($this->request->isAJAX()) {
            $tgl_awal = $this->request->getPost('tgl_awal');
            $tgl_akhir = $this->request->getPost('tgl_akhir');
            $jenis = $this->request->getPost('jenis'); // 'ralan' atau 'ranap'

            $data = [];
            if ($jenis == 'ralan') {
                $data = $this->model->getLaporanRajal($tgl_awal, $tgl_akhir);
            } else {
                $data = $this->model->getLaporanRanap($tgl_awal, $tgl_akhir);
            }

            // Data Chart
            $labels = [];
            $values = [];
            $colors = [];
            foreach ($data as $row) {
                $labels[] = ($jenis == 'ralan') ? $row['nm_poli'] : $row['nm_bangsal'];
                $values[] = $row['jumlah'];
                $colors[] = 'hsl(' . rand(0, 360) . ', 60%, 70%)';
            }

            return $this->response->setJSON([
                'data' => $data,
                'chart' => [
                    'labels' => $labels,
                    'datasets' => [[
                        'label' => 'Jumlah Pasien',
                        'data' => $values,
                        'backgroundColor' => $colors
                    ]]
                ],
                'token' => csrf_hash()
            ]);
        }
    }
}