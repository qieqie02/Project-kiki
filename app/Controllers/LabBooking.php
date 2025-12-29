<?php

namespace App\Controllers;

class LabBooking extends BaseController
{
    protected $db_sik;

    public function __construct()
    {
        // Koneksi ke database (sik_real sesuai setting default .env)
        $this->db_sik = \Config\Database::connect();
    }

    public function index()
    {
        // Ambil data dokter untuk dropdown
        $data['list_dokter'] = $this->db_sik->table('dokter')
            ->select('kd_dokter, nm_dokter')
            ->where('status', '1')
            ->orderBy('nm_dokter', 'ASC')
            ->get()->getResult();

        $data['title'] = "Booking Lab";
        return view('lab/booking_v', $data);
    }

    public function getPasien()
    {
        $keyword = $this->request->getPost('keyword');
        if (!$keyword) return $this->response->setJSON([]);

        $builder = $this->db_sik->table('pasien');
        $builder->select('no_rkm_medis, nm_pasien, jk, tgl_lahir, alamat');
        $builder->groupStart()
                ->like('no_rkm_medis', $keyword)
                ->orLike('nm_pasien', $keyword)
            ->groupEnd();
        $builder->limit(10);
        
        $data = $builder->get()->getResult();
        return $this->response->setJSON($data);
    }

    public function simpan()
    {
        // Logika simpan data booking ke database
        return $this->response->setJSON(['status' => 'success', 'msg' => 'Data berhasil disimpan']);
    }
}