<?php

namespace App\Controllers;

use App\Models\DaruratStokModel;

class DaruratStok extends BaseController
{
    public function index()
    {
        $model = new DaruratStokModel();
        $keyword = $this->request->getGet('keyword');
        $kd_bangsal = $this->request->getGet('kd_bangsal');
        
        $data = [
            'title'       => 'Monitoring Darurat Stok',
            'stok'        => $model->getDaruratStok($keyword, $kd_bangsal),
            'daftar_depo' => $model->getDaftarDepo(),
            'sel_depo'    => $kd_bangsal,
            'keyword'     => $keyword
        ];

        return view('inventory/darurat_stok', $data);
    }
}