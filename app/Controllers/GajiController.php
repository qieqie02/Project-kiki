<?php

namespace App\Controllers;

use App\Models\GajiModel;
use PhpOffice\PhpSpreadsheet\IOFactory;
use Dompdf\Dompdf;
use Dompdf\Options;

class GajiController extends BaseController
{
    protected $gajiModel;
    protected $db;

    public function __construct()
    {
        $this->gajiModel = new GajiModel();
        $this->db = \Config\Database::connect();
    }

    /**
     * Tampilan Utama Manajemen Gaji
     */
    public function index()
    {
        $periode = $this->request->getGet('periode');
        $kategori = $this->request->getGet('kategori');
        
        $data = [
            'title' => 'Manajemen Gaji & Slip',
            'gaji'  => $this->gajiModel->getGajiLengkap($periode, $kategori),
            'periode_filter' => $periode
        ];
        return view('gaji/index', $data);
    }

    public function import_view()
    {
        return view('gaji/import', ['title' => 'Import Data Gaji']);
    }

    /**
     * Proses Import Excel
     */
    public function importExcel()
    {
        $bulan = $this->request->getPost('bulan');
        $tahun = $this->request->getPost('tahun');
        $periode = "$bulan $tahun";
        
        $file = $this->request->getFile('file_excel');
        if (!$file || !$file->isValid()) {
            return redirect()->back()->with('error', 'File tidak valid.');
        }

        try {
            $spreadsheet = \PhpOffice\PhpSpreadsheet\IOFactory::load($file->getTempName());
            $dataSheet = $spreadsheet->getActiveSheet()->toArray();

            $this->db->transStart(); // Mulai transaksi

            foreach ($dataSheet as $key => $row) {
                // Skip baris 1 (header) dan pastikan kolom nama & rekening tidak kosong
                if ($key == 0 || empty($row[1]) || empty($row[2])) continue;

                $nomor_rekening = trim($row[2]);

                // 1. Update/Insert Tabel Master
                // Pastikan kolom-kolom ini ada di tabel 'pegawai_jasa'
                $this->db->table('pegawai_jasa')->replace([
                    'nomor_rekening'  => $nomor_rekening,
                    'kategori_staf'   => $row[0] ?? '-',
                    'nama_pegawai'    => $row[1],
                    'nama_bank'       => $row[3] ?? '-',
                    'golongan_status' => $row[4] ?? '-'
                ]);

                // 2. Helper pembersih angka (mendukung format desimal Indonesia)
                $clean = function($v) {
                    if ($v === null || $v === '') return 0;
                    $val = str_replace('.', '', $v); // Hapus titik ribuan
                    $val = str_replace(',', '.', $val); // Ubah koma desimal jadi titik
                    return is_numeric($val) ? (float)$val : 0;
                };

                // 3. Insert Tabel Transaksi
                $this->gajiModel->insert([
                    'nomor_rekening'     => $nomor_rekening,
                    'periode_bulan'      => $periode,
                    'jasa_bruto'         => $clean($row[5]),
                    'pajak_pph21'        => $clean($row[6]),
                    'pot_bank_bjb'       => $clean($row[7]),
                    'pot_koperasi'       => $clean($row[8]),
                    'pot_lainnya'        => $clean($row[9]),
                    'pot_bendahara'      => $clean($row[10]),
                    'sharing_penerimaan' => $clean($row[11]),
                    'pot_lkm'            => $clean($row[12]),
                    'pot_ambulance'      => $clean($row[13]),
                    'pot_kas_idi'        => $clean($row[14]),
                    'pot_bpjs_1persen'   => $clean($row[15]),
                    'pot_bpr_lpk'        => $clean($row[16]),
                    'jasa_diambil'       => $clean($row[17]),
                    'total_potongan'     => $clean($row[18]),
                    'jumlah_bersih'      => $clean($row[19]),
                    'keterangan'         => $row[20] ?? '',
                    'is_email_sent'      => 0
                ]);
            }
            
            $this->db->transComplete(); // Selesaikan transaksi

            if ($this->db->transStatus() === FALSE) {
                return redirect()->back()->with('error', 'Gagal memproses transaksi database.');
            }

            return redirect()->to('/gaji')->with('success', "Import Data Periode $periode Berhasil.");
            
        } catch (\Exception $e) {
            return redirect()->back()->with('error', 'Kesalahan Sistem: ' . $e->getMessage());
        }
    }

