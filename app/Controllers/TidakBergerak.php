<?php

namespace App\Controllers; // Pastikan namespace ini ada di baris paling atas

use App\Models\TidakBergerakModel;

class TidakBergerak extends BaseController // Nama class HARUS sama dengan nama file
{
    public function index() // Pastikan method bernama index dan bersifat public
    {
        $model = new TidakBergerakModel();
        
        $bulan = $this->request->getGet('bulan') ?? 3;
        $kd_bangsal = $this->request->getGet('kd_bangsal');
        $keyword = $this->request->getGet('keyword');

        $data_dead = $model->getDeadStock($bulan, $kd_bangsal, $keyword);
        
        $data = [
            'title'       => 'Obat Tidak Bergerak (Dead Stock)',
            'dead_stock'  => $data_dead,
            'slow_moving' => [], 
            'daftar_depo' => $model->getDaftarDepo(),
            'bulan'       => $bulan,
            'sel_depo'    => $kd_bangsal,
            'keyword'     => $keyword,
            'total_aset'  => array_sum(array_column($data_dead, 'nilai_aset'))
        ];

        return view('inventory/tidak_bergerak', $data);
    }
}