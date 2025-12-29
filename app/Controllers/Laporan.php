<?php

namespace App\Controllers;

use CodeIgniter\API\ResponseTrait;

class Laporan extends BaseController
{
    protected $db;

    public function __construct()
    {
        $this->db = \Config\Database::connect();
    }

    // =========================================================================
    // BAGIAN 1: MENU UTAMA (VIEW & REPORTING)
    // =========================================================================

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

        $chart_labels = []; $chart_data = [];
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

    public function taskid()
    {
        $request = \Config\Services::request();
        $tgl_awal  = $request->getGet('tgl_awal') ?? date('Y-m-d');
        $tgl_akhir = $request->getGet('tgl_akhir') ?? date('Y-m-d');
        $keyword   = $request->getGet('keyword');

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

        $localData = $this->db->query($sql)->getResultArray();

        $data = [
            'title'     => 'Monitoring Task ID (Mobile JKN)',
            'task_data' => $localData,
            'filter'    => compact('tgl_awal', 'tgl_akhir', 'keyword')
        ];

        return view('laporan/taskid', $data);
    }

    public function cek_bpjs_ajax()
    {
        $request = \Config\Services::request();
        $kodebooking = $request->getPost('kodebooking');

        if(empty($kodebooking)) return $this->response->setJSON(['status' => 'error']);

        $bpjs = new \App\Libraries\BpjsApi();
        $apiRes = $bpjs->request('/antrean/getlisttask', 'POST', ['kodebooking' => $kodebooking]);

        $result = [
            'wakturs' => '-', 'waktu' => '-', 'taskname' => 'Belum Ada', 'taskid' => '-', 'raw_response' => $apiRes
        ];

        if (isset($apiRes['metadata']['code']) && $apiRes['metadata']['code'] == 200) {
            $taskList = $apiRes['response'];
            if (is_array($taskList)) {
                $lastTask = end($taskList); 
                $result['taskid']   = $lastTask['taskid'];
                $result['taskname'] = $lastTask['taskname'];
                if(isset($lastTask['wakturs']) && is_numeric($lastTask['wakturs'])) $result['wakturs'] = date('H:i:s', $lastTask['wakturs']/1000);
                if(isset($lastTask['waktu']) && is_numeric($lastTask['waktu'])) $result['waktu'] = date('H:i:s', strtotime($lastTask['waktu']));
            }
        } else {
            $result['taskname'] = $apiRes['metadata']['message'] ?? 'Gagal';
        }

        return $this->response->setJSON($result);
    }

    // =========================================================================
    // BAGIAN 2: FITUR MONITORING & ANTREAN
    // =========================================================================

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

