<?php

namespace App\Controllers;

use App\Controllers\BaseController;
use App\Models\RekapPendapatanModel;

class RekapPendapatan extends BaseController
{
    protected $model;

    public function __construct()
    {
        $this->model = new RekapPendapatanModel();
    }

    public function index()
    {
        $data = [
            'title' => 'Rekapitulasi Pendapatan Total',
            'tgl_awal' => date('Y-m-01'),
            'tgl_akhir' => date('Y-m-d')
        ];
        return view('keuangan/rekap_pendapatan', $data);
    }

    public function getData()
    {
        if ($this->request->isAJAX()) {
            $tgl_awal = $this->request->getPost('tgl_awal');
            $tgl_akhir = $this->request->getPost('tgl_akhir');

            $data = $this->model->getRekapTotal($tgl_awal, $tgl_akhir);

            return $this->response->setJSON([
                'data' => $data,
                'token' => csrf_hash()
            ]);
        }
    }
}