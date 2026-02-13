<?php

namespace App\Controllers;

use CodeIgniter\API\ResponseTrait;

class DashboardBPJS extends BaseController
{
    protected $db;

    public function __construct()
    {
        $this->db = \Config\Database::connect();
    }

    public function index()
    {
        return view('dashboard/bpjs_monitoring', [
            'title' => 'Dashboard Monitoring BPJS'
        ]);
    }

    // ... (Fungsi get_main_stats dll biarkan saja seperti sebelumnya) ...

    /**
     * FUNGSI UTAMA MONITORING REALTIME
     * Melakukan 'Ping' ke Server BPJS dan mencatat Latency
     */
    public function ping_realtime()
    {
        $bpjs = new \App\Libraries\BpjsApi(); // Pastikan library ini sudah support VClaim & Antrean
        
        // --- 1. PING VCLAIM (Endpoint Ringan: Referensi Diagnosa A00) ---
        $startV = microtime(true);
        try {
            // Gunakan endpoint referensi karena paling ringan & jarang error data
            $resV = $bpjs->request('/referensi/diagnosa/A00', 'GET'); 
            $codeV = $resV['metaData']['code'] ?? 500;
            $msgV  = $resV['metaData']['message'] ?? 'No Response';
        } catch (\Exception $e) {
            $codeV = 503;
            $msgV  = $e->getMessage();
        }
        $endV = microtime(true);
        $latencyV = round(($endV - $startV) * 1000); // ms

        // Simpan Log VClaim
        $this->save_log('VClaim', '/referensi/diagnosa/A00', $latencyV, $codeV, $msgV);


        // --- 2. PING ANTREAN (Endpoint Ringan: Referensi Poli) ---
        // Catatan: Pastikan library BpjsApi bisa switch base URL ke Antrean
        // Jika library Anda otomatis switch berdasarkan prefix URL, gunakan endpoint antrean
        $startA = microtime(true);
        try {
            $resA = $bpjs->request('/ref/poli', 'GET'); // Endpoint Antrean
            $codeA = $resA['metadata']['code'] ?? 500; // Antrean pakai 'metadata' (huruf kecil biasanya)
            $msgA  = $resA['metadata']['message'] ?? 'No Response';
        } catch (\Exception $e) {
            $codeA = 503;
            $msgA  = $e->getMessage();
        }
        $endA = microtime(true);
        $latencyA = round(($endA - $startA) * 1000); // ms

        // Simpan Log Antrean
        $this->save_log('Antrean', '/ref/poli', $latencyA, $codeA, $msgA);

        return $this->response->setJSON([
            'vclaim' => [
                'latency' => $latencyV, 
                'code' => $codeV, 
                'status' => ($codeV == 200) ? 'Online' : 'Gangguan'
            ],
            'antrean' => [
                'latency' => $latencyA, 
                'code' => $codeA, 
                'status' => ($codeA == 200 || $codeA == 1) ? 'Online' : 'Gangguan'
            ],
            'timestamp' => date('H:i:s')
        ]);
    }

    private function save_log($service, $endpoint, $latency, $code, $msg)
    {
        $this->db->table('log_bridging_pings')->insert([
            'service_name'    => $service,
            'endpoint'        => $endpoint,
            'latency_ms'      => $latency,
            'http_code'       => $code,
            'status_response' => $msg
        ]);
    }

    // Ambil data grafik 30 menit terakhir
    public function get_latency_history()
    {
        $sql = "SELECT * FROM (
                    SELECT service_name, latency_ms, created_at 
                    FROM log_bridging_pings 
                    ORDER BY id DESC LIMIT 40
                ) sub ORDER BY created_at ASC";
        
        $data = $this->db->query($sql)->getResultArray();
        
        $labels = [];
        $vclaimData = [];
        $antreanData = [];

        foreach($data as $d) {
            $time = date('H:i:s', strtotime($d['created_at']));
            if(!in_array($time, $labels)) $labels[] = $time;
            
            if($d['service_name'] == 'VClaim') $vclaimData[] = $d['latency_ms'];
            if($d['service_name'] == 'Antrean') $antreanData[] = $d['latency_ms'];
        }

        return $this->response->setJSON([
            'labels' => $labels,
            'vclaim' => $vclaimData,
            'antrean' => $antreanData
        ]);
    }
}