<?php

namespace App\Controllers;

use App\Controllers\BaseController;
use App\Models\DetailKlaimModel;

class DetailKlaim extends BaseController
{
    protected $model;
    
    // URL API Webservice Bridging INACBG (PHP Native)
    protected $apiUrl = 'http://192.168.1.100/webapps/inacbg_idrg_dev/index.php'; 

    public function __construct()
    {
        $this->model = new DetailKlaimModel();
    }

    /**
     * Menampilkan Halaman Detail Klaim
     * URL: /detailklaim/2023_10_01_000001
     */
    public function index($no_rawat_safe)
    {
        // 1. Kembalikan format '_' menjadi '/'
        $no_rawat = str_replace('_', '/', $no_rawat_safe);

        // 2. Ambil Data Pasien dari Model
        $pasien = $this->model->getInfoPasien($no_rawat);

        // 3. Validasi Data
        if (!$pasien) {
            return redirect()->to(base_url('listklaim'))
                             ->with('error', 'Data rawat tidak ditemukan: ' . $no_rawat);
        }

        // 4. Siapkan Data untuk View
        $data = [
            'title' => 'Detail Klaim INACBG',
            'pasien' => $pasien,
            'diagnosa' => $this->model->getDiagnosa($no_rawat),
            'prosedur' => $this->model->getProsedur($no_rawat),
            
            // Ambil List Dokter untuk Dropdown
            'list_dokter' => $this->model->getListDokter(),
            
            // Ambil NIK Coder dari Session Login
            'nik_coder' => session()->get('nik_user') ?? '123456789' 
        ];

        return view('klaim/detail_klaim', $data);
    }

    /**
     * Hitung Billing Lokal (AJAX)
     */
    public function hitungBilling()
    {
        if ($this->request->isAJAX()) {
            $no_rawat = $this->request->getPost('no_rawat');
            $status_lanjut = $this->request->getPost('status_lanjut');

            $billing = $this->model->getBillingSummary($no_rawat, $status_lanjut);
            
            // Sertakan token CSRF baru
            $billing['token'] = csrf_hash();
            
            return $this->response->setJSON($billing);
        }
    }

    /**
     * Proxy Request ke Web Service INACBG (AJAX)
     */
    public function bridgeRequest()
    {
        if ($this->request->isAJAX()) {
            $act = $this->request->getPost('act');
            $nikCoder = $this->request->getPost('nik_coder');
            $payload = $this->request->getPost('payload');

            $client = \Config\Services::curlrequest();

            try {
                $response = $client->request('POST', $this->apiUrl, [
                    'query' => [
                        'act' => $act,
                        'nikCoder' => $nikCoder
                    ],
                    'headers' => [
                        'Content-Type' => 'application/json'
                    ],
                    'body' => $payload,
                    'http_errors' => false,
                    'timeout' => 30
                ]);

                $jsonResponse = json_decode($response->getBody(), true);
                $jsonResponse['token'] = csrf_hash(); // Token baru

                return $this->response->setJSON($jsonResponse);

            } catch (\Exception $e) {
                return $this->response->setJSON([
                    'metadata' => ['code' => 500, 'message' => 'Koneksi Gagal: ' . $e->getMessage()],
                    'token' => csrf_hash()
                ]);
            }
        }
    }

    /**
     * Cari ICD-10 / ICD-9 (AJAX)
     */
    public function cari_icd()
    {
        if ($this->request->isAJAX()) {
            $type = $this->request->getPost('type');
            $keyword = $this->request->getPost('keyword');

            if ($type == 'diagnosa') {
                $data = $this->model->cariPenyakit($keyword);
            } else {
                $data = $this->model->cariProsedur($keyword);
            }

            return $this->response->setJSON([
                'data' => $data,
                'token' => csrf_hash()
            ]);
        }
    }

    /**
     * Simpan Diagnosa/Prosedur (AJAX)
     */
    public function tambah_item()
    {
        if ($this->request->isAJAX()) {
            $no_rawat = $this->request->getPost('no_rawat');
            $type = $this->request->getPost('type');
            $code = $this->request->getPost('code');
            $status = $this->request->getPost('status'); 

            $success = false;
            $msg = '';

            if ($type == 'diagnosa') {
                if ($this->model->cekDuplikasiDiagnosa($no_rawat, $code)) {
                    $msg = 'Diagnosa sudah ada.';
                } else {
                    $prioritas = $this->model->getNextPrioritasDiagnosa($no_rawat);
                    $success = $this->model->insertDiagnosa($no_rawat, $code, $status, $prioritas);
                }
            } else {
                if ($this->model->cekDuplikasiProsedur($no_rawat, $code)) {
                    $msg = 'Prosedur sudah ada.';
                } else {
                    $prioritas = $this->model->getNextPrioritasProsedur($no_rawat);
                    $success = $this->model->insertProsedur($no_rawat, $code, $status, $prioritas);
                }
            }

            return $this->response->setJSON([
                'status' => $success ? 'success' : 'error',
                'message' => $msg,
                'token' => csrf_hash()
            ]);
        }
    }

    /**
     * Hapus Diagnosa/Prosedur (AJAX)
     */
    public function hapus_item()
    {
        if ($this->request->isAJAX()) {
            $no_rawat = $this->request->getPost('no_rawat');
            $type = $this->request->getPost('type');
            $code = $this->request->getPost('code');

            if ($type == 'diagnosa') {
                $this->model->deleteDiagnosa($no_rawat, $code);
            } else {
                $this->model->deleteProsedur($no_rawat, $code);
            }

            return $this->response->setJSON(['token' => csrf_hash()]);
        }
    }
}