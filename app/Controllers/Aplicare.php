<?php

namespace App\Controllers;

use App\Controllers\BaseController;

class Aplicare extends BaseController
{
    protected $db;
    protected $client;

    public function __construct()
    {
        $this->db = \Config\Database::connect();
        // Menggunakan library CURL bawaan CI4
        $this->client = \Config\Services::curlrequest();
    }

    public function index()
    {
        return view('aplicare/sync_view');
    }

    public function get_kamar_list()
    {
        $sqlKamar = "SELECT 
                        akk.kode_kelas_aplicare, 
                        akk.kd_bangsal, 
                        b.nm_bangsal, 
                        akk.kelas 
                     FROM aplicare_ketersediaan_kamar akk 
                     INNER JOIN bangsal b ON akk.kd_bangsal = b.kd_bangsal";
        
        $data = $this->db->query($sqlKamar)->getResultArray();
        return $this->response->setJSON($data);
    }

    public function sync_single_room()
    {
        $kamar = $this->request->getPost();
        
        if (!$kamar || !isset($kamar['kd_bangsal'])) {
            return $this->response->setJSON(['status' => 'error', 'message' => 'Data invalid']);
        }

        // =========================================================================
        // 1. KONFIGURASI BRIDGING (SESUAIKAN DISINI)
        // =========================================================================
        
        $consId     = "18649"; 
        $secretKey  = "4gE4945336"; 
        
        // --- PILIH SALAH SATU URL (UNCOMMENT YANG DIPAKAI) ---

        // A. URL DEVELOPMENT (WAJIB DIPAKAI JIKA DI LAPTOP/XAMPP/WIFI BIASA)
        //$baseUrl = "https://dvlp.bpjs-kesehatan.go.id:8888/aplicarews";

        // B. URL PRODUCTION (HANYA BISA DARI SERVER RS DENGAN IP TERDAFTAR)
        // Sesuai dokumentasi Anda: menggunakan path 'aplicarews'
        $baseUrl = "https://api.bpjs-kesehatan.go.id/aplicarews";
        
        // =========================================================================

        // Ambil Kode PPK
        $querySetting = $this->db->query("SELECT kode_ppk FROM setting LIMIT 1");
        $rowSetting   = $querySetting->getRow();
        $kodePpk      = $rowSetting ? $rowSetting->kode_ppk : ''; 

        // Validasi Kode PPK
        if (empty($kodePpk) || $kodePpk == '0000000' || $kodePpk == '-') {
             return $this->response->setJSON([
                'status' => 'failed',
                'bpjs_msg' => 'GAGAL: Kode PPK di tabel setting kosong/salah.',
                'kamar'  => $kamar['nm_bangsal']
            ]);
        }

        // Hitung Kapasitas & Tersedia
        $kapasitas = $this->db->table('kamar')
            ->where('statusdata', '1')
            ->where('kelas', $kamar['kelas'])
            ->where('kd_bangsal', $kamar['kd_bangsal'])
            ->countAllResults();

        $tersedia = $this->db->table('kamar')
            ->where('statusdata', '1')
            ->where('kelas', $kamar['kelas'])
            ->where('kd_bangsal', $kamar['kd_bangsal'])
            ->where('status', 'KOSONG')
            ->countAllResults();

        // Siapkan Payload Sesuai Dokumentasi
        // Menggunakan string val ("20") sesuai contoh JSON Anda, meskipun integer biasanya juga diterima.
        $payload = [
            "kodekelas"   => (string)$kamar['kode_kelas_aplicare'],
            "koderuang"   => (string)$kamar['kd_bangsal'],
            "namaruang"   => (string)$kamar['nm_bangsal'],
            "kapasitas"   => (string)$kapasitas,
            "tersedia"    => (string)$tersedia,
            "tersediapria"=> "0",
            "tersediawanita"=> "0",
            "tersediapriawanita" => (string)$tersedia
        ];

        // Kirim ke BPJS
        $result = $this->sendToBpjs($baseUrl, $consId, $secretKey, $kodePpk, $payload);

        // Tambahkan info URL ke respon agar ketahuan jika salah link
        $debugUrl = rtrim($baseUrl, '/') . '/rest/bed/update/' . $kodePpk;

        return $this->response->setJSON([
            'status' => ($result['code'] == 200 || $result['code'] == 201) ? 'success' : 'failed',
            'code'   => $result['code'],
            'kamar'  => $kamar['nm_bangsal'],
            'bpjs_msg' => $result['message'], 
            'debug_url' => $debugUrl,
            'data_sent' => "Kap: $kapasitas | Isi: $tersedia"
        ]);
    }

    private function sendToBpjs($baseUrl, $consId, $secretKey, $kodePpk, $data)
    {
        // 1. Signature BPJS
        date_default_timezone_set('UTC');
        $tStamp = strval(time());
        $signature = hash_hmac('sha256', $consId . "&" . $tStamp, $secretKey, true);
        $encodedSignature = base64_encode($signature);

        // 2. Headers
        $headers = [
            'X-Cons-ID'   => $consId,
            'X-Timestamp' => $tStamp,
            'X-Signature' => $encodedSignature,
            'Content-Type'=> 'application/json',
            'User-Agent'  => 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) CodeIgniter/4' 
        ];

        // 3. URL Lengkap
        // Sesuai format: {Base URL}/aplicarews/rest/bed/update/{kodeppk}
        // $baseUrl sudah mengandung /aplicarews
        $url = rtrim($baseUrl, '/') . '/rest/bed/update/' . $kodePpk;

        try {
            $response = $this->client->request('POST', $url, [
                'headers' => $headers,
                'json'    => $data,
                'http_errors' => false, 
                'verify'  => false,     
                'timeout' => 15         
            ]);

            $body = $response->getBody();
            $statusCode = $response->getStatusCode();

            // 4. Parsing JSON
            $json = json_decode($body, true);
            $message = "";

            if (json_last_error() === JSON_ERROR_NONE) {
                if (isset($json['metadata']['message'])) {
                    $message = $json['metadata']['message'];
                } elseif (isset($json['response'])) {
                    $message = json_encode($json['response']);
                } else {
                    $message = substr($body, 0, 100);
                }
            } else {
                // Jika masih HTML Error, bersihkan tag HTMLnya
                $cleanBody = strip_tags($body); 
                $cleanBody = preg_replace('/\s+/', ' ', $cleanBody); 
                $message = "RAW ERROR: " . substr($cleanBody, 0, 150); 
            }

            return [
                'code' => $statusCode,
                'message' => $message
            ];

        } catch (\Exception $e) {
            return [
                'code' => 500,
                'message' => 'Connection Exception: ' . $e->getMessage()
            ];
        }
    }
}