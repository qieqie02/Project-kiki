<?php

namespace App\Controllers;

use App\Models\AntrianModel;

class Antrian extends BaseController
{
    // Tambahkan helper di sini
    protected $helpers = ['url'];

    public function index()
    {
        return view('v_display_antrian');
    }

    public function ambilDataJson()
    {
        // Tambahkan header CORS ini agar bisa diakses secara cross-origin
        header('Access-Control-Allow-Origin: *');
        header('Access-Control-Allow-Methods: GET, POST, OPTIONS');
        header('Access-Control-Allow-Headers: Content-Type, Authorization, X-Requested-With');

        try {
            $model = new AntrianModel();
            
            $data = [
                'terbaru' => $model->getAntrianTerbaru(),
                'sisa'    => $model->getSisaAntrian()
            ];
            
            return $this->response->setJSON($data);
        } catch (\Exception $e) {
            return $this->response->setJSON(['error' => $e->getMessage()])->setStatusCode(500);
        }
    }

    public function cekKoneksi()
    {
        try {
            // Mencoba menghubungkan ke grup database 'antrian'
            $db = \Config\Database::connect('antrian');
            
            // Melakukan query sangat sederhana (Sesuai tipe DB)
            // Jika SQL Server (paling umum untuk RS):
            $query = $db->query("SELECT GETDATE() as waktu_server");
            
            // Jika MySQL:
            // $query = $db->query("SELECT NOW() as waktu_server");

            $result = $query->getRow();

            if ($result) {
                echo "<h1>✅ Koneksi Berhasil!</h1>";
                echo "Waktu Server Database: " . $result->waktu_server;
            }

        } catch (\Exception $e) {
            echo "<h1>❌ Koneksi Gagal!</h1>";
            echo "Pesan Error: " . $e->getMessage();
            
            echo "<br><br><b>Saran Perbaikan:</b>";
            echo "<ul>
                    <li>Pastikan grup database 'antrian' sudah ada di <b>app/Config/Database.php</b> atau <b>.env</b></li>
                    <li>Pastikan IP 192.168.202.70 bisa di-ping dari komputer ini.</li>
                    <li>Pastikan port (biasanya 1433 untuk SQL Server atau 3306 untuk MySQL) terbuka.</li>
                    <li>Jika menggunakan SQL Server, pastikan driver <b>sqlsrv</b> sudah aktif di PHP (cek phpinfo).</li>
                </ul>";
        }
    }
}