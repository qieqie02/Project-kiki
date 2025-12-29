<?php

namespace App\Controllers;

use App\Models\DetailKlaimModel;

class DetailKlaim extends BaseController
{
    protected $model;

    public function __construct()
    {
        $this->model = new DetailKlaimModel();
    }

    public function index($noRawatEncoded)
    {
        $noRawat = str_replace('_', '/', $noRawatEncoded);
        $pasien = $this->model->getInfoPasien($noRawat);
        
        if (!$pasien) return "Data Registrasi $noRawat tidak ditemukan";

        $statusLanjut = ($pasien['status_lanjut'] == 'Ranap') ? 'Ranap' : 'Ralan';

        $data = [
            'pasien'    => $pasien,
            'tensi'     => $this->model->getTensi($noRawat),
            'billing'   => $this->model->getBillingSummary($noRawat, $statusLanjut),
            'title'     => 'Bridging E-Klaim SIMRS'
        ];

        return view('klaim/detail_klaim_view', $data);
    }

    public function get_coding_data($noRawatEncoded) 
    {
        $noRawat = str_replace('_', '/', $noRawatEncoded);
        return $this->response->setJSON([
            'diagnosa'      => $this->model->getDiagnosaKlaim($noRawat), 
            'prosedur'      => $this->model->getProsedurKlaim($noRawat), 
            'diagnosa_idrg' => $this->model->getDiagnosaIDRG($noRawat),   
            'prosedur_idrg' => $this->model->getProsedurIDRG($noRawat)    
        ]);
    }

    public function cari_icd()
    {
        $type    = $this->request->getPost('type');
        $source  = $this->request->getPost('source');
        $keyword = $this->request->getPost('keyword');
        
        $act = ($source == 'INACBG') 
               ? (($type == 'diagnosa') ? 'searchDiagnosa' : 'searchProcedure')
               : (($type == 'diagnosa') ? 'searchDiagnosisInagrouper' : 'searchProcedureInagrouper');

        $url = "http://192.168.202.37/webapps_new/inacbg_idrg_dev/index.php?act=$act&kodeDiagnosa=$keyword&kodeProcedure=$keyword";
        
        try {
            $client = \Config\Services::curlrequest();
            $response = $client->get($url, ['timeout' => 10]);
            $resArr = json_decode($response->getBody(), true);
            return $this->response->setJSON(['data' => $resArr['response']['data'] ?? []]);
        } catch (\Exception $e) {
            return $this->response->setJSON(['data' => [], 'error' => $e->getMessage()]);
        }
    }

    public function tambah_item()
    {
        $res = $this->model->simpanDiagnosa($this->request->getPost());
        return $this->response->setJSON($res);
    }

    public function hapus_item()
    {
        $res = $this->model->hapusItem(
            $this->request->getPost('no_rawat'),
            $this->request->getPost('kode'),
            $this->request->getPost('modul')
        );
        return $this->response->setJSON(['status' => $res ? 'success' : 'error']);
    }

    public function create_or_update_claim()
    {
        $payload = $this->request->getPost();
        // 1. Coba Create Claim
        $res = $this->bridge_request_internal('createClaim', $payload);
        
        // 2. Jika E2007 (Sudah ada), maka Update
        if (isset($res->metadata->error_no) && $res->metadata->error_no == 'E2007') {
            $res = $this->bridge_request_internal('updateClaim', $payload);
        }
        return $this->response->setJSON($res);
    }

    public function import_coding()
    {
        $noSep = $this->request->getPost('no_sep');
        $noRawat = $this->request->getPost('no_rawat');
        $res = $this->bridge_request_internal('importCoding', ['no_sep' => $noSep]);

        if (isset($res->metadata->code) && $res->metadata->code == 200) {
            if (!empty($res->data->diagnosa->expanded)) {
                foreach ($res->data->diagnosa->expanded as $d) {
                    $this->model->simpanDiagnosa(['no_rawat' => $noRawat, 'kode' => $d->code, 'source' => 'INACBG', 'type' => 'diagnosa']);
                }
            }
            if (!empty($res->data->procedure->expanded)) {
                foreach ($res->data->procedure->expanded as $p) {
                    $this->model->simpanDiagnosa(['no_rawat' => $noRawat, 'kode' => $p->code, 'source' => 'INACBG', 'type' => 'prosedur']);
                }
            }
            return $this->response->setJSON(['status' => 'success']);
        }
        return $this->response->setJSON(['status' => 'error', 'message' => $res->metadata->message ?? 'Gagal']);
    }

    public function bridge_proxy()
    {
        $act = $this->request->getPost('act');
        $data = json_decode($this->request->getPost('json_data'), true);
        $res = $this->bridge_request_internal($act, $data);
        return $this->response->setJSON($res);
    }

    private function bridge_request_internal($act, $data)
    {
        $nik = session()->get('nik') ?? '12345';
        $url = "http://192.168.202.37/webapps_real/inacbg_idrg_dev/index.php?act=$act&nikCoder=$nik";
        try {
            $client = \Config\Services::curlrequest();
            $response = $client->post($url, ['json' => $data, 'timeout' => 45]);
            return json_decode($response->getBody());
        } catch (\Exception $e) {
            return (object)['metadata' => (object)['code' => 500, 'message' => $e->getMessage()]];
        }
    }
}