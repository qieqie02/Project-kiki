<?php

namespace App\Controllers;

class Laporan extends BaseController
{
    protected $db;

    public function __construct()
    {
        $this->db = \Config\Database::connect();
    }

    // 1. DATA DETAIL KOMPARASI
    public function index()
    {
        $request = \Config\Services::request();
        
        $tgl_awal  = $request->getGet('tgl_awal') ?? date('Y-m-01');
        $tgl_akhir = $request->getGet('tgl_akhir') ?? date('Y-m-d');
        $kategori  = $request->getGet('kategori');
        $dokter    = $request->getGet('dokter');
        $keyword   = $request->getGet('keyword');

        $builder = $this->db->table('bridging_sep bs');
        $builder->select('bs.tglsep, bs.no_sep, bs.no_rawat, bs.nama_pasien, bs.jnspelayanan, bs.nmdpdjp, dk.biaya_inacbg, dk.biaya_rs');
        $builder->join('data_klaim dk', 'bs.no_sep = dk.no_sep');
        $builder->where("bs.tglsep BETWEEN '$tgl_awal' AND '$tgl_akhir'");

        if ($kategori) $builder->where('bs.jnspelayanan', $kategori);
        if ($dokter) $builder->where('bs.nmdpdjp', $dokter);
        if ($keyword) {
            $builder->groupStart()
                ->like('bs.no_sep', $keyword)
                ->orLike('bs.no_rawat', $keyword)
                ->orLike('bs.nama_pasien', $keyword)
            ->groupEnd();
        }

        $builder->orderBy('bs.tglsep ASC, bs.no_sep ASC');
        
        $data = [
            'title'     => 'Laporan Komparasi Detail',
            'laporan'   => $builder->get()->getResultArray(),
            'list_dok'  => $this->getDokterList(),
            'filter'    => compact('tgl_awal', 'tgl_akhir', 'kategori', 'dokter', 'keyword')
        ];

        return view('laporan/index', $data);
    }

    // 2. REKAP KINERJA DPJP
    public function rekap()
    {
        $request = \Config\Services::request();
        $tgl_awal  = $request->getGet('tgl_awal') ?? date('Y-m-01');
        $tgl_akhir = $request->getGet('tgl_akhir') ?? date('Y-m-d');
        $kategori  = $request->getGet('kategori');
        $dokter    = $request->getGet('dokter');

        $builder = $this->db->table('bridging_sep bs');
        $builder->select('bs.nmdpdjp, bs.jnspelayanan, COUNT(bs.no_sep) AS jumlah_pasien, SUM(dk.biaya_inacbg) AS total_inacbg, SUM(dk.biaya_rs) AS total_rs, SUM(dk.biaya_inacbg - dk.biaya_rs) AS total_selisih');
        $builder->join('data_klaim dk', 'bs.no_sep = dk.no_sep');
        $builder->where("bs.tglsep BETWEEN '$tgl_awal' AND '$tgl_akhir'");
        $builder->where("bs.nmdpdjp !=", "");

        if ($kategori) $builder->where('bs.jnspelayanan', $kategori);
        if ($dokter) $builder->where('bs.nmdpdjp', $dokter);

        $builder->groupBy('bs.nmdpdjp, bs.jnspelayanan');
        $builder->orderBy('total_selisih DESC');

        $data = [
            'title'    => 'Rekapitulasi Kinerja DPJP',
            'rekap'    => $builder->get()->getResultArray(),
            'list_dok' => $this->getDokterList(),
            'filter'   => compact('tgl_awal', 'tgl_akhir', 'kategori', 'dokter')
        ];

        return view('laporan/rekap_dpjp', $data);
    }

