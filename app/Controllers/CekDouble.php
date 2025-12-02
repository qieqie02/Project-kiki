<?php

namespace App\Controllers;

use App\Controllers\BaseController;
use App\Models\CekDoubleModel;

class CekDouble extends BaseController
{
    protected $model;

    public function __construct()
    {
        $this->model = new CekDoubleModel();
    }

    public function index()
    {
        $data = [
            'title' => 'Cek Tindakan Double Input',
            'tgl_awal' => date('Y-m-01'),
            'tgl_akhir' => date('Y-m-d')
        ];
        return view('keuangan/cek_double', $data);
    }

    // JSON: Get Data Utama (Tabel Depan)
    public function getData()
    {
        if ($this->request->isAJAX()) {
            $tab = $this->request->getPost('tab');
            $tgl1 = $this->request->getPost('tgl1');
            $tgl2 = $this->request->getPost('tgl2');
            // Pastikan nama variabel POST sama dengan di View ('kd_tindakan')
            $input_tindakan = $this->request->getPost('kd_tindakan'); 

            $data = [];
            try {
                if ($tab == 'ralan') {
                    $data = $this->model->getDoubleRalan($tgl1, $tgl2, $input_tindakan);
                } else if ($tab == 'ranap') {
                    $data = $this->model->getDoubleRanap($tgl1, $tgl2, $input_tindakan);
                } else if ($tab == 'radiologi') {
                    $data = $this->model->getDoubleRadiologi($tgl1, $tgl2, $input_tindakan);
                } else if ($tab == 'laborat') {
                    $data = $this->model->getDoubleLaborat($tgl1, $tgl2, $input_tindakan);
                }
            } catch (\Exception $e) {
                // Tangkap error SQL dan kirim ke console browser biar ketahuan
                return $this->response->setStatusCode(500)->setBody($e->getMessage());
            }

            return $this->response->setJSON([
                'data' => $data,
                'token' => csrf_hash()
            ]);
        }
    }


    // JSON: Get Detail Rows (Untuk Modal)
    public function getDetail()
    {
        if ($this->request->isAJAX()) {
            $tab = $this->request->getPost('tab');
            $no_rawat = $this->request->getPost('no_rawat');
            $kd_tindakan = $this->request->getPost('kd_tindakan');
            $kd_dokter = $this->request->getPost('kd_dokter');
            $tanggal = $this->request->getPost('tanggal');

            $data = $this->model->getDetailRows($tab, $no_rawat, $kd_tindakan, $kd_dokter, $tanggal);

            return $this->response->setJSON([
                'data' => $data,
                'token' => csrf_hash()
            ]);
        }
    }

    // JSON: Delete Item
    public function deleteItem()
    {
        if ($this->request->isAJAX()) {
            $tab = $this->request->getPost('tab');
            
            // Mapping data untuk WHERE
            // tgl_perawatan & jam_rawat akan dikonversi model sesuai nama kolom tabel (tgl_periksa/jam)
            $where = [
                'no_rawat'      => $this->request->getPost('no_rawat'),
                'kd_jenis_prw'  => $this->request->getPost('kd_jenis_prw'),
                'kd_dokter'     => $this->request->getPost('kd_dokter'),
                'tgl_perawatan' => $this->request->getPost('tgl_perawatan'), 
                'jam_rawat'     => $this->request->getPost('jam_rawat'),     
                'nip'           => $this->request->getPost('nip') 
            ];

            $hapus = $this->model->deleteItem($tab, $where);

            if ($hapus) {
                return $this->response->setJSON(['status' => 'success', 'token' => csrf_hash()]);
            } else {
                return $this->response->setJSON(['status' => 'error', 'message' => 'Gagal menghapus data', 'token' => csrf_hash()]);
            }
        }
    }
}