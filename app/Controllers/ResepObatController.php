<?php

namespace App\Controllers;

class ResepObatController extends BaseController
{
    public function index()
    {
        return view('resep_obat/index');
    }

    public function search()
    {
        $no_rkm_medis = $this->request->getPost('no_rkm_medis');
        $tanggal      = $this->request->getPost('tanggal'); // Ambil filter tanggal
        
        $db = \Config\Database::connect();
        $builder = $db->table('resep_obat r')
            ->select('r.no_resep, r.tgl_peresepan, r.jam_peresepan, r.no_rawat, r.kd_dokter as kd_dokter_resep,
                    reg.no_rkm_medis, p.nm_pasien, reg.tgl_registrasi,
                    reg.kd_dokter as kd_dokter_reg, 
                    d1.nm_dokter as nm_dokter_resep, 
                    d2.nm_dokter as nm_dokter_reg')
            ->join('reg_periksa reg', 'reg.no_rawat = r.no_rawat')
            ->join('pasien p', 'p.no_rkm_medis = reg.no_rkm_medis')
            ->join('dokter d1', 'd1.kd_dokter = r.kd_dokter', 'left')
            ->join('dokter d2', 'd2.kd_dokter = reg.kd_dokter', 'left');

        // Jika No RM diisi, filter berdasarkan RM
        if (!empty($no_rkm_medis)) {
            $builder->where('reg.no_rkm_medis', $no_rkm_medis);
        }

        // Jika Tanggal diisi, filter berdasarkan Tgl Registrasi
        if (!empty($tanggal)) {
            $builder->where('reg.tgl_registrasi', $tanggal);
        }

        $data = $builder->orderBy('r.tgl_peresepan', 'DESC')->get()->getResult();

        if ($data) {
            return $this->response->setJSON(['status' => 'success', 'data' => $data]);
        } else {
            return $this->response->setJSON(['status' => 'error', 'message' => 'Data tidak ditemukan pada kriteria tersebut.']);
        }
    }

    public function get_dokter_ajax()
    {
        $search = $this->request->getPost('search');
        $db = \Config\Database::connect();
        $dokter = $db->table('dokter')
            ->select('kd_dokter, nm_dokter')
            ->like('nm_dokter', $search)
            ->limit(10)
            ->get()
            ->getResult();
        
        return $this->response->setJSON($dokter);
    }

    public function update()
    {
        $no_resep = $this->request->getPost('no_resep');
        $kd_dokter_baru = $this->request->getPost('kd_dokter_baru');

        $db = \Config\Database::connect();
        $cekDokter = $db->table('dokter')->where('kd_dokter', $kd_dokter_baru)->get()->getRow();

        if (!$cekDokter) {
            return $this->response->setJSON(['status' => 'error', 'message' => 'Kode Dokter tidak valid.']);
        }

        $db->table('resep_obat')
           ->where('no_resep', $no_resep)
           ->update(['kd_dokter' => $kd_dokter_baru]);

        return $this->response->setJSON(['status' => 'success', 'message' => 'Dokter Resep berhasil diubah menjadi ' . $cekDokter->nm_dokter]);
    }
}