    // 3. MONITORING PENDING (Belum Input Biaya RS)
    public function pending()
    {
        $request = \Config\Services::request();
        $tgl_awal  = $request->getGet('tgl_awal') ?? date('Y-m-01');
        $tgl_akhir = $request->getGet('tgl_akhir') ?? date('Y-m-d');
        $kategori  = $request->getGet('kategori');

        $builder = $this->db->table('bridging_sep bs');
        $builder->select('bs.*, dk.biaya_rs, dk.no_sep AS cek_sep_klaim');
        $builder->join('data_klaim dk', 'bs.no_sep = dk.no_sep', 'left');
        $builder->where("bs.tglsep BETWEEN '$tgl_awal' AND '$tgl_akhir'");
        
        $builder->groupStart()
                ->where('dk.no_sep', NULL)
                ->orWhere('dk.biaya_rs', 0)
                ->orWhere('dk.biaya_rs', NULL)
        ->groupEnd();

        if ($kategori) $builder->where('bs.jnspelayanan', $kategori);

        $builder->orderBy('bs.tglsep ASC');

        $data = [
            'title'   => 'Monitoring Data Pending',
            'pending' => $builder->get()->getResultArray(),
            'filter'  => compact('tgl_awal', 'tgl_akhir', 'kategori')
        ];

        return view('laporan/pending', $data);
    }