    /**
     * Private Function: Eksekusi Kirim Email + Generate PDF
     */
    private function executeSendEmail($row)
    {
        $emailService = \Config\Services::email();
        
        // Konfigurasi SMTP (Sebaiknya pindahkan ke App/Config/Email.php)
        $config = [
            'protocol'     => 'smtp',
            'SMTPHost'     => 'smtp.gmail.com',
            'SMTPUser'     => 'rsudadjidarmo52@gmail.com',
            'SMTPPass'     => 'cwfogrlpnagitdlr', 
            'SMTPPort'     => 465,
            'SMTPCrypto'   => 'ssl',
            'mailType'     => 'html',
            'newline'      => "\r\n",
            'CRLF'         => "\r\n",
            'SMTPTimeout'  => 60,
        ];

        $emailService->initialize($config);
        $emailService->clear(true);

        try {
            // 1. Generate PDF
            $options = new Options();
            $options->set('isRemoteEnabled', true);
            $dompdf = new Dompdf($options);
            
            $html = view('gaji/slip_pdf', ['row' => $row]);
            $dompdf->loadHtml($html);
            $dompdf->setPaper('A5', 'landscape');
            $dompdf->render();
            $pdfOutput = $dompdf->output();

            // 2. Set Konten Email
            $emailService->setFrom('rsudadjidarmo52@gmail.com', 'Bendahara RSUD Ajidarmo');
            $emailService->setTo($row['email']);
            $emailService->setSubject("Slip Jasa Pelayanan - " . $row['periode_bulan']);
            
            $message = "<h3>Halo, " . $row['nama_pegawai'] . "</h3>";
            $message .= "<p>Berikut terlampir rincian Jasa Pelayanan Anda untuk periode <b>" . $row['periode_bulan'] . "</b>.</p>";
            $message .= "<p>Terima kasih.<br><b>Sistem Informasi Keuangan RSUD Ajidarmo</b></p>";
            
            $emailService->setMessage($message);

            // 3. Attach PDF
            $filename = "Slip_Jasa_" . str_replace(' ', '_', $row['nama_pegawai']) . ".pdf";
            $emailService->attach($pdfOutput, 'attachment', $filename, 'application/pdf');

            if ($emailService->send()) {
                // Update status di database jika berhasil
                $this->db->table('pembayaran_jasa')->where('id', $row['id'])->update(['is_email_sent' => 1]);
                return ['status' => true];
            } else {
                return ['status' => false, 'debug' => $emailService->printDebugger()];
            }
        } catch (\Exception $e) {
            return ['status' => false, 'debug' => $e->getMessage()];
        }
    }

    /**
     * Kirim Email Perorangan
     */
    public function kirimEmail($id)
    {
        $row = $this->gajiModel->getGajiLengkapByID($id);
        if (!$row) {
            return redirect()->to('/gaji')->with('error', 'Data tidak ditemukan.');
        }

        if (empty($row['email']) || $row['email'] == '-') {
            return redirect()->to('/gaji')->with('error', "Email untuk {$row['nama_pegawai']} kosong!");
        }

        $result = $this->executeSendEmail($row);

        if ($result['status']) {
            // Gunakan pesan singkat yang bersih dari karakter aneh
            return redirect()->to('/gaji')->with('success', "Email terkirim ke " . $row['email']);
        } else {
            return redirect()->to('/gaji')->with('error', "Gagal mengirim email.");
        }
    }

    /**
     * Kirim Email Massal (Batch)
     */
    public function kirimEmailBatch()
    {
        ini_set('max_execution_time', 0); 
        ini_set('memory_limit', '1024M');

        $periode = $this->request->getGet('periode');
        $kategori = $this->request->getGet('kategori');

        if (empty($periode)) {
            return redirect()->back()->with('error', 'Silakan pilih periode terlebih dahulu.');
        }

        $listData = $this->gajiModel->getGajiLengkap($periode, $kategori);
        
        if (empty($listData)) {
            return redirect()->back()->with('error', "Tidak ada data pada periode $periode.");
        }

        $berhasil = 0;
        $gagal = 0;
        $total = count($listData);

        foreach ($listData as $row) {
            if (!empty($row['email']) && $row['email'] != '-') {
                $res = $this->executeSendEmail($row);
                if ($res['status']) $berhasil++; else $gagal++;
            } else {
                $gagal++;
            }
            usleep(300000); // Jeda 0.3 detik
        }

        // Simpan pesan rekap ke flashdata
        if ($gagal > 0) {
            session()->setFlashdata('error', "Laporan Pengiriman: $berhasil Berhasil, $gagal Gagal (Total $total data).");
        } else {
            session()->setFlashdata('success', "Sukses! Seluruh slip ($total data) berhasil dikirim via email.");
        }

        return redirect()->to('/gaji');
    }

