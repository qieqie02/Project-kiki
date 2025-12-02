<?php

namespace App\Controllers;

use App\Controllers\BaseController;
use App\Models\DetailTindakanModel;

class DetailTindakan extends BaseController
{
    protected $model;

    public function __construct()
    {
        $this->model = new DetailTindakanModel();
    }

    public function index()
    {
        $data = [
            'title' => 'Detail Tindakan Pasien',
            'tgl_awal' => date('Y-m-d 00:00:00'),
            'tgl_akhir' => date('Y-m-d 23:59:59')
        ];
        return view('keuangan/detail_tindakan', $data);
    }

    public function getData()
    {
        if ($this->request->isAJAX()) {
            $tab = $this->request->getPost('tab');
            $tgl1 = $this->request->getPost('tgl1');
            $tgl2 = $this->request->getPost('tgl2');
            $status = $this->request->getPost('status');
            $keyword = $this->request->getPost('keyword');
            
            // Ambil filter tambahan
            $filter = [
                'dokter' => $this->request->getPost('kd_dokter'),
                'poli'   => $this->request->getPost('kd_poli'),
                'penjab' => $this->request->getPost('kd_penjab')
            ];

            $data = [];

            switch ($tab) {
                case 'ralan_gabung':
                    $data = $this->model->getRalanDokterParamedis($tgl1, $tgl2, $status, $keyword, $filter);
                    break;
                case 'operasi':
                    $data = $this->model->getOperasi($tgl1, $tgl2, $status, $keyword, $filter);
                    break;
                case 'ranap_gabung':
                    $data = $this->model->getRanapDokterParamedis($tgl1, $tgl2, $status, $keyword, $filter);
                    break;
                case 'radiologi':
                    $data = $this->model->getRadiologi($tgl1, $tgl2, $status, $keyword, $filter);
                    break;
                case 'laborat':
                    $data = $this->model->getLaborat($tgl1, $tgl2, $status, $keyword, $filter);
                    break;
                case 'detail_laborat':
                    $data = $this->model->getDetailLaborat($tgl1, $tgl2, $status, $keyword, $filter);
                    break;
            }

            $response = [
                'data' => $data,
                'token' => csrf_hash()
            ];

            return $this->response->setJSON($response);
        }
    }
}