    // 4. TOP 10 PENYAKIT
    public function penyakit()
    {
        $request = \Config\Services::request();
        $tgl_awal  = $request->getGet('tgl_awal') ?? date('Y-m-01');
        $tgl_akhir = $request->getGet('tgl_akhir') ?? date('Y-m-d');
        $kategori  = $request->getGet('kategori');

        $builder = $this->db->table('bridging_sep');
        $builder->select("
            diagawal as nmdiagnosa,  
            diagawal, 
            COUNT(*) as jumlah,
            SUM(CASE WHEN jnspelayanan = '1' THEN 1 ELSE 0 END) as ranap,
            SUM(CASE WHEN jnspelayanan = '2' THEN 1 ELSE 0 END) as rajal
        ");
        $builder->where("tglsep BETWEEN '$tgl_awal' AND '$tgl_akhir'");
        $builder->where("diagawal !=", ""); 
        if ($kategori) $builder->where('jnspelayanan', $kategori);

        $builder->groupBy('diagawal'); 
        $builder->orderBy('jumlah', 'DESC');
        $builder->limit(10);

        $hasil = $builder->get()->getResultArray();

        $chart_labels = [];
        $chart_data   = [];
        foreach($hasil as $row) {
            $chart_labels[] = $row['diagawal']; 
            $chart_data[]   = $row['jumlah'];
        }

        $data = [
            'title'        => 'Top 10 Diagnosa (Kode ICD)',
            'top_penyakit' => $hasil,
            'filter'       => compact('tgl_awal', 'tgl_akhir', 'kategori'),
            'chart_labels' => json_encode($chart_labels),
            'chart_data'   => json_encode($chart_data)
        ];

        return view('laporan/penyakit', $data);
    }

    // 5. MONITORING KUNJUNGAN PER DOKTER
    public function kunjungan()
    {
        $request = \Config\Services::request();
        $tgl_awal  = $request->getGet('tgl_awal') ?? date('Y-m-01');
        $tgl_akhir = $request->getGet('tgl_akhir') ?? date('Y-m-d');
        $kd_dokter = $request->getGet('kd_dokter');
        $kd_poli   = $request->getGet('kd_poli');

        $builder = $this->db->table('reg_periksa rp');
        $builder->select('d.nm_dokter, p.nm_poli, rp.kd_dokter, COUNT(rp.no_rawat) as jumlah_pasien');
        $builder->join('dokter d', 'rp.kd_dokter = d.kd_dokter');
        $builder->join('poliklinik p', 'rp.kd_poli = p.kd_poli');
        $builder->where("rp.tgl_registrasi BETWEEN '$tgl_awal' AND '$tgl_akhir'");
        $builder->where('rp.stts', 'Sudah');

        if ($kd_dokter) $builder->where('rp.kd_dokter', $kd_dokter);
        if ($kd_poli) $builder->where('rp.kd_poli', $kd_poli);

        $builder->groupBy(['rp.kd_dokter', 'rp.kd_poli']);
        $builder->orderBy('jumlah_pasien', 'DESC');
        
        $hasil = $builder->get()->getResultArray();

        $list_dokter = $this->db->query("SELECT kd_dokter, nm_dokter FROM dokter WHERE status='1' ORDER BY nm_dokter ASC")->getResultArray();
        $list_poli   = $this->db->query("SELECT kd_poli, nm_poli FROM poliklinik WHERE status='1' ORDER BY nm_poli ASC")->getResultArray();

        $chart_labels = []; $chart_data = []; $temp_chart = [];
        foreach($hasil as $r) {
            if(!isset($temp_chart[$r['nm_dokter']])) $temp_chart[$r['nm_dokter']] = 0;
            $temp_chart[$r['nm_dokter']] += $r['jumlah_pasien'];
        }
        $temp_chart = array_slice($temp_chart, 0, 10);
        foreach($temp_chart as $nama => $jml) {
            $chart_labels[] = substr($nama, 0, 15) . '...';
            $chart_data[] = $jml;
        }

        $data = [
            'title'       => 'Monitoring Kinerja Dokter',
            'kunjungan'   => $hasil,
            'list_dokter' => $list_dokter,
            'list_poli'   => $list_poli,
            'filter'      => compact('tgl_awal', 'tgl_akhir', 'kd_dokter', 'kd_poli'),
            'chart_labels'=> json_encode($chart_labels),
            'chart_data'  => json_encode($chart_data)
        ];

        return view('laporan/kunjungan', $data);
    }

    // 6. MONITORING KEPATUHAN SOAP
    public function kepatuhan()
    {
        $request = \Config\Services::request();
        $tgl_awal  = $request->getGet('tgl_awal') ?? date('Y-m-01');
        $tgl_akhir = $request->getGet('tgl_akhir') ?? date('Y-m-d');
        $kd_dokter = $request->getGet('kd_dokter');
        $kd_poli   = $request->getGet('kd_poli');

        $builder = $this->db->table('reg_periksa rp');
        $builder->select('d.nm_dokter, p.nm_poli, rp.kd_dokter, COUNT(DISTINCT rp.no_rawat) as total_pasien, COUNT(DISTINCT pr.no_rawat) as total_soap');
        $builder->join('dokter d', 'rp.kd_dokter = d.kd_dokter');
        $builder->join('poliklinik p', 'rp.kd_poli = p.kd_poli');
        $builder->join('pemeriksaan_ralan pr', 'rp.no_rawat = pr.no_rawat', 'left');

        $builder->where("rp.tgl_registrasi BETWEEN '$tgl_awal' AND '$tgl_akhir'");
        $builder->where('rp.status_lanjut', 'Ralan');
        $builder->where('rp.stts', 'Sudah');

        if ($kd_dokter) $builder->where('rp.kd_dokter', $kd_dokter);
        if ($kd_poli) $builder->where('rp.kd_poli', $kd_poli);

        $builder->groupBy(['rp.kd_dokter', 'rp.kd_poli']);
        $builder->orderBy('total_pasien', 'DESC');

        $hasil = $builder->get()->getResultArray();
        $list_dokter = $this->db->query("SELECT kd_dokter, nm_dokter FROM dokter WHERE status='1' ORDER BY nm_dokter ASC")->getResultArray();
        $list_poli   = $this->db->query("SELECT kd_poli, nm_poli FROM poliklinik WHERE status='1' ORDER BY nm_poli ASC")->getResultArray();

        $chart_labels = []; $chart_rate = []; $temp_dok = [];
        foreach($hasil as $r) {
            $key = $r['nm_dokter'];
            if(!isset($temp_dok[$key])) $temp_dok[$key] = ['pasien' => 0, 'soap' => 0];
            $temp_dok[$key]['pasien'] += $r['total_pasien'];
            $temp_dok[$key]['soap']   += $r['total_soap'];
        }
        $i = 0;
        foreach($temp_dok as $nama => $val) {
            if($i >= 10) break;
            $persen = ($val['pasien'] > 0) ? ($val['soap'] / $val['pasien']) * 100 : 0;
            $chart_labels[] = substr($nama, 0, 15);
            $chart_rate[]   = round($persen, 1);
            $i++;
        }

        $data = [
            'title'       => 'Kepatuhan E-RM Rawat Jalan',
            'kepatuhan'   => $hasil,
            'list_dokter' => $list_dokter,
            'list_poli'   => $list_poli,
            'filter'      => compact('tgl_awal', 'tgl_akhir', 'kd_dokter', 'kd_poli'),
            'chart_labels'=> json_encode($chart_labels),
            'chart_rate'  => json_encode($chart_rate)
        ];

        return view('laporan/kepatuhan_ralan', $data);
    }

    // 7. HALAMAN UTAMA TASK ID (Hanya Ambil Data Lokal)
    public function taskid()
    {
        $request = \Config\Services::request();
        $tgl_awal  = $request->getGet('tgl_awal') ?? date('Y-m-d');
        $tgl_akhir = $request->getGet('tgl_akhir') ?? date('Y-m-d');
        $keyword   = $request->getGet('keyword');

        // Query Data Lokal (Cepat)
        $sql = "
            SELECT rp.no_rawat as kodebooking, rp.no_rkm_medis, p.nm_pasien, pol.nm_poli, d.nm_dokter
            FROM reg_periksa rp
            JOIN pasien p ON rp.no_rkm_medis = p.no_rkm_medis
            JOIN poliklinik pol ON rp.kd_poli = pol.kd_poli
            JOIN dokter d ON rp.kd_dokter = d.kd_dokter
            WHERE rp.tgl_registrasi BETWEEN '$tgl_awal' AND '$tgl_akhir'
            UNION
            SELECT ref.nobooking as kodebooking, rp.no_rkm_medis, p.nm_pasien, pol.nm_poli, d.nm_dokter
            FROM referensi_mobilejkn_bpjs ref
            JOIN reg_periksa rp ON ref.no_rawat = rp.no_rawat
            JOIN pasien p ON rp.no_rkm_medis = p.no_rkm_medis
            JOIN poliklinik pol ON rp.kd_poli = pol.kd_poli
            JOIN dokter d ON rp.kd_dokter = d.kd_dokter
            WHERE ref.tanggalperiksa BETWEEN '$tgl_awal' AND '$tgl_akhir'
        ";
        
        if($keyword) {
            $sql = "SELECT * FROM ($sql) as gabungan WHERE kodebooking LIKE '%$keyword%' OR nm_pasien LIKE '%$keyword%'";
        }

        $db = \Config\Database::connect();
        $localData = $db->query($sql)->getResultArray();

        $data = [
            'title'     => 'Monitoring Task ID (Mobile JKN)',
            'task_data' => $localData, // Kirim data lokal saja
            'filter'    => compact('tgl_awal', 'tgl_akhir', 'keyword')
        ];

        return view('laporan/taskid', $data);
    }

    // 8. FUNGSI AJAX CEK BPJS (Dipanggil Javascript per baris)
    public function cek_bpjs_ajax()
    {
        $request = \Config\Services::request();
        $kodebooking = $request->getPost('kodebooking');

        if(empty($kodebooking)) return $this->response->setJSON(['status' => 'error']);

        $bpjs = new \App\Libraries\BpjsApi();
        $payload = ['kodebooking' => $kodebooking];
        
        // Request ke BPJS
        $apiRes = $bpjs->request('/antrean/getlisttask', 'POST', $payload);

        $result = [
            'wakturs' => '-',
            'waktu' => '-',
            'taskname' => 'Belum Ada',
            'taskid' => '-',
            'raw_response' => $apiRes
        ];

        if (isset($apiRes['metadata']['code']) && $apiRes['metadata']['code'] == 200) {
            $taskList = $apiRes['response'];
            if (is_array($taskList)) {
                // Ambil task terakhir
                $lastTask = end($taskList); 
                
                $result['taskid']   = $lastTask['taskid'];
                $result['taskname'] = $lastTask['taskname'];
                
                if(isset($lastTask['wakturs']) && is_numeric($lastTask['wakturs'])) 
                    $result['wakturs'] = date('H:i:s', $lastTask['wakturs']/1000);
                
                if(isset($lastTask['waktu']) && is_numeric($lastTask['waktu'])) // perbaikan logic waktu
                     $result['waktu'] = date('H:i:s', strtotime($lastTask['waktu']));
            }
        } else {
            $result['taskname'] = $apiRes['metadata']['message'] ?? 'Gagal';
        }

        return $this->response->setJSON($result);
    }

    // -------------------------------------------------------------------------
    // 9. MONITORING ANTREAN PER TANGGAL (Dashboard MJKN)
    // -------------------------------------------------------------------------
    
    public function antrean_harian()
    {
        $data = [
            'title' => 'Monitoring Antrean Per Tanggal (MJKN)',
            'filter' => [
                'tgl_awal'  => date('Y-m-d'),
                'tgl_akhir' => date('Y-m-d'),
                'status'    => 'Semua'
            ]
        ];
        return view('laporan/antrean_harian', $data);
    }

    // Hitung Total SEP Lokal (Untuk Persentase Capaian)
    public function get_total_sep_ajax()
    {
        $request = \Config\Services::request();
        $tgl_awal = $request->getPost('tgl_awal');
        $tgl_akhir = $request->getPost('tgl_akhir');

        // Logic SQL Sesuai referensi Java (Bridging SEP + SEP Internal)
        // Filter: Pelayanan Rawat Jalan (2) dan Bukan IGD
        $sql = "
            SELECT 
                (SELECT count(no_rawat) FROM bridging_sep 
                 WHERE tglsep BETWEEN '$tgl_awal' AND '$tgl_akhir' 
                 AND jnspelayanan = '2' AND kdpolitujuan <> 'IGD')
                +
                (SELECT count(no_rawat) FROM bridging_sep_internal 
                 WHERE tglsep BETWEEN '$tgl_awal' AND '$tgl_akhir' 
                 AND jnspelayanan = '2' AND kdpolitujuan <> 'IGD') 
            AS total_sep
        ";
        
        // Note: Jika tabel bridging_sep_internal tidak ada di DB Anda, hapus bagian subquery kedua.
        // Jika pakai query builder CI4 agar aman:
        $db = \Config\Database::connect();
        
        // Cek dulu apakah tabel bridging_sep_internal ada
        $cekTabel = $db->tableExists('bridging_sep_internal');
        
        $builder = $db->table('bridging_sep');
        $builder->where("tglsep BETWEEN '$tgl_awal' AND '$tgl_akhir'");
        $builder->where('jnspelayanan', '2');
        $builder->where('kdpolitujuan !=', 'IGD');
        $sep1 = $builder->countAllResults();

        $sep2 = 0;
        if($cekTabel) {
            $builder2 = $db->table('bridging_sep_internal');
            $builder2->where("tglsep BETWEEN '$tgl_awal' AND '$tgl_akhir'");
            $builder2->where('jnspelayanan', '2');
            $builder2->where('kdpolitujuan !=', 'IGD');
            $sep2 = $builder2->countAllResults();
        }

        return $this->response->setJSON(['total_sep' => $sep1 + $sep2]);
    }

    // Ambil Data BPJS Per Tanggal
    public function get_antrean_harian_ajax()
    {

        $request = \Config\Services::request();
        $tanggal = $request->getPost('tanggal'); 
        $status_filter = $request->getPost('status');

        $bpjs = new \App\Libraries\BpjsApi();
        $endpoint = "/antrean/pendaftaran/tanggal/" . $tanggal;
        
        $apiRes = $bpjs->request($endpoint, 'GET');

           // Jika response kosong/gagal decrypt
        if (!isset($apiRes['response'])) {
             return $this->response->setJSON([
                'metadata' => ['code' => 500, 'message' => 'Gagal Decrypt atau Response Kosong'],
                'raw_response' => $apiRes, // Lihat mentahannya
                'stats' => [],
                'rows' => []
            ]);
        }

        // Siapkan variabel statistik (sesuai Java)
        $stats = [
            'tot_belum' => 0, 'tot_selesai' => 0,
            'jkn_belum' => 0, 'jkn_selesai' => 0,
            'mjkn_belum' => 0, 'mjkn_selesai' => 0,
            'umum_belum' => 0, 'umum_selesai' => 0
        ];

        $rows = [];

        if (isset($apiRes['metadata']['code']) && $apiRes['metadata']['code'] == 200) {
            $listData = $apiRes['response'];
            
            if (is_array($listData)) {
                foreach ($listData as $item) {
                    $stts = $item['status'] ?? '';
                    $sumber = $item['sumberdata'] ?? '';
                    $isPeserta = $item['ispeserta'] ?? 'false'; // String 'true'/'false' dari BPJS

                    // 1. HITUNG STATISTIK (Dihitung dari SEMUA data sebelum difilter tampilannya)
                    if ($stts == "Belum dilayani") $stats['tot_belum']++;
                    if ($stts == "Selesai dilayani") $stats['tot_selesai']++;

                    // JKN (Bridging Antrean + Peserta True)
                    if ($stts == "Belum dilayani" && $sumber == "Bridging Antrean" && $isPeserta == "true") $stats['jkn_belum']++;
                    if ($stts == "Selesai dilayani" && $sumber == "Bridging Antrean" && $isPeserta == "true") $stats['jkn_selesai']++;

                    // MJKN (Mobile JKN)
                    if ($stts == "Belum dilayani" && $sumber == "Mobile JKN") $stats['mjkn_belum']++;
                    if ($stts == "Selesai dilayani" && $sumber == "Mobile JKN") $stats['mjkn_selesai']++;

                    // NON JKN (Peserta False)
                    if ($stts == "Belum dilayani" && $isPeserta == "false") $stats['umum_belum']++;
                    if ($stts == "Selesai dilayani" && $isPeserta == "false") $stats['umum_selesai']++;

                    // 2. FILTER DATA UNTUK DITAMPILKAN DI TABEL
                    $show = false;
                    if ($status_filter == "Semua") {
                        $show = true;
                    } elseif (strcasecmp($status_filter, $stts) == 0) {
                        $show = true;
                    }

                    if ($show) {
                        // Format data untuk dikirim ke JS
                        $rows[] = [
                            'kodebooking' => $item['kodebooking'] ?? '-',
                            'tanggal' => $item['tanggal'] ?? '-',
                            'kodepoli' => $item['kodepoli'] ?? '-',
                            'kodedokter' => $item['kodedokter'] ?? '-',
                            'jampraktek' => $item['jampraktek'] ?? '-',
                            'nik' => $item['nik'] ?? '-',
                            'nohp' => $item['nohp'] ?? '-',
                            'norekammedis' => $item['norekammedis'] ?? '-',
                            'nomorreferensi' => $item['nomorreferensi'] ?? '-',
                            'sumberdata' => $item['sumberdata'] ?? '-',
                            'ispeserta' => ($isPeserta == 'true') ? 'Ya' : 'Tidak',
                            'noantrean' => $item['noantrean'] ?? '-',
                            'estimasidilayani' => isset($item['estimasidilayani']) ? date('H:i:s', $item['estimasidilayani']/1000) : '-',
                            'status' => $stts
                        ];
                    }
                }
            }
        } 

        return $this->response->setJSON([
            'metadata' => $apiRes['metadata'],
            'stats' => $stats,
            'rows' => $rows
        ]);
    }

   public function get_task_detail_ajax()
    {
        $request = \Config\Services::request();
        $kodebooking = $request->getPost('kodebooking');

        if(empty($kodebooking)) return "Kode Booking Kosong";

        $bpjs = new \App\Libraries\BpjsApi();
        $payload = ['kodebooking' => $kodebooking];
        
        $apiRes = $bpjs->request('/antrean/getlisttask', 'POST', $payload);

        $html = '<div class="alert alert-danger">Data Task ID tidak ditemukan.</div>';

        if (isset($apiRes['metadata']['code']) && $apiRes['metadata']['code'] == 200) {
            $tasks = $apiRes['response'];
            
            if (is_array($tasks) && count($tasks) > 0) {
                $html = '<table class="table table-bordered table-sm table-striped table-hover">';
                $html .= '<thead class="table-dark text-center"><tr>
                            <th width="5%">ID</th>
                            <th>Nama Task</th>
                            <th width="20%">Waktu RS</th>
                            <th width="20%">Waktu BPJS</th>
                          </tr></thead><tbody>';
                
                foreach ($tasks as $t) {
                    // --- LOGIKA KONVERSI WAKTU YANG LEBIH KUAT ---
                    
                    // 1. Proses Waktu RS
                    $valRS = $t['wakturs'] ?? null;
                    $waktuRS = '-';
                    
                    if (!empty($valRS) && $valRS != '0') {
                        if (is_numeric($valRS)) {
                            // Jika Angka Panjang (Milliseconds), bagi 1000
                            $waktuRS = date('d-m-Y H:i:s', floor($valRS / 1000));
                        } elseif (strtotime($valRS)) {
                            // Jika String Tanggal
                            $waktuRS = date('d-m-Y H:i:s', strtotime($valRS));
                        } else {
                            $waktuRS = $valRS; // Tampilkan mentah jika format aneh
                        }
                    }

                    // 2. Proses Waktu BPJS
                    $valBPJS = $t['waktu'] ?? null;
                    $waktuBPJS = '-';

                    if (!empty($valBPJS) && $valBPJS != '0') {
                        if (is_numeric($valBPJS)) {
                            // Jika Timestamp
                            $waktuBPJS = date('d-m-Y H:i:s', floor($valBPJS / 1000));
                        } elseif (strtotime($valBPJS)) {
                            // Jika String ISO/Date
                            $waktuBPJS = date('d-m-Y H:i:s', strtotime($valBPJS));
                        } else {
                            $waktuBPJS = $valBPJS;
                        }
                    }

                    $html .= "<tr>
                                <td class='text-center fw-bold'>{$t['taskid']}</td>
                                <td>{$t['taskname']}</td>
                                <td class='text-center'>{$waktuRS}</td>
                                <td class='text-center'>{$waktuBPJS}</td>
                              </tr>";
                }
                $html .= '</tbody></table>';
                
                // Debugging: Buka komentar di bawah ini jika data masih kosong untuk melihat format aslinya
                // $html .= '<hr><pre style="font-size:10px">RAW: '.json_encode($tasks, JSON_PRETTY_PRINT).'</pre>';
            }
        } else {
            $msg = $apiRes['metadata']['message'] ?? 'Gagal mengambil data';
            $html = '<div class="alert alert-warning">'.$msg.'</div>';
        }

        return $this->response->setBody($html);
    }

    // Kirim Update Task ID Manual ke BPJS
    public function update_task_bpjs_ajax()
    {
        $request = \Config\Services::request();
        
        $kodebooking = $request->getPost('kodebooking');
        $taskid      = $request->getPost('taskid');
        $waktu_input = $request->getPost('waktu'); // Format: 2023-10-25T10:00 (datetime-local)

        if(empty($kodebooking) || empty($taskid) || empty($waktu_input)) {
            return $this->response->setJSON(['status' => 'error', 'message' => 'Data tidak lengkap!']);
        }

        // 1. Konversi Waktu ke Timestamp Milliseconds (Syarat BPJS)
        // Pastikan timezone Asia/Jakarta (WIB)
        $timestamp = strtotime($waktu_input) * 1000;

        // 2. Siapkan Payload
        $payload = [
            "kodebooking" => $kodebooking,
            "taskid"      => (int)$taskid,
            "waktu"       => $timestamp
        ];

        // 3. Kirim ke BPJS
        $bpjs = new \App\Libraries\BpjsApi();
        $apiRes = $bpjs->request('/antrean/updatewaktu', 'POST', $payload);

        // 4. Cek Respon
        if (isset($apiRes['metadata']['code']) && $apiRes['metadata']['code'] == 200) {
            return $this->response->setJSON(['status' => 'success', 'message' => 'Berhasil Update Task ID!']);
        } else {
            $msg = $apiRes['metadata']['message'] ?? 'Gagal update ke BPJS';
            // Tampilkan pesan detail dari BPJS (misal: "Waktu task id 3 tidak boleh kurang dari...")
            return $this->response->setJSON(['status' => 'error', 'message' => $msg]);
        }
    }
}