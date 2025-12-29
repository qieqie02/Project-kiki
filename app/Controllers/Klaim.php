<?php

namespace App\Controllers;

use App\Controllers\BaseController;
use App\Models\KlaimModel;

class Klaim extends BaseController
{
    protected $klaimModel;

    public function __construct()
    {
        $this->klaimModel = new KlaimModel();
    }

    public function index()
    {
        // Ambil Parameter Filter
        $tglAwal  = $this->request->getVar('tgl_awal') ?? date('Y-m-d');
        $tglAkhir = $this->request->getVar('tgl_akhir') ?? date('Y-m-d');
        $keyword  = $this->request->getVar('keyword');
        $kdPoli   = $this->request->getVar('kd_poli');
        $limit    = $this->request->getVar('limit') ?? 100;
        $activeTab = $this->request->getVar('tab') ?? 'ralan';

        $data = [
            'title'     => 'List Klaim INA-CBGs',
            'tgl_awal'  => $tglAwal,
            'tgl_akhir' => $tglAkhir,
            'keyword'   => $keyword,
            'kd_poli'   => $kdPoli,
            'limit'     => $limit,
            'tab'       => $activeTab,
            'list_poli' => $this->klaimModel->getPoli(),
            'ralan'     => [],
            'ranap'     => []
        ];

        // Load Data Berdasarkan Tab Aktif untuk Efisiensi
        if ($activeTab == 'ralan') {
            $data['ralan'] = $this->klaimModel->getRalan($tglAwal, $tglAkhir, $keyword, $kdPoli, $limit);
        } else {
            $data['ranap'] = $this->klaimModel->getRanap($tglAwal, $tglAkhir, $keyword, $limit);
        }

        return view('klaim/index', $data);
    }
}