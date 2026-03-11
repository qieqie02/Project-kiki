<?php

namespace App\Controllers;

class PermintaanLabController extends BaseController
{
    protected $db;

    public function __construct() {
        $this->db = \Config\Database::connect();
    }

    public function index() {
        return view('permintaan_lab/index');
    }

    public function search() {
        $rm = $this->request->getPost('no_rkm_medis');
        $tgl = $this->request->getPost('tanggal');

        $builder = $this->db->table('permintaan_lab l')
            ->select('l.no_permintaan, l.no_rawat, l.tgl_permintaan, l.dokter_perujuk as kd_lab, 
                      reg.kd_dokter as kd_reg, d1.nm_dokter as nm_lab, d2.nm_dokter as nm_reg, 
                      reg.no_rkm_medis, p.nm_pasien')
            ->join('reg_periksa reg', 'reg.no_rawat = l.no_rawat')
            ->join('pasien p', 'p.no_rkm_medis = reg.no_rkm_medis')
            ->join('dokter d1', 'd1.kd_dokter = l.dokter_perujuk', 'left')
            ->join('dokter d2', 'd2.kd_dokter = reg.kd_dokter', 'left');

        if ($rm) $builder->where('reg.no_rkm_medis', $rm);
        if ($tgl) $builder->where('reg.tgl_registrasi', $tgl);

        $data = $builder->orderBy('l.tgl_permintaan', 'DESC')->get()->getResult();

        if ($data) {
            return $this->response->setJSON(['status' => 'success', 'data' => $data]);
        } else {
            return $this->response->setJSON(['status' => 'error', 'message' => 'Data tidak ditemukan.']);
        }
    }

    public function update() {
        $no = $this->request->getPost('no_permintaan');
        $kd = $this->request->getPost('kd_dokter_baru');
        
        $this->db->table('permintaan_lab')
                 ->where('no_permintaan', $no)
                 ->update(['dokter_perujuk' => $kd]);

        return $this->response->setJSON(['status' => 'success', 'message' => 'Dokter Perujuk Berhasil Diubah']);
    }

    public function get_dokter_ajax() {
        $search = $this->request->getPost('search');
        $data = $this->db->table('dokter')->select('kd_dokter, nm_dokter')->like('nm_dokter', $search)->limit(10)->get()->getResult();
        return $this->response->setJSON($data);
    }
}