    public function get_total_sep_ajax()
    {
        $request = \Config\Services::request();
        $tgl_awal = $request->getPost('tgl_awal');
        $tgl_akhir = $request->getPost('tgl_akhir');

        $db = \Config\Database::connect();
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

    public function get_antrean_harian_ajax()
    {
        $request = \Config\Services::request();
        $tanggal = $request->getPost('tanggal'); 
        if(empty($tanggal)) $tanggal = date('Y-m-d');

        $bpjs = new \App\Libraries\BpjsApi();
        $endpoint = "/antrean/pendaftaran/tanggal/" . $tanggal;
        
        $stats = [
            'tot_belum' => 0, 'tot_selesai' => 0,
            'jkn_belum' => 0, 'jkn_selesai' => 0,
            'mjkn_belum' => 0, 'mjkn_selesai' => 0,
            'umum_belum' => 0, 'umum_selesai' => 0
        ];
        $rows = [];

        $apiRes = $bpjs->request($endpoint, 'GET');

        if (!isset($apiRes['response'])) {
             return $this->response->setJSON([
                'metadata' => ['code' => 500, 'message' => 'Gagal Koneksi/Data Kosong'],
                'stats' => $stats, 
                'rows' => []
            ]);
        }

        if (isset($apiRes['metadata']['code']) && $apiRes['metadata']['code'] == 200) {
            $listData = $apiRes['response'];
            if (is_array($listData)) {
                foreach ($listData as $item) {
                    $stts = $item['status'] ?? '';
                    $sumber = $item['sumberdata'] ?? '';
                    $isPeserta = $item['ispeserta'] ?? 'false'; 

                    if ($stts == "Belum dilayani") $stats['tot_belum']++;
                    if ($stts == "Selesai dilayani") $stats['tot_selesai']++;
                    
                    if ($stts == "Belum dilayani" && $sumber == "Bridging Antrean" && $isPeserta == "true") $stats['jkn_belum']++;
                    if ($stts == "Selesai dilayani" && $sumber == "Bridging Antrean" && $isPeserta == "true") $stats['jkn_selesai']++;

                    if ($stts == "Belum dilayani" && $sumber == "Mobile JKN") $stats['mjkn_belum']++;
                    if ($stts == "Selesai dilayani" && $sumber == "Mobile JKN") $stats['mjkn_selesai']++;

                    if ($stts == "Belum dilayani" && $isPeserta == "false") $stats['umum_belum']++;
                    if ($stts == "Selesai dilayani" && $isPeserta == "false") $stats['umum_selesai']++;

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
        $apiRes = $bpjs->request('/antrean/getlisttask', 'POST', ['kodebooking' => $kodebooking]);

        $html = '<div class="alert alert-danger">Data Task ID tidak ditemukan.</div>';

        if (isset($apiRes['metadata']['code']) && $apiRes['metadata']['code'] == 200) {
            $tasks = $apiRes['response'];
            if (is_array($tasks) && count($tasks) > 0) {
                $html = '<table class="table table-bordered table-sm table-striped table-hover">';
                $html .= '<thead class="table-dark text-center"><tr><th width="5%">ID</th><th>Nama Task</th><th width="20%">Waktu RS</th><th width="20%">Waktu BPJS</th></tr></thead><tbody>';
                
                foreach ($tasks as $t) {
                    $waktuRS = '-';
                    $rawRS = $t['wakturs'] ?? 0;
                    if(is_numeric($rawRS) && $rawRS > 0) {
                        $waktuRS = date('d-m-Y H:i:s', floor($rawRS / 1000));
                    } elseif(is_string($rawRS) && strtotime($rawRS)) {
                        $waktuRS = $rawRS; 
                    }

                    $waktuBPJS = '-';
                    $rawBPJS = $t['waktu'] ?? 0;
                    if(is_numeric($rawBPJS) && $rawBPJS > 0) {
                        $waktuBPJS = date('d-m-Y H:i:s', floor($rawBPJS / 1000));
                    } elseif(is_string($rawBPJS) && strtotime($rawBPJS)) {
                        $waktuBPJS = $rawBPJS;
                    }

                    $html .= "<tr><td class='text-center fw-bold'>{$t['taskid']}</td><td>{$t['taskname']}</td><td class='text-center'>{$waktuRS}</td><td class='text-center'>{$waktuBPJS}</td></tr>";
                }
                $html .= '</tbody></table>';
            }
        } else {
            $msg = $apiRes['metadata']['message'] ?? 'Gagal mengambil data';
            $html = '<div class="alert alert-warning">'.$msg.'</div>';
        }

        return $this->response->setBody($html);
    }

    public function update_task_bpjs_ajax()
    {
        $request = \Config\Services::request();
        $kodebooking = $request->getPost('kodebooking');
        $taskid      = $request->getPost('taskid');
        $waktu_input = $request->getPost('waktu');

        if(empty($kodebooking) || empty($taskid) || empty($waktu_input)) {
            return $this->response->setJSON(['status' => 'error', 'message' => 'Data tidak lengkap!']);
        }

        // Pastikan waktu diubah ke Integer Timestamp
        $timestamp = strtotime($waktu_input);
        if ($timestamp === false) {
             return $this->response->setJSON(['status' => 'error', 'message' => 'Format waktu salah!']);
        }
        
        $waktu_ms = $timestamp * 1000;

        $bpjs = new \App\Libraries\BpjsApi();
        $apiRes = $bpjs->request('/antrean/updatewaktu', 'POST', [
            "kodebooking" => $kodebooking,
            "taskid"      => (int)$taskid,
            "waktu"       => $waktu_ms
        ]);

        if (isset($apiRes['metadata']['code']) && $apiRes['metadata']['code'] == 200) {
            return $this->response->setJSON(['status' => 'success', 'message' => 'Berhasil Update Task ID!']);
        } else {
            $msg = $apiRes['metadata']['message'] ?? 'Gagal update ke BPJS';
            return $this->response->setJSON(['status' => 'error', 'message' => $msg]);
        }
    }

    public function monitor_task()
    {
        $data = [
            'title' => 'Monitoring & Perbaikan Task ID (Bolong)',
            'tgl_awal' => date('Y-m-d')
        ];
        return view('laporan/monitor_task', $data);
    }

    public function get_monitor_data_ajax()
    {
        $request = \Config\Services::request();
        $tanggal = $request->getPost('tanggal');
        
        $builder = $this->db->table('reg_periksa rp');
        $builder->select('rp.no_rawat as kodebooking, rp.no_rkm_medis, p.nm_pasien, pol.nm_poli, d.nm_dokter, rp.jam_reg');
        $builder->join('pasien p', 'rp.no_rkm_medis = p.no_rkm_medis');
        $builder->join('poliklinik pol', 'rp.kd_poli = pol.kd_poli');
        $builder->join('dokter d', 'rp.kd_dokter = d.kd_dokter');
        $builder->where('rp.tgl_registrasi', $tanggal);
        $builder->where('rp.stts', 'Sudah'); // Hanya yang sudah diperiksa
        
        $data = $builder->get()->getResultArray();
        
        return $this->response->setJSON($data);
    }

    public function cek_status_task_lengkap()
    {
        $request = \Config\Services::request();
        $kodebooking = $request->getPost('kodebooking');
        
        $bpjs = new \App\Libraries\BpjsApi();
        $res = $bpjs->request('/antrean/getlisttask', 'POST', ['kodebooking' => $kodebooking]);
        
        $status = [
            3 => ['status' => 0, 'waktu' => '-'],
            4 => ['status' => 0, 'waktu' => '-'],
            5 => ['status' => 0, 'waktu' => '-'],
            6 => ['status' => 0, 'waktu' => '-'],
            7 => ['status' => 0, 'waktu' => '-'],
        ];

        if (isset($res['metadata']['code']) && $res['metadata']['code'] == 200) {
            $tasks = $res['response'];
            if (is_array($tasks)) {
                foreach ($tasks as $t) {
                    $id = (int)$t['taskid'];
                    if (isset($status[$id])) {
                        $status[$id]['status'] = 1; 
                        
                        $raw = $t['waktu'];
                        $timestamp = is_numeric($raw) ? floor($raw/1000) : strtotime($raw);
                        $status[$id]['waktu'] = date('H:i', $timestamp);
                    }
                }
            }
        }

        return $this->response->setJSON($status);
    }

    // =========================================================================
    // BAGIAN 3: LOGIKA UTAMA PERBAIKAN TASK ID (REFACTORED)
    // =========================================================================

    /**
     * Entry point utama untuk tombol "Paksa Selesai" / "Lengkapi Task"
     */
    public function paksa_selesai_ajax()
    {
        $request = \Config\Services::request();
        $kodebooking = $request->getPost('kodebooking');
        $tgl_poli    = $request->getPost('tanggal') ?? date('Y-m-d');

        if (empty($kodebooking)) {
            return $this->response->setJSON(['status' => 'error', 'message' => 'Kode Booking kosong']);
        }

        // Jalankan logika perbaikan urutan
        $result = $this->runTaskSequence($kodebooking, $tgl_poli);

        return $this->response->setJSON($result);
    }

    /**
     * Alias untuk selesai full (jika ada tombol berbeda di view, logikanya disamakan saja agar konsisten)
     */
    public function selesai_full_ajax()
    {
        return $this->paksa_selesai_ajax();
    }

    /**
     * Alias untuk selesai partial
     */
    public function selesai_partial_ajax()
    {
        return $this->paksa_selesai_ajax();
    }

    // =========================================================================
    // PRIVATE METHODS (THE CORE LOGIC)
    // =========================================================================

    /**
     * Fungsi Inti: Menjalankan urutan perbaikan Task 3 s/d 7
     * (Versi FIX: Memaksa kirim ulang Task 3 agar Task 4 valid)
     */
    private function runTaskSequence($kodebooking, $tgl_poli)
    {
        date_default_timezone_set('Asia/Jakarta');
        $bpjs = new \App\Libraries\BpjsApi();

        // ---------------------------------------------------------
        // 1. Ambil Data Task Existing dari BPJS
        // ---------------------------------------------------------
        $existingTasks = [];
        $res = $bpjs->request('/antrean/getlisttask', 'POST', ['kodebooking' => $kodebooking]);
        
        if (isset($res['response']) && is_array($res['response'])) {
            foreach ($res['response'] as $t) {
                // A. Konversi data mentah ke Timestamp
                $raw = !empty($t['waktu']) ? $t['waktu'] : ($t['wakturs'] ?? 0);
                $ts = 0;
                
                if (is_numeric($raw) && strlen((string)$raw) > 11) {
                    $ts = floor($raw / 1000); // Dari milisecond
                } elseif (is_string($raw) && $raw != "") {
                    $ts = strtotime($raw);    // Dari string
                }
                
                // B. Sinkronisasi Tanggal
                // Ambil JAM-nya saja dari BPJS, tempel ke tanggal poli yang benar
                if ($ts > 0) {
                    $jam_saja = date('H:i:s', $ts); 
                    $ts_aligned = strtotime("$tgl_poli $jam_saja"); 
                    
                    $existingTasks[(int)$t['taskid']] = $ts_aligned;
                }
            }
        }

        // ---------------------------------------------------------
        // 2. Tentukan Waktu Start (Baseline)
        // ---------------------------------------------------------
        if (isset($existingTasks[3])) {
            $currentTimePointer = $existingTasks[3];
            $sumberWaktu = "Existing Task 3 BPJS";
        } else {
            $currentTimePointer = $this->getBestStartTime($kodebooking, $tgl_poli);
            $sumberWaktu = "Estimasi Lokal";
        }

        $logs = ["Start Logic: $sumberWaktu (" . date('Y-m-d H:i:s', $currentTimePointer) . ")"];
        $isBroken = false;
        $successCount = 0;

        // ---------------------------------------------------------
        // 3. Loop Task 3 sampai 7
        // ---------------------------------------------------------
        $tasks = [3, 4, 5, 6, 7];

        foreach ($tasks as $id) {
            
            $waktuKirim = 0;
            $shouldSend = true; // Default: Kita akan kirim ke BPJS

            // --- LOGIKA: Handle Existing Task ---
            if (isset($existingTasks[$id])) {
                $currentTimePointer = $existingTasks[$id]; // Update patokan waktu

                if ($id == 3) {
                    // KHUSUS TASK 3: 
                    // Walaupun sudah ada, kita tetep kirim ulang (RE-HIT) 
                    // agar status antrean di BPJS "refresh" dan siap terima Task 4.
                    $waktuKirim = $currentTimePointer;
                    $logs[] = "T{$id} Found (Re-sending to unlock sequence)...";
                } else {
                    // UNTUK TASK 4,5,6,7:
                    // Kalau sudah ada, aman untuk di-skip.
                    $logs[] = "T{$id} Skipped (Existing) - " . date('H:i:s', $currentTimePointer);
                    $shouldSend = false; 
                }
            } 
            // --- LOGIKA: Task Belum Ada ---
            else {
                // Hitung waktu baru berdasarkan interval
                $waktuKirim = $this->calculateNextTime($currentTimePointer, $id, $tgl_poli);
                $currentTimePointer = $waktuKirim; // Update patokan waktu
            }

            // Jika rantai sebelumnya putus, batalkan sisa task
            if ($isBroken) {
                $logs[] = "T{$id} Aborted (Chain Broken)";
                continue;
            }

            // Jika diputuskan tidak perlu kirim (karena existing task 4+), lanjut loop
            if (!$shouldSend) continue;
            
            // Eksekusi Kirim ke BPJS
            $payload = [
                "kodebooking" => $kodebooking,
                "taskid"      => $id,
                "waktu"       => (int)$waktuKirim * 1000 // Wajib Milisecond
            ];

            $apiRes = $bpjs->request('/antrean/updatewaktu', 'POST', $payload);
            $msg = $apiRes['metadata']['message'] ?? 'Unknown Error';
            $jamLog = date('Y-m-d H:i:s', $waktuKirim);

            if (isset($apiRes['metadata']['code']) && $apiRes['metadata']['code'] == 200) {
                $successCount++;
                $logs[] = "T{$id} Sent OK ($jamLog)";
                usleep(300000); // Delay 0.3 detik
            } 
            // Jika respon "Sudah Ada", kita anggap SUKSES (karena tujuan re-hit Task 3 tercapai)
            elseif (stripos($msg, 'sudah ada') !== false || stripos($msg, 'exist') !== false) {
                $logs[] = "T{$id} Verified (BPJS says exists) ($jamLog)";
            } 
            else {
                $logs[] = "T{$id} FAILED: $msg ($jamLog)";
                // Jika gagal, set broken true agar loop berhenti.
                $isBroken = true; 
            }
        }

        return [
            'status'  => $isBroken ? 'error' : 'success',
            'message' => $isBroken ? 'Proses terhenti karena error BPJS.' : 'Sinkronisasi Task ID Selesai.',
            'debug'   => $logs
        ];
    }

    /**
     * Helper: Mencari waktu awal terbaik (Estimasi MJKN > Jadwal Dokter > Jam Reg > Jam 8 Pagi)
     */
    private function getBestStartTime($kodebooking, $tgl_poli)
    {
        // Cek 1: Referensi Mobile JKN (Paling Akurat untuk Task 3)
        $mjkn = $this->db->table('referensi_mobilejkn_bpjs')
                   ->select('estimasidilayani')
                   ->where('nobooking', $kodebooking)
                   ->get()->getRowArray();

        if ($mjkn && !empty($mjkn['estimasidilayani'])) {
            $raw = $mjkn['estimasidilayani'];
            if (is_numeric($raw) && strlen((string)$raw) > 11) {
                return floor($raw / 1000);
            } else {
                return strtotime($raw); // Asumsi format tanggal lengkap
            }
        }

        // Cek 2: Jam Praktek Dokter
        $reg = $this->db->table('reg_periksa')->select('kd_dokter')->where('no_rawat', $kodebooking)->get()->getRowArray();
        if ($reg) {
            $namahari = date('l', strtotime($tgl_poli));
            $daysMap = ['Sunday'=>'AKHAD', 'Monday'=>'SENIN', 'Tuesday'=>'SELASA', 'Wednesday'=>'RABU', 'Thursday'=>'KAMIS', 'Friday'=>'JUMAT', 'Saturday'=>'SABTU'];
            $hariIndo = $daysMap[$namahari] ?? 'SENIN';

            $jadwal = $this->db->table('jadwal')
                         ->select('jam_mulai')
                         ->where('kd_dokter', $reg['kd_dokter'])
                         ->where('hari_kerja', $hariIndo)
                         ->get()->getRowArray();
            
            if ($jadwal && !empty($jadwal['jam_mulai'])) {
                return strtotime("$tgl_poli " . $jadwal['jam_mulai']);
            }
        }

        // Cek 3: Jam Registrasi
        $regInfo = $this->db->table('reg_periksa')->select('jam_reg')->where('no_rawat', $kodebooking)->get()->getRowArray();
        if ($regInfo && !empty($regInfo['jam_reg'])) {
            return strtotime("$tgl_poli " . $regInfo['jam_reg']);
        }

        // Fallback: Jam 08:00
        return strtotime("$tgl_poli 08:00:00");
    }

    /**
     * Helper: Menghitung waktu task berikutnya agar logis & tidak menembus masa depan
     */
    private function calculateNextTime($lastTimestamp, $taskId, $tgl_poli)
{
    // Konversi menit ke detik untuk mendapatkan variasi waktu yang detail
    // Format: $intervals[TASK_ID_TUJUAN] = [Min_Detik, Max_Detik]
    
    $intervals = [
        // Task 3 biasanya adalah waktu tunggu poli (dari admisi/checkin). 
        // Karena tidak direquest, saya set default kecil (misal 1-5 menit)
        3 => [1 * 60, 5 * 60],   

        // Dari Task 3 ke 4 (Layanan Poli): 15 - 30 menit
        4 => [15 * 60, 30 * 60], 

        // Dari Task 4 ke 5 (Selesai Layanan - Farmasi): 8 - 15 menit
        5 => [8 * 60, 15 * 60],  

        // Dari Task 5 ke 6 (Farmasi - Racik Obat): 5 - 20 menit
        6 => [5 * 60, 20 * 60], 

        // Dari Task 6 ke 7 (Selesai Obat/Pulang): 20 - 60 menit
        7 => [20 * 60, 60 * 60]  
    ];

    // Ambil range detik, default 5-10 menit jika ID tidak ada di list
    $range = $intervals[$taskId] ?? [300, 600]; 
    
    // Generate waktu acak dalam satuan DETIK (bukan menit dikali 60)
    // Ini membuat selisih waktu sangat bervariasi (sampai ke detiknya)
    $addSeconds = rand($range[0], $range[1]);
    
    $newTime = $lastTimestamp + $addSeconds;

    // --- VALIDASI LOGIKA (TETAP DIPERTAHANKAN) ---

    // Validasi 1: Waktu tidak boleh mundur atau sama persis
    if ($newTime <= $lastTimestamp) {
        $newTime = $lastTimestamp + rand(65, 120); // Tambah 65-120 detik random
    }

    // Validasi 2: Proteksi Future Date (Jika hari ini, tidak boleh melebihi jam sekarang)
    $now = time();
    if ($tgl_poli == date('Y-m-d')) {
        if ($newTime > $now) {
            $diff = $now - $lastTimestamp;
            
            if ($diff < 60) {
                // Jika mepet sekali dengan sekarang, mundur 5-10 detik dari sekarang
                $newTime = $now - rand(5, 10); 
            } else {
                // Ambil titik tengah acak agar tidak selalu persis di tengah
                $randomFactor = rand(40, 60) / 100; // 40% - 60% dari selisih
                $newTime = $lastTimestamp + floor($diff * $randomFactor);
            }

            // Safety net terakhir
            if ($newTime <= $lastTimestamp) $newTime = $now;
        }
    }

    return $newTime;
}

    private function getDokterList()
    {
        return $this->db->table('bridging_sep')
            ->select('nmdpdjp')
            ->distinct()
            ->where('nmdpdjp !=', '')
            ->orderBy('nmdpdjp', 'ASC')
            ->get()
            ->getResultArray();
    }
}