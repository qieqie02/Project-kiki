<?php 

namespace App\Libraries;

// Pastikan baris ini ada
use App\Libraries\LZString;

class BpjsApi
{
    private $consId;
    private $secretKey;
    private $userKey;
    private $baseUrl;
    private $timestamp;

    public function __construct()
    {
        $this->consId    = getenv('BPJS_CONS_ID');
        $this->secretKey = getenv('BPJS_SECRET_KEY');
        $this->userKey   = getenv('BPJS_USER_KEY');
        $this->baseUrl   = getenv('BPJS_API_URL');
    }

    public function request($endpoint, $method = 'GET', $data = [])
    {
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
        // SSL Verify false untuk dev/local, jika production server bisa di set true
        curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false); 

        if ($method == 'POST') {
            curl_setopt($ch, CURLOPT_POST, true);
            curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($data));
        }

        $response = curl_exec($ch);
        $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
        curl_close($ch);

        $json = json_decode($response, true);

        // -- LOGIKA DEKRIPSI OTOMATIS --
        if ($httpCode == 200 && isset($json['response']) && is_string($json['response'])) {
            
            // Lakukan Dekripsi
            $decrypted = $this->decrypt($json['response'], $this->timestamp);

            // Cek Hasil
            if (!$decrypted) {
                // Gagal total
                $json['response'] = null;
                $json['debug_info'] = "Gagal Dekripsi (Key Salah atau Format Tidak Dikenali)";
            } else {
                // Berhasil jadi String, coba ubah ke Array
                $decodedJson = json_decode($decrypted, true);
                
                if ($decodedJson) {
                    $json['response'] = $decodedJson; // SUKSES!
                } else {
                    $json['response'] = null;
                    // Tampilkan potongan string hasil dekripsi untuk debug
                    $json['debug_info'] = "Dekripsi Sukses tapi JSON Invalid. Hasil: " . substr($decrypted, 0, 100) . "...";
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
        
        // 1. Dekripsi AES OpenSSL Standard
        $output = openssl_decrypt(base64_decode($string), $encrypt_method, $key_hash, OPENSSL_RAW_DATA, $iv);

        if(!$output) return false;

        // 2. Decompress LZString
        // Coba metode EncodedURIComponent (Prioritas Utama untuk BPJS Antrean)
        $decompressed = \App\Libraries\LZString::decompressFromEncodedURIComponent($output);
        
        if ($this->isJson($decompressed)) {
            return $decompressed;
        }

        // Coba metode Base64 (Cadangan)
        $decompressed2 = \App\Libraries\LZString::decompressFromBase64($output);
        if ($this->isJson($decompressed2)) {
            return $decompressed2;
        }

        // Jika tidak ada yg valid JSON, kembalikan output raw (mungkin string biasa)
        return $output;
    }

    // --- FUNGSI INI YANG SEBELUMNYA HILANG ---
    private function isJson($string) {
        if (!is_string($string) || empty($string)) return false;
        json_decode($string);
        return (json_last_error() == JSON_ERROR_NONE);
    }
}