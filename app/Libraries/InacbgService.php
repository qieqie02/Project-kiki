<?php

namespace App\Libraries;

class InacbgService
{
    private $key; // Koder NIK / Secret Key
    private $baseUrl; // URL E-Klaim lokal (misal: http://localhost:1745/ws/api)

    public function __construct()
    {
        $this->key = getenv('INACBG_KEY'); // Simpan di .env
        $this->baseUrl = getenv('INACBG_URL');
    }

    public function sendRequest($payload, $method = 'POST')
    {
        // 1. Generate Metadata & Signature (Sesuai dokumentasi E-Klaim 5.x)
        // Note: Implementasi enkripsi BPJS/INACBG biasanya melibatkan HmacSHA256
        // Di sini kita asumsikan menggunakan library enkripsi yang disediakan E-Klaim (ws-client) 
        // atau mengirim raw JSON jika bridging lokal.
        
        $headers = [
            'Content-Type: application/json',
            'X-Cons-ID: ' . getenv('CONS_ID'), // Jika diperlukan
            'X-Timestamp: ' . time()
        ];

        $ch = curl_init();
        curl_setopt($ch, CURLOPT_URL, $this->baseUrl);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, 1);
        curl_setopt($ch, CURLOPT_POST, 1);
        curl_setopt($ch, CURLOPT_POSTFIELDS, $payload); // Payload sudah JSON string
        curl_setopt($ch, CURLOPT_HTTPHEADER, $headers);

        $result = curl_exec($ch);
        
        if (curl_errno($ch)) {
            return ['metadata' => ['code' => 500, 'message' => curl_error($ch)]];
        }
        curl_close($ch);

        return json_decode($result, true);
    }

    // Fungsi Helper untuk membuat Payload New Claim
    public function buildNewClaimPayload($dataPasien, $billing)
    {
        $request = [
            "metadata" => [
                "method" => "new_claim"
            ],
            "data" => [
                "nomor_sep" => $dataPasien['no_sep'],
                "nomor_kartu" => $dataPasien['no_peserta'],
                "tgl_masuk" => $dataPasien['tgl_registrasi'] . " " . $dataPasien['jam_reg'],
                "tgl_pulang" => $dataPasien['tglpulang'], // Format Y-m-d H:i:s
                "jenis_rawat" => ($dataPasien['jnspelayanan'] == 'Ralan' ? 1 : 2), // 1=Ralan, 2=Ranap
                "kelas_rawat" => 3, // Default kelas 3, harus dinamis
                "adl_sub_acute" => "",
                "adl_chronic" => "",
                "icu_indikator" => 0,
                "icu_los" => 0,
                "ventilator_hour" => 0,
                "nama_dokter" => $dataPasien['nm_dokter'],
                "biaya_tata_rekening" => [
                    "prosedur_non_bedah" => (int)$billing['non_bedah'],
                    "prosedur_bedah" => (int)$billing['bedah'],
                    "konsultasi" => (int)$billing['konsultasi'],
                    "tenaga_ahli" => 0,
                    "keperawatan" => (int)$billing['keperawatan'],
                    "penunjang" => 0,
                    "radiologi" => (int)$billing['radiologi'],
                    "laboratorium" => (int)$billing['laborat'],
                    "pelayanan_darah" => 0,
                    "rehabilitasi" => 0,
                    "kamar" => (int)$billing['kamar'],
                    "rawat_intensif" => 0,
                    "obat" => (int)$billing['obat'],
                    "alkes" => 0,
                    "bmhp" => 0,
                    "sewa_alat" => 0
                ]
            ]
        ];
        
        return json_encode($request);
    }
}