    /**
     * Cetak PDF Satuan
     */
    public function cetakSlip($id)
    {
        $row = $this->gajiModel->getGajiLengkapByID($id);
        if (!$row) return "Data tidak ditemukan.";

        $dompdf = new Dompdf();
        $dompdf->loadHtml(view('gaji/slip_pdf', ['row' => $row]));
        $dompdf->setPaper('A5', 'landscape');
        $dompdf->render();
        
        return $dompdf->stream("Slip_{$row['nama_pegawai']}.pdf", ["Attachment" => false]);
    }

    /**
     * Cetak PDF Massal (Gabungan)
     */
    public function cetakBatch()
    {
        ini_set('memory_limit', '1024M');
        set_time_limit(0);

        $periode = $this->request->getGet('periode');
        $kategori = $this->request->getGet('kategori');
        $data = $this->gajiModel->getGajiLengkap($periode, $kategori);
        
        $html = '<style>.page-break { page-break-after: always; }</style>';
        foreach ($data as $index => $r) { 
            $html .= view('gaji/slip_pdf', ['row' => $r]);
            // Tambahkan pemisah halaman kecuali di baris terakhir
            if ($index < count($data) - 1) {
                $html .= '<div class="page-break"></div>';
            }
        }
        
        $dompdf = new Dompdf();
        $dompdf->loadHtml($html);
        $dompdf->setPaper('A5', 'landscape');
        $dompdf->render();
        
        return $dompdf->stream("Batch_Slip_$periode.pdf", ["Attachment" => false]);
    }

    public function delete($id) 
    { 
        $this->gajiModel->delete($id); 
        return redirect()->to('/gaji')->with('success', 'Data berhasil dihapus.'); 
    }

    public function truncate() 
    { 
        $this->db->table('pembayaran_jasa')->truncate(); 
        return redirect()->to('/gaji/import')->with('success', 'Semua data transaksi telah dibersihkan.'); 
    }

        /**
     * Mengambil daftar ID untuk diproses AJAX Batch
     */
    public function getBatchIds()
    {
        $periode = $this->request->getGet('periode');
        $kategori = $this->request->getGet('kategori');

        $builder = $this->db->table('pembayaran_jasa')
            ->select('pembayaran_jasa.id')
            ->join('pegawai_jasa', 'pegawai_jasa.nomor_rekening = pembayaran_jasa.nomor_rekening')
            ->where('pembayaran_jasa.periode_bulan', $periode);

        if (!empty($kategori)) {
            $builder->where('pegawai_jasa.kategori_staf', $kategori);
        }

        $data = $builder->get()->getResultArray();
        $ids = array_column($data, 'id');

        return $this->response->setJSON([
            'status' => true,
            'ids'    => $ids
        ]);
    }

    /**
     * Worker untuk kirim email via AJAX
     */
    public function kirimEmailAjax($id)
    {
        $row = $this->gajiModel->getGajiLengkapByID($id);
        
        if (!$row) {
            return $this->response->setJSON(['status' => false, 'message' => 'Data tidak ditemukan']);
        }

        if (empty($row['email']) || $row['email'] == '-') {
            return $this->response->setJSON([
                'status' => false, 
                'nama' => $row['nama_pegawai'], 
                'message' => 'Email belum diisi'
            ]);
        }

        $result = $this->executeSendEmail($row);

        return $this->response->setJSON([
            'status' => $result['status'],
            'nama'   => $row['nama_pegawai'],
            'email'  => $row['email'],
            'message' => $result['status'] ? 'Sukses' : 'SMTP Error'
        ]);
    }
}