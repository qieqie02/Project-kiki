<?php

namespace App\Controllers;

use App\Models\KamarModel;

class BedMonitoring extends BaseController
{
    public function index()
    {
        $model = new KamarModel();
        $rekapRaw = $model->getRekapKetersediaan();
        
        $totalBed = 0;
        $totalPasienCapped = 0;
        $rekap = [];

        foreach($rekapRaw as $r) {
            $kapasitas = (int)$r['total_kapasitas'];
            $pasienRiil = (int)$r['total_pasien'];
            
            // Logika Capping: Pasien tidak boleh melebihi kapasitas
            $pasienTampil = ($pasienRiil > $kapasitas) ? $kapasitas : $pasienRiil;
            
            // Logika Matematika: Kapasitas - Pasien (Pasti Akurat)
            $tersediaTampil = $kapasitas - $pasienTampil;

            $totalBed += $kapasitas;
            $totalPasienCapped += $pasienTampil;

            // Simpan data kalkulasi ke array baru
            $r['tampil_pasien'] = $pasienTampil;
            $r['tampil_tersedia'] = $tersediaTampil;
            $rekap[] = $r;
        }

        $data = [
            'title'   => 'Live Bed Monitoring',
            'rekap'   => $rekap,
            'summary' => [
                'total'  => $totalBed,
                'pasien' => $totalPasienCapped,
                'kosong' => max(0, $totalBed - $totalPasienCapped)
            ],
            'last_update' => date('H:i')
        ];

        return view('bed_availability', $data);
    }
}