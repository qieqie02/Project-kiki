<?php

namespace App\Controllers;

use App\Controllers\BaseController;

class LaporanRL extends BaseController
{
    protected $db;

    public function __construct()
    {
        $this->db = \Config\Database::connect();
    }

    // =========================================================================
    // RL 1: DATA DASAR & INDIKATOR
    // =========================================================================

    public function rl1_1() { return view('laporan_rl/maintenance', ['title' => 'RL 1.1 Data Dasar RS']); }
    public function rl1_3() { return view('laporan_rl/maintenance', ['title' => 'RL 1.3 Fasilitas Tempat Tidur']); }

    public function rl1_2()
    {
        // Indikator Pelayanan (BOR, LOS, TOI, BTO, NDR, GDR)
        $tgl_awal = $this->request->getGet('tgl_awal') ?? date('Y-m-01');
        $tgl_akhir = $this->request->getGet('tgl_akhir') ?? date('Y-m-d');

        // 1. Hitung Hari Perawatan & Pasien Keluar
        // Asumsi: Menggunakan tabel kamar_inap untuk rawat inap
        $builder = $this->db->table('kamar_inap');
        $builder->select("
            COUNT(no_rawat) as pasien_keluar,
            SUM(lama) as hari_perawatan,
            SUM(CASE WHEN stts_pulang = 'Meninggal' THEN 1 ELSE 0 END) as total_mati,
            SUM(CASE WHEN stts_pulang = 'Meninggal' AND lama < 2 THEN 1 ELSE 0 END) as mati_kurang_48,
            SUM(CASE WHEN stts_pulang = 'Meninggal' AND lama >= 2 THEN 1 ELSE 0 END) as mati_lebih_48
        ");
        $builder->where("tgl_keluar BETWEEN '$tgl_awal' AND '$tgl_akhir'");
        $builder->where("stts_pulang !=", "Pindah Kamar"); // Abaikan pindah kamar internal
        $data_ri = $builder->get()->getRowArray();

        // 2. Hitung Jumlah Tempat Tidur Tersedia (Kapasitas)
        $total_bed = $this->db->table('kamar')->where('statusdata', '1')->countAllResults();
        
        // 3. Hitung Periode Hari
        $datetime1 = new \DateTime($tgl_awal);
        $datetime2 = new \DateTime($tgl_akhir);
        $interval = $datetime1->diff($datetime2);
        $periode_hari = $interval->days + 1;

        // 4. Kalkulasi Indikator
        $bor = 0; $alos = 0; $toi = 0; $bto = 0; $gdr = 0; $ndr = 0;
        
        $hp = $data_ri['hari_perawatan'] ?? 0;
        $pk = $data_ri['pasien_keluar'] ?? 0;
        $mati_all = $data_ri['total_mati'] ?? 0;
        $mati_48 = $data_ri['mati_lebih_48'] ?? 0;

        if ($total_bed > 0 && $periode_hari > 0) {
            $bor = ($hp / ($total_bed * $periode_hari)) * 100;
        }
        if ($pk > 0) {
            $alos = $hp / $pk;
            $gdr = ($mati_all / $pk) * 1000;
            $ndr = ($mati_48 / $pk) * 1000;
        }
        if ($pk > 0 && $total_bed > 0) {
             $toi = (($total_bed * $periode_hari) - $hp) / $pk;
        }
        if ($total_bed > 0) {
            $bto = $pk / $total_bed;
        }

        $data = [
            'title' => 'RL 1.2 - Indikator Pelayanan RS',
            'filter' => compact('tgl_awal', 'tgl_akhir'),
            'raw' => $data_ri,
            'indikator' => compact('bor', 'alos', 'toi', 'bto', 'gdr', 'ndr', 'total_bed', 'periode_hari')
        ];

        return view('laporan_rl/rl1_2', $data);
    }

    // =========================================================================
    // RL 2: KETENAGAAN
    // =========================================================================
    public function rl2()
    {
        // Menghitung jumlah pegawai berdasarkan profesi/bidang
        // Asumsi: tabel pegawai join jns_pegawai
        $data = $this->db->query("
            SELECT j.nama as profesi, COUNT(p.id) as jumlah_laki, 0 as jumlah_perempuan 
            FROM pegawai p 
            JOIN jns_pegawai j ON p.jns_peg = j.kategori 
            GROUP BY j.nama
        ")->getResultArray();

        return view('laporan_rl/rl_generic_table', [
            'title' => 'RL 2 - Ketenagaan',
            'headers' => ['Profesi / Jabatan', 'Jumlah Pegawai'],
            'columns' => ['profesi', 'jumlah_laki'], // Sederhana
            'data' => $data,
            'filter' => null // RL 2 biasanya snapshot saat ini, tidak butuh filter tanggal
        ]);
    }

    // =========================================================================
    // RL 3: PELAYANAN (Rawat Inap, Jalan, Radiologi, Lab, dll)
    // =========================================================================
    
    // Helper function untuk RL 3 yang polanya mirip
    private function get_kunjungan_poli($tgl_awal, $tgl_akhir, $jenis_poli_array = [])
    {
        $builder = $this->db->table('reg_periksa rp');
        $builder->select('pl.nm_poli as jenis_pelayanan, COUNT(rp.no_rawat) as jumlah_kunjungan');
        $builder->join('poliklinik pl', 'rp.kd_poli = pl.kd_poli');
        $builder->where("rp.tgl_registrasi BETWEEN '$tgl_awal' AND '$tgl_akhir'");
        
        if(!empty($jenis_poli_array)) {
            $builder->whereIn('pl.nm_poli', $jenis_poli_array);
        }
        
        $builder->groupBy('pl.nm_poli');
        return $builder->get()->getResultArray();
    }

    public function rl3_1() { return view('laporan_rl/maintenance', ['title' => 'RL 3.1 Rawat Inap']); }
    
    public function rl3_2() 
    {
        // RL 3.2 Pelayanan Rawat Darurat (IGD)
        $tgl_awal = $this->request->getGet('tgl_awal') ?? date('Y-m-01');
        $tgl_akhir = $this->request->getGet('tgl_akhir') ?? date('Y-m-d');
        
        // Filter Poli IGD
        $data = $this->get_kunjungan_poli($tgl_awal, $tgl_akhir, ['IGD', 'IGD PONEK']);
        
        return view('laporan_rl/rl_generic_table', [
            'title' => 'RL 3.2 - Pelayanan Rawat Darurat',
            'headers' => ['Jenis Pelayanan (Poli)', 'Total Kunjungan'],
            'columns' => ['jenis_pelayanan', 'jumlah_kunjungan'],
            'data' => $data,
            'filter' => compact('tgl_awal', 'tgl_akhir')
        ]);
    }

    // Placeholder untuk RL 3 lainnya
    public function rl3_3() { return view('laporan_rl/maintenance', ['title' => 'RL 3.3 Gigi & Mulut']); }
    public function rl3_4() { return view('laporan_rl/maintenance', ['title' => 'RL 3.4 Kebidanan']); }
    public function rl3_5() { return view('laporan_rl/maintenance', ['title' => 'RL 3.5 Perinatologi']); }
    public function rl3_6() { return view('laporan_rl/maintenance', ['title' => 'RL 3.6 Pembedahan']); }
    
    public function rl3_7() 
    {
        // RL 3.7 Radiologi
        $tgl_awal = $this->request->getGet('tgl_awal') ?? date('Y-m-01');
        $tgl_akhir = $this->request->getGet('tgl_akhir') ?? date('Y-m-d');
        
        // Contoh query ke tabel periksa_radiologi
        $data = $this->db->query("
            SELECT j.nm_perawatan as jenis_pemeriksaan, COUNT(p.no_rawat) as jumlah
            FROM periksa_radiologi p
            JOIN jns_perawatan_radiologi j ON p.kd_jenis_prw = j.kd_jenis_prw
            WHERE p.tgl_periksa BETWEEN '$tgl_awal' AND '$tgl_akhir'
            GROUP BY j.nm_perawatan
        ")->getResultArray();

        return view('laporan_rl/rl_generic_table', [
            'title' => 'RL 3.7 - Radiologi',
            'headers' => ['Jenis Pemeriksaan', 'Jumlah'],
            'columns' => ['jenis_pemeriksaan', 'jumlah'],
            'data' => $data,
            'filter' => compact('tgl_awal', 'tgl_akhir')
        ]);
    }

    public function rl3_8() 
    {
        // RL 3.8 Laboratorium
        $tgl_awal = $this->request->getGet('tgl_awal') ?? date('Y-m-01');
        $tgl_akhir = $this->request->getGet('tgl_akhir') ?? date('Y-m-d');
        
        $data = $this->db->query("
            SELECT j.nm_perawatan as jenis_pemeriksaan, COUNT(p.no_rawat) as jumlah
            FROM periksa_lab p
            JOIN jns_perawatan_lab j ON p.kd_jenis_prw = j.kd_jenis_prw
            WHERE p.tgl_periksa BETWEEN '$tgl_awal' AND '$tgl_akhir'
            GROUP BY j.nm_perawatan
        ")->getResultArray();

        return view('laporan_rl/rl_generic_table', [
            'title' => 'RL 3.8 - Laboratorium',
            'headers' => ['Jenis Pemeriksaan', 'Jumlah'],
            'columns' => ['jenis_pemeriksaan', 'jumlah'],
            'data' => $data,
            'filter' => compact('tgl_awal', 'tgl_akhir')
        ]);
    }

    public function rl3_9() { return view('laporan_rl/maintenance', ['title' => 'RL 3.9 Rehabilitasi Medik']); }
    public function rl3_10() { return view('laporan_rl/maintenance', ['title' => 'RL 3.10 Pelayanan Khusus']); }
    public function rl3_11() { return view('laporan_rl/maintenance', ['title' => 'RL 3.11 Kesehatan Jiwa']); }
    public function rl3_12() { return view('laporan_rl/maintenance', ['title' => 'RL 3.12 Keluarga Berencana']); }
    public function rl3_13() { return view('laporan_rl/maintenance', ['title' => 'RL 3.13 Obat / Farmasi']); }
    public function rl3_14() { return view('laporan_rl/maintenance', ['title' => 'RL 3.14 Rujukan']); }
    public function rl3_15() { return view('laporan_rl/maintenance', ['title' => 'RL 3.15 Cara Bayar']); }

    // =========================================================================
    // RL 4: MORBIDITAS (PENYAKIT)
    // =========================================================================

    private function get_morbiditas_data($status_lanjut, $tgl_awal, $tgl_akhir, $limit = 100)
    {
        // $status_lanjut : 'Ralan' atau 'Ranap'
        $builder = $this->db->table('diagnosa_pasien dp');
        $builder->select("
            p.kd_penyakit,
            p.nm_penyakit,
            COUNT(dp.no_rawat) as jumlah_kasus,
            SUM(CASE WHEN pas.jk = 'L' THEN 1 ELSE 0 END) as jk_l,
            SUM(CASE WHEN pas.jk = 'P' THEN 1 ELSE 0 END) as jk_p
        ");
        $builder->join('penyakit p', 'dp.kd_penyakit = p.kd_penyakit');
        $builder->join('reg_periksa rp', 'dp.no_rawat = rp.no_rawat');
        $builder->join('pasien pas', 'rp.no_rkm_medis = pas.no_rkm_medis');
        
        $builder->where('dp.status', 'Utama'); // Diagnosa Utama
        $builder->where("rp.status_lanjut", $status_lanjut);
        $builder->where("rp.tgl_registrasi BETWEEN '$tgl_awal' AND '$tgl_akhir'");
        
        $builder->groupBy('p.kd_penyakit');
        $builder->orderBy('jumlah_kasus', 'DESC');
        $builder->limit($limit);

        return $builder->get()->getResultArray();
    }

    public function rl4a()
    {
        // RL 4a: Penyakit Rawat Inap
        $tgl_awal = $this->request->getGet('tgl_awal') ?? date('Y-m-01');
        $tgl_akhir = $this->request->getGet('tgl_akhir') ?? date('Y-m-d');
        
        $data = $this->get_morbiditas_data('Ranap', $tgl_awal, $tgl_akhir);
        
        return view('laporan_rl/rl4_morbiditas', [
            'title' => 'RL 4a - Penyakit Rawat Inap (100 Terbanyak)',
            'data' => $data,
            'filter' => compact('tgl_awal', 'tgl_akhir')
        ]);
    }

    public function rl4b()
    {
        // RL 4b: Penyakit Rawat Jalan
        $tgl_awal = $this->request->getGet('tgl_awal') ?? date('Y-m-01');
        $tgl_akhir = $this->request->getGet('tgl_akhir') ?? date('Y-m-d');
        
        $data = $this->get_morbiditas_data('Ralan', $tgl_awal, $tgl_akhir);
        
        return view('laporan_rl/rl4_morbiditas', [
            'title' => 'RL 4b - Penyakit Rawat Jalan (100 Terbanyak)',
            'data' => $data,
            'filter' => compact('tgl_awal', 'tgl_akhir')
        ]);
    }

    // =========================================================================
    // RL 5: PENGUNJUNG
    // =========================================================================

    public function rl5_1()
    {
        // Pengunjung RS (Baru vs Lama)
        $tgl_awal = $this->request->getGet('tgl_awal') ?? date('Y-m-01');
        $tgl_akhir = $this->request->getGet('tgl_akhir') ?? date('Y-m-d');

        $data = $this->db->query("
            SELECT 
                stts_daftar as status_pasien,
                COUNT(*) as jumlah
            FROM reg_periksa
            WHERE tgl_registrasi BETWEEN '$tgl_awal' AND '$tgl_akhir'
            GROUP BY stts_daftar
        ")->getResultArray();

        return view('laporan_rl/rl_generic_table', [
            'title' => 'RL 5.1 - Pengunjung Rumah Sakit',
            'headers' => ['Status Pengunjung', 'Jumlah'],
            'columns' => ['status_pasien', 'jumlah'],
            'data' => $data,
            'filter' => compact('tgl_awal', 'tgl_akhir')
        ]);
    }

    public function rl5_2()
    {
        // Kunjungan Rawat Jalan (Per Poli)
        $tgl_awal = $this->request->getGet('tgl_awal') ?? date('Y-m-01');
        $tgl_akhir = $this->request->getGet('tgl_akhir') ?? date('Y-m-d');
        
        $data = $this->get_kunjungan_poli($tgl_awal, $tgl_akhir); // Ambil semua poli

        return view('laporan_rl/rl_generic_table', [
            'title' => 'RL 5.2 - Kunjungan Rawat Jalan',
            'headers' => ['Poliklinik', 'Jumlah Kunjungan'],
            'columns' => ['jenis_pelayanan', 'jumlah_kunjungan'],
            'data' => $data,
            'filter' => compact('tgl_awal', 'tgl_akhir')
        ]);
    }

    public function rl5_3()
    {
        // 10 Besar Penyakit Rawat Inap
        $tgl_awal = $this->request->getGet('tgl_awal') ?? date('Y-m-01');
        $tgl_akhir = $this->request->getGet('tgl_akhir') ?? date('Y-m-d');
        
        $data = $this->get_morbiditas_data('Ranap', $tgl_awal, $tgl_akhir, 10);
        
        return view('laporan_rl/rl4_morbiditas', [
            'title' => 'RL 5.3 - 10 Besar Penyakit Rawat Inap',
            'data' => $data,
            'filter' => compact('tgl_awal', 'tgl_akhir')
        ]);
    }

    public function rl5_4()
    {
        // 10 Besar Penyakit Rawat Jalan
        $tgl_awal = $this->request->getGet('tgl_awal') ?? date('Y-m-01');
        $tgl_akhir = $this->request->getGet('tgl_akhir') ?? date('Y-m-d');
        
        $data = $this->get_morbiditas_data('Ralan', $tgl_awal, $tgl_akhir, 10);
        
        return view('laporan_rl/rl4_morbiditas', [
            'title' => 'RL 5.4 - 10 Besar Penyakit Rawat Jalan',
            'data' => $data,
            'filter' => compact('tgl_awal', 'tgl_akhir')
        ]);
    }
}