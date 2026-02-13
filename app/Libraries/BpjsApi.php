<?php 

namespace App\Libraries;

use App\Libraries\LZString;

class BpjsApi
{
    private $consId;
    private $secretKey;
    private $userKey;
    private $baseUrl;
    private $timestamp;
    private $serviceName; // Tambahan untuk debugging

    public function __construct($service = 'vclaim')
    {
        $this->consId    = env('BPJS_CONS_ID');
        $this->secretKey = env('BPJS_SECRET_KEY');
        $this->userKey   = env('BPJS_USER_KEY');
        
        // PASTIIN LOGIKA INI ADA:
        if ($service == 'antrean') {
            $this->baseUrl = env('BPJS_ANTREAN_URL'); // Ini ambil dari .env
            $this->serviceName = 'Antrean RS';
        } else {
            $this->baseUrl = env('BPJS_API_URL'); 
            $this->serviceName = 'VClaim';
        }
    }

    public function request($endpoint, $method = 'GET', $data = [])
    {
        // Validasi Config Awal
        if (empty($this->baseUrl) || empty($this->consId)) {
            return [
                'metadata' => ['code' => 500, 'message' => "URL .env untuk {$this->serviceName} Kosong"],
                'response' => null
            ];
        }

        date_default_timezone_set('UTC');
        $this->timestamp = strval(time() - strtotime('1970-01-01 00:00:00'));
        date_default_timezone_set('Asia/Jakarta');

        $signature = hash_hmac('sha256', $this->consId . "&" . $this->timestamp, $this->secretKey, true);
        $encodedSignature = base64_encode($signature);

        $headers = [
            "X-cons-id: " . $this->consId,
            "X-timestamp: " . $this->timestamp,
            "X-signature: " . $encodedSignature,
            "user_key: " . $this->userKey,
            "Content-Type: application/json"
        ];

        $ch = curl_init();
        curl_setopt($ch, CURLOPT_URL, $this->baseUrl . $endpoint);
        curl_setopt($ch, CURLOPT_HTTPHEADER, $headers);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        
        // SSL Verify false (Wajib untuk Localhost/XAMPP)
        curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false); 
        curl_setopt($ch, CURLOPT_SSL_VERIFYHOST, 0); 

        curl_setopt($ch, CURLOPT_CUSTOMREQUEST, $method);
        
        if ($method == 'POST' || $method == 'PUT') {
            curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($data));
        }

        $response = curl_exec($ch);
        $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
        
        // 1. Cek Error Koneksi Low-Level (cURL Error)
        if ($response === false) {
            $curlError = curl_error($ch);
            curl_close($ch);
            return [
                'metaData' => ['code' => 500, 'message' => "cURL Error: " . $curlError],
                'response' => null
            ];
        }
        
        curl_close($ch);

        // 2. Cek Apakah Respon adalah JSON Valid?
        $json = json_decode($response, true);

        if (json_last_error() !== JSON_ERROR_NONE) {
            // PERBAIKAN 2: Jika bukan JSON (misal HTML Error), ambil raw text-nya
            // Ambil 100 karakter pertama saja agar tidak memenuhi layar
            $rawMsg = strip_tags(substr($response, 0, 150)); 
            return [
                'metaData' => ['code' => $httpCode, 'message' => "Invalid JSON (Raw: $rawMsg)"],
                'response' => null
            ];
        }

        // -- LOGIKA DEKRIPSI OTOMATIS --
        if ($httpCode == 200 && isset($json['response']) && is_string($json['response'])) {
            
            $decrypted = $this->decrypt($json['response'], $this->timestamp);

            if (!$decrypted) {
                $json['response'] = null;
                $json['metaData']['message'] .= " (Gagal Dekripsi)";
            } else {
                $decodedJson = json_decode($decrypted, true);
                if ($decodedJson) {
                    $json['response'] = $decodedJson; 
                } else {
                    $json['response'] = null;
                    $json['metaData']['message'] .= " (Format Dekripsi Salah)";
                }
            }
        }

        return $json;
    }

    private function decrypt($string, $timestamp)
    {
        $key             = $this->consId . $this->secretKey . $timestamp;
        $encrypt_method  = 'AES-256-CBC';
        $key_hash        = hex2bin(hash('sha256', $key));
        $iv              = substr(hex2bin(hash('sha256', $key)), 0, 16);
        
        $output = openssl_decrypt(base64_decode($string), $encrypt_method, $key_hash, OPENSSL_RAW_DATA, $iv);

        if(!$output) return false;

        $decompressed = \App\Libraries\LZString::decompressFromEncodedURIComponent($output);
        if ($this->isJson($decompressed)) return $decompressed;

        $decompressed2 = \App\Libraries\LZString::decompressFromBase64($output);
        if ($this->isJson($decompressed2)) return $decompressed2;

        return $output;
    }

    private function isJson($string) {
        if (!is_string($string) || empty($string)) return false;
        json_decode($string);
        return (json_last_error() == JSON_ERROR_NONE);
    }
}