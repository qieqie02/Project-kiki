<?php

namespace App\Controllers;

class Import extends BaseController
{
    public function index()
    {
        // PERBAIKAN 1: Tambahkan 'filter' => null agar tidak error di layout/main.php
        $data = [
            'title'  => 'Import Data CSV',
            'filter' => null 
        ];
        return view('import/index', $data);
    }

    public function upload()
    {
        $file = $this->request->getFile('filecsv');
        
        if ($file && $file->isValid() && $file->getExtension() == 'csv') {
            $path = $file->getTempName();
            
            // Buka file mode read
            $handle = fopen($path, "r");
            
            $db = \Config\Database::connect();
            $sukses = 0;
            $gagal = 0;
            $row = 0;

            // Query INSERT dengan ON DUPLICATE KEY UPDATE
            // Artinya: Jika No SEP sudah ada, update biayanya. Jika belum, buat baru.
            $sql = "INSERT INTO data_klaim (no_sep, biaya_rs, biaya_inacbg) VALUES (?, ?, ?) 
                    ON DUPLICATE KEY UPDATE biaya_rs = VALUES(biaya_rs), biaya_inacbg = VALUES(biaya_inacbg)";

            // PERBAIKAN 2: Gunakan Transaksi agar proses upload CEPAT & AMAN
            $db->transStart();

            while (($column = fgetcsv($handle, 10000, ",")) !== FALSE) {
                $row++;
                if ($row == 1) continue; // Skip Header

                // Ambil data CSV
                $no_sep_raw = $column[0] ?? "";
                $biaya_rs_raw = $column[1] ?? "0";
                $biaya_ina_raw = $column[2] ?? "0";

                // Bersihkan data
                $no_sep = trim($no_sep_raw);
                
                // Hapus karakter selain angka (Rp, titik, koma, spasi)
                $biaya_rs = preg_replace('/[^0-9]/', '', $biaya_rs_raw);
                $biaya_ina = preg_replace('/[^0-9]/', '', $biaya_ina_raw);

                // Pastikan jika kosong jadi 0
                if ($biaya_rs == "") $biaya_rs = 0;
                if ($biaya_ina == "") $biaya_ina = 0;

                if (!empty($no_sep)) {
                    // Eksekusi Query
                    // Tanda tanya (?) akan digantikan otomatis oleh array parameter (aman dari SQL Injection)
                    $db->query($sql, [$no_sep, $biaya_rs, $biaya_ina]);
                    $sukses++;
                }
            }
            
            fclose($handle);

            // Selesaikan Transaksi
            $db->transComplete();

            if ($db->transStatus() === FALSE) {
                // Jika transaksi gagal
                session()->setFlashdata('error', "Terjadi kesalahan saat menyimpan data ke database.");
            } else {
                // Jika berhasil
                session()->setFlashdata('pesan', "Import Selesai! Berhasil memproses: <b>$sukses</b> Baris Data.");
            }

            return redirect()->to('/import');

        } else {
            session()->setFlashdata('error', "Format file salah atau belum dipilih. Pastikan file berekstensi .csv");
            return redirect()->to('/import');
        }
    }
}