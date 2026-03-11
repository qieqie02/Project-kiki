<?php

namespace App\Controllers;

use App\Models\BridgingSepModel;
use CodeIgniter\Controller;

class BridgingSepController extends BaseController
{
    protected $sepModel;

    public function __construct()
    {
        $this->sepModel = new BridgingSepModel();
    }

    public function index()
    {
        return view('bridging_sep/index');
    }

    public function search()
        {
            $no_sep = $this->request->getPost('no_sep');
            
            $db = \Config\Database::connect();
            $data = $db->table('bridging_sep b')
                ->select('b.*, 
                        r.no_reg, r.tgl_registrasi, r.jam_reg, r.stts, r.status_lanjut, r.kd_pj, r.no_rkm_medis,
                        p.nm_pasien, p.tgl_lahir, p.jk, p.alamat')
                ->join('reg_periksa r', 'r.no_rawat = b.no_rawat', 'left')
                ->join('pasien p', 'p.no_rkm_medis = r.no_rkm_medis', 'left') // Join ke tabel pasien
                ->where('b.no_sep', $no_sep)
                ->get()
                ->getRow();

            if ($data) {
                return $this->response->setJSON([
                    'status' => 'success',
                    'data'   => $data
                ]);
            } else {
                return $this->response->setJSON([
                    'status'  => 'error',
                    'message' => 'Data SEP tidak ditemukan.'
                ]);
            }
        }
    

    public function update()
    {
        $no_sep = $this->request->getPost('no_sep');
        $no_rawat_baru = $this->request->getPost('no_rawat_baru');

        if (empty($no_sep) || empty($no_rawat_baru)) {
            return $this->response->setJSON(['status' => 'error', 'message' => 'Data tidak lengkap.']);
        }

        // Cek apakah No Rawat baru ada di tabel reg_periksa (karena ada Foreign Key)
        $db = \Config\Database::connect();
        $cekRawat = $db->table('reg_periksa')->where('no_rawat', $no_rawat_baru)->get()->getRow();

        if (!$cekRawat) {
            return $this->response->setJSON([
                'status' => 'error', 
                'message' => 'No. Rawat baru tidak terdaftar di sistem (reg_periksa).'
            ]);
        }

        try {
            $this->sepModel->update($no_sep, ['no_rawat' => $no_rawat_baru]);
            return $this->response->setJSON(['status' => 'success', 'message' => 'No. Rawat berhasil diperbarui.']);
        } catch (\Exception $e) {
            return $this->response->setJSON(['status' => 'error', 'message' => $e->getMessage()]);
        }
    }
}