<?php

namespace App\Controllers;

use App\Controllers\BaseController;
use App\Models\ListKlaimModel;

class ListKlaim extends BaseController
{
    protected $model;

    public function __construct()
    {
        $this->model = new ListKlaimModel();
    }

    public function index()
    {
        $data = [
            'title' => 'List Klaim BPJS (Bridging)',
            'tgl_awal' => date('Y-m-d'),
            'tgl_akhir' => date('Y-m-d')
        ];
        return view('klaim/list_klaim', $data);
    }

    public function getData()
    {
        if ($this->request->isAJAX()) {
            // Ambil parameter dari POST
            $tab = $this->request->getPost('tab'); // <--- INI YANG KURANG SEBELUMNYA
            $tgl_awal = $this->request->getPost('tgl_awal');
            $tgl_akhir = $this->request->getPost('tgl_akhir');
            $keyword = $this->request->getPost('keyword');
            $limit = $this->request->getPost('limit');

            $data = [];
            if ($tab == 'ralan') {
                $data = $this->model->getRalan($tgl_awal, $tgl_akhir, $keyword, $limit);
            } else {
                $data = $this->model->getRanap($tgl_awal, $tgl_akhir, $keyword, $limit);
            }

            return $this->response->setJSON([
                'data' => $data,
                'token' => csrf_hash()
            ]);
        }
    }
}