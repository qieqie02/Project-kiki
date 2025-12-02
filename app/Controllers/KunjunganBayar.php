<?php

namespace App\Controllers;

use App\Controllers\BaseController;
use App\Models\KunjunganBayarModel;

class KunjunganBayar extends BaseController
{
    protected $model;

    public function __construct()
    {
        $this->model = new KunjunganBayarModel();
    }

    public function index()
    {
        $data = [
            'title' => 'Laporan Kunjungan per Cara Bayar',
            'tgl_awal' => date('Y-m-01'),
            'tgl_akhir' => date('Y-m-d')
        ];
        return view('laporan/kunjungan_bayar', $data);
    }

    public function getData()
    {
        if ($this->request->isAJAX()) {
            $tgl_awal = $this->request->getPost('tgl_awal');
            $tgl_akhir = $this->request->getPost('tgl_akhir');
            $jenis_rawat = $this->request->getPost('jenis_rawat'); // ralan, ranap, semua

            $data = $this->model->getLaporan($tgl_awal, $tgl_akhir, $jenis_rawat);

            // Siapkan data untuk Chart.js
            $labels = [];
            $values = [];
            $colors = []; // Opsional: Warna random

            foreach ($data as $row) {
                $labels[] = $row['cara_bayar'];
                $values[] = $row['jumlah'];
                // Generate warna random pastel
                $colors[] = 'hsl(' . rand(0, 360) . ', 70%, 80%)'; 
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