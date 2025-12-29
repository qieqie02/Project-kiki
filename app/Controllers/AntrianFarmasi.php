<?php

namespace App\Controllers;

use App\Controllers\BaseController;
use App\Models\AntrianFarmasiModel;

class AntrianFarmasi extends BaseController
{
    protected $antrianModel;

    public function __construct()
    {
        $this->antrianModel = new AntrianFarmasiModel();
        date_default_timezone_set("Asia/Bangkok");
    }

    public function index()
    {
        $data = [
            'title' => 'Display Antrian Farmasi'
        ];
        return view('antrian_farmasi/index', $data);
    }

    public function getRacikan()
    {
        // Debugging: Cek apakah model mengembalikan data
        $data['antrian'] = $this->antrianModel->getAntrianRacikan();
        return view('antrian_farmasi/partial_table', $data);
    }

    public function getNonRacikan()
    {
        $data['antrian'] = $this->antrianModel->getAntrianNonRacikan();
        return view('antrian_farmasi/partial_table', $data);
    }
}