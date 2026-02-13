<?php
namespace App\Controllers;
use App\Models\PegawaiModel;

class PegawaiController extends BaseController {
    protected $pegawaiModel;

    public function __construct() {
        $this->pegawaiModel = new PegawaiModel();
    }

    public function index() {
        $data = [
            'title' => 'Master Data Pegawai',
            'pegawai' => $this->pegawaiModel->findAll()
        ];
        return view('pegawai/index', $data);
    }

    public function update()
    {
        // 1. Tangkap nomor rekening sebagai kunci (WHERE)
        $rekening = $this->request->getPost('nomor_rekening');

        // 2. Siapkan data yang akan diubah
        $data = [
            'nama_pegawai'    => $this->request->getPost('nama_pegawai'),
            'nama_bank'       => $this->request->getPost('nama_bank'),
            'golongan_status' => $this->request->getPost('golongan_status'),
            'kategori_staf'   => $this->request->getPost('kategori_staf'),
            'email'           => $this->request->getPost('email'),
        ];

        // 3. Eksekusi update
        // Parameter pertama adalah ID (nomor_rekening), parameter kedua adalah datanya
        if ($this->pegawaiModel->update($rekening, $data)) {
            return redirect()->to('/pegawai')->with('success', 'Data pegawai berhasil diupdate.');
        } else {
            return redirect()->back()->with('error', 'Gagal mengupdate data.');
        }
    }

    public function delete($nomor_rekening)
    {
        // Hapus berdasarkan nomor_rekening sebagai primary key
        $this->pegawaiModel->delete($nomor_rekening);
        return redirect()->to('/pegawai')->with('success', 'Data pegawai berhasil dihapus.');
    }
}