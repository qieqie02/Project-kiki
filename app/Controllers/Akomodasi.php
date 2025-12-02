<?php

namespace App\Controllers;

use App\Controllers\BaseController;
use App\Models\AkomodasiModel;

class Akomodasi extends BaseController
{
    protected $model;

    public function __construct()
    {
        $this->model = new AkomodasiModel();
    }

    public function index()
    {
        $data = [
            'title' => 'Laporan Biaya Akomodasi Rawat Inap',
            'tgl_awal' => date('Y-m-01'),
            'tgl_akhir' => date('Y-m-d')
        ];
        return view('keuangan/akomodasi', $data);
    }

    public function getData()
    {
        if ($this->request->isAJAX()) {
            $tgl_awal = $this->request->getPost('tgl_awal');
            $tgl_akhir = $this->request->getPost('tgl_akhir');

            $data = $this->model->getLaporanAkomodasi($tgl_awal, $tgl_akhir);

            return $this->response->setJSON([
                'data' => $data,
                'token' => csrf_hash()
            ]);
        }
    }
}