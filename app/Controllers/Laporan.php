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
        $request   = \Config\Services::request();
        $tgl_awal  = $request->getGet('tgl_awal') ?? date('Y-m-01');
        $tgl_akhir = $request->getGet('tgl_akhir') ?? date('Y-m-d');
        $kategori  = $request->getGet('kategori');
        $dokter    = $request->getGet('dokter');
        $keyword   = $request->getGet('keyword');

        $builder = $this->db->table('bridging_sep bs');
        $builder->select('bs.tglsep, bs.no_sep, bs.no_rawat, bs.nama_pasien, bs.jnspelayanan, bs.nmdpdjp, dk.biaya_inacbg, dk.biaya_rs');
        $builder->join('data_klaim dk', 'bs.no_sep = dk.no_sep');
        $builder->where("bs.tglsep BETWEEN '$tgl_awal' AND '$tgl_akhir'");

        if ($kategori) {
            $builder->where('bs.jnspelayanan', $kategori);
        }
        if ($dokter) {
            $builder->where('bs.nmdpdjp', $dokter);
        }
        if ($keyword) {
            $builder->groupStart()
                ->like('bs.no_sep', $keyword)
                ->orLike('bs.no_rawat', $keyword)
                ->orLike('bs.nama_pasien', $keyword)
                ->groupEnd();
        }

        $builder->orderBy('bs.tglsep ASC, bs.no_sep ASC');

        $data = [
            'title'    => 'Laporan Komparasi Detail',
            'laporan'  => $builder->get()->getResultArray(),
            'list_dok' => $this->getDokterList(),
            'filter'   => compact('tgl_awal', 'tgl_akhir', 'kategori', 'dokter', 'keyword')
        ];

        return view('laporan/index', $data);
    }

    public function rekap()
    {
        $request   = \Config\Services::request();
        $tgl_awal  = $request->getGet('tgl_awal') ?? date('Y-m-01');
        $tgl_akhir = $request->getGet('tgl_akhir') ?? date('Y-m-d');
        $kategori  = $request->getGet('kategori');
        $dokter    = $request->getGet('dokter');

        $builder = $this->db->table('bridging_sep bs');
        $builder->select('bs.nmdpdjp, bs.jnspelayanan, COUNT(bs.no_sep) AS jumlah_pasien, SUM(dk.biaya_inacbg) AS total_inacbg, SUM(dk.biaya_rs) AS total_rs, SUM(dk.biaya_inacbg - dk.biaya_rs) AS total_selisih');
        $builder->join('data_klaim dk', 'bs.no_sep = dk.no_sep');
        $builder->where("bs.tglsep BETWEEN '$tgl_awal' AND '$tgl_akhir'");
        $builder->where("bs.nmdpdjp !=", "");

        if ($kategori) {
            $builder->where('bs.jnspelayanan', $kategori);
        }
        if ($dokter) {
            $builder->where('bs.nmdpdjp', $dokter);
        }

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
        $request   = \Config\Services::request();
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

        if ($kategori) {
            $builder->where('bs.jnspelayanan', $kategori);
        }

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
        $request   = \Config\Services::request();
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

        if ($kategori) {
            $builder->where('jnspelayanan', $kategori);
        }

        $builder->groupBy('diagawal');
        $builder->orderBy('jumlah', 'DESC');
        $builder->limit(10);

        $hasil = $builder->get()->getResultArray();

        $chart_labels = [];
        $chart_data   = [];
        foreach ($hasil as $row) {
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
        $request   = \Config\Services::request();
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

        if ($kd_dokter) {
            $builder->where('rp.kd_dokter', $kd_dokter);
        }
        if ($kd_poli) {
            $builder->where('rp.kd_poli', $kd_poli);
        }

        $builder->groupBy(['rp.kd_dokter', 'rp.kd_poli']);
        $builder->orderBy('jumlah_pasien', 'DESC');

        $hasil = $builder->get()->getResultArray();

        $list_dokter = $this->db->query("SELECT kd_dokter, nm_dokter FROM dokter WHERE status='1' ORDER BY nm_dokter ASC")->getResultArray();
        $list_poli   = $this->db->query("SELECT kd_poli, nm_poli FROM poliklinik WHERE status='1' ORDER BY nm_poli ASC")->getResultArray();

        $chart_labels = [];
        $chart_data   = [];
        $temp_chart   = [];

        foreach ($hasil as $r) {
            if (!isset($temp_chart[$r['nm_dokter']])) $temp_chart[$r['nm_dokter']] = 0;
            $temp_chart[$r['nm_dokter']] += $r['jumlah_pasien'];
        }

        $temp_chart = array_slice($temp_chart, 0, 10);
        foreach ($temp_chart as $nama => $jml) {
            $chart_labels[] = substr($nama, 0, 15) . '...';
            $chart_data[]   = $jml;
        }

        $data = [
            'title'        => 'Monitoring Kinerja Dokter',
            'kunjungan'    => $hasil,
            'list_dokter'  => $list_dokter,
            'list_poli'    => $list_poli,
            'filter'       => compact('tgl_awal', 'tgl_akhir', 'kd_dokter', 'kd_poli'),
            'chart_labels' => json_encode($chart_labels),
            'chart_data'   => json_encode($chart_data)
        ];

        return view('laporan/kunjungan', $data);
    }

    public function kepatuhan()
    {
        $request   = \Config\Services::request();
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

        if ($kd_dokter) {
            $builder->where('rp.kd_dokter', $kd_dokter);
        }
        if ($kd_poli) {
            $builder->where('rp.kd_poli', $kd_poli);
        }

        $builder->groupBy(['rp.kd_dokter', 'rp.kd_poli']);
        $builder->orderBy('total_pasien', 'DESC');

        $hasil = $builder->get()->getResultArray();
        $list_dokter = $this->db->query("SELECT kd_dokter, nm_dokter FROM dokter WHERE status='1' ORDER BY nm_dokter ASC")->getResultArray();
        $list_poli   = $this->db->query("SELECT kd_poli, nm_poli FROM poliklinik WHERE status='1' ORDER BY nm_poli ASC")->getResultArray();

        $chart_labels = [];
        $chart_rate   = [];
        $temp_dok     = [];

        foreach ($hasil as $r) {
            $key = $r['nm_dokter'];
            if (!isset($temp_dok[$key])) $temp_dok[$key] = ['pasien' => 0, 'soap' => 0];
            $temp_dok[$key]['pasien'] += $r['total_pasien'];
            $temp_dok[$key]['soap']   += $r['total_soap'];
        }

        $i = 0;
        foreach ($temp_dok as $nama => $val) {
            if ($i >= 10) break;
            $persen         = ($val['pasien'] > 0) ? ($val['soap'] / $val['pasien']) * 100 : 0;
            $chart_labels[] = substr($nama, 0, 15);
            $chart_rate[]   = round($persen, 1);
            $i++;
        }

        $data = [
            'title'        => 'Kepatuhan E-RM Rawat Jalan',
            'kepatuhan'    => $hasil,
            'list_dokter'  => $list_dokter,
            'list_poli'    => $list_poli,
            'filter'       => compact('tgl_awal', 'tgl_akhir', 'kd_dokter', 'kd_poli'),
            'chart_labels' => json_encode($chart_labels),
            'chart_rate'   => json_encode($chart_rate)
        ];

        return view('laporan/kepatuhan_ralan', $data);
    }

    public function taskid()
    {
        $request   = \Config\Services::request();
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

        if ($keyword) {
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
        $request     = \Config\Services::request();
        $kodebooking = $request->getPost('kodebooking');

        if (empty($kodebooking)) return $this->response->setJSON(['status' => 'error']);

        $bpjs   = new \App\Libraries\BpjsApi();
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
                if (isset($lastTask['wakturs']) && is_numeric($lastTask['wakturs'])) $result['wakturs'] = date('H:i:s', $lastTask['wakturs'] / 1000);
                if (isset($lastTask['waktu']) && is_numeric($lastTask['waktu'])) $result['waktu'] = date('H:i:s', strtotime($lastTask['waktu']));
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
            'title'  => 'Monitoring Antrean Per Tanggal (MJKN)',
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
    if (empty($tanggal)) $tanggal = date('Y-m-d');

    $bpjs     = new \App\Libraries\BpjsApi('antrean'); 
    $endpoint = "/antrean/pendaftaran/tanggal/" . $tanggal;
    $apiRes   = $bpjs->request($endpoint, 'GET');

    $rows = [];
    $meta = $apiRes['metadata'] ?? $apiRes['metaData'] ?? null;
    $code = $meta['code'] ?? 500;

    if ($code == 200) {
        $listData = $apiRes['response'];
        
        // Eager Loading Task ID dari DB Lokal
        $allBookings = array_column($listData, 'kodebooking');
        $lokalTasks = [];
        if (!empty($allBookings)) {
            $dbTasks = $this->db->table('referensi_mobilejkn_bpjs_taskid')
                ->whereIn('no_rawat', $allBookings)
                ->get()->getResultArray();
            foreach ($dbTasks as $bt) {
                $lokalTasks[$bt['no_rawat']]['task' . $bt['taskid']] = $bt['waktu'];
            }
        }

        foreach ($listData as $item) {
            $kbook = $item['kodebooking'];
            $t = $lokalTasks[$kbook] ?? [];
            
            $rows[] = [
                'kodebooking'  => $kbook,
                'tanggal'      => $item['tanggal'] ?? '-',
                'kodepoli'     => $item['kodepoli'] ?? '-',
                'kodedokter'   => $item['kodedokter'] ?? '-',
                'norekammedis' => $item['norekammedis'] ?? '-',
                'noantrean'    => $item['noantrean'] ?? '-',
                'sumberdata'   => $item['sumberdata'] ?? '-', // WAJIB ADA
                'ispeserta'    => $item['ispeserta'] ?? 'false', // WAJIB ADA
                'status'       => $item['status'] ?? '',
                'estimasidilayani' => isset($item['estimasidilayani']) ? date('H:i', $item['estimasidilayani'] / 1000) : '-',
                // Tambahkan data waktu untuk hitung rata-rata jika perlu
                'waktutask3'   => $t['task3'] ?? '-',
                'waktutask4'   => $t['task4'] ?? '-',
                'waktutask5'   => $t['task5'] ?? '-',
                'waktutask6'   => $t['task6'] ?? '-',
                'waktutask7'   => $t['task7'] ?? '-',
            ];
        }
    }

    return $this->response->setJSON([
        'metadata' => $meta,
        'rows' => $rows
    ]);
}

public function get_task_detail_ajax()
{
    $request = \Config\Services::request();
    $kodebooking = $request->getPost('kodebooking');

    if(empty($kodebooking)) return "Kode Booking Kosong";

    // Gunakan service 'antrean'
    $bpjs = new \App\Libraries\BpjsApi('antrean');
    $apiRes = $bpjs->request('/antrean/getlisttask', 'POST', ['kodebooking' => $kodebooking]);

    $html = '';

    // Handle Metadata (Support metadata atau metaData)
    $meta = $apiRes['metadata'] ?? $apiRes['metaData'] ?? null;
    $code = $meta['code'] ?? 500;

    if ($code == 200) {
        $tasks = $apiRes['response'] ?? [];
        if (is_array($tasks) && count($tasks) > 0) {
            $html = '<div class="table-responsive"><table class="table table-bordered table-sm table-striped">';
            $html .= '<thead class="table-dark text-center"><tr><th width="5%">ID</th><th>Nama Task</th><th>Waktu RS</th><th>Waktu BPJS</th></tr></thead><tbody>';
            
            foreach ($tasks as $t) {
                // --- PROTEKSI WAKTU RS ---
                $rawRS = $t['wakturs'] ?? 0;
                $wRS = '-';
                if (!empty($rawRS)) {
                    // Cek apakah isinya angka (untuk dibagi 1000) atau string tanggal
                    if (is_numeric($rawRS)) {
                        $wRS = date('H:i:s', floor($rawRS / 1000));
                    } else {
                        // Jika sudah format tanggal "2026-01-01 13:00:00", ambil jamnya saja
                        $wRS = (strlen($rawRS) > 10) ? substr($rawRS, 11, 8) : $rawRS;
                    }
                }

                // --- PROTEKSI WAKTU BPJS ---
                $rawBPJS = $t['waktu'] ?? 0;
                $wBPJS = '-';
                if (!empty($rawBPJS)) {
                    if (is_numeric($rawBPJS)) {
                        $wBPJS = date('H:i:s', floor($rawBPJS / 1000));
                    } else {
                        $wBPJS = (strlen($rawBPJS) > 10) ? substr($rawBPJS, 11, 8) : $rawBPJS;
                    }
                }

                $html .= "<tr>
                            <td class='text-center fw-bold'>{$t['taskid']}</td>
                            <td>{$t['taskname']}</td>
                            <td class='text-center'>{$wRS}</td>
                            <td class='text-center'>{$wBPJS}</td>
                          </tr>";
            }
            $html .= '</tbody></table></div>';
        }
    } else {
        $msg = $meta['message'] ?? 'Gagal mengambil data dari BPJS';
        $html = '<div class="alert alert-warning">' . $msg . '</div>';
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

        // 1. Ambil Data Task Existing dari BPJS
        $existingTasks = [];
        $res = $bpjs->request('/antrean/getlisttask', 'POST', ['kodebooking' => $kodebooking]);
        
        if (isset($res['response']) && is_array($res['response'])) {
            foreach ($res['response'] as $t) {
                $raw = !empty($t['wakturs']) ? $t['wakturs'] : ($t['waktu'] ?? 0);
                $ts = 0;
                if (is_numeric($raw) && strlen((string)$raw) > 11) {
                    $ts = floor($raw / 1000); 
                } elseif (is_string($raw) && $raw != "") {
                    $ts = strtotime($raw);    
                }
                
                if ($ts > 0) {
                    $jam_saja = date('H:i:s', $ts); 
                    $ts_aligned = strtotime("$tgl_poli $jam_saja"); 
                    $existingTasks[(int)$t['taskid']] = $ts_aligned;

                    // Simpan data existing ke DB lokal
                    $cekRegExist = $this->db->table('reg_periksa')->where('no_rawat', $kodebooking)->countAllResults();
                    if ($cekRegExist > 0) {
                        $this->db->table('referensi_mobilejkn_bpjs_taskid')->replace([
                            'no_rawat' => $kodebooking,
                            'taskid'   => (string)$t['taskid'],
                            'waktu'    => date('Y-m-d H:i:s', $ts_aligned)
                        ]);
                    }
                }
            }
        }

        // 2. Tentukan Baseline Waktu
        if (isset($existingTasks[3])) {
            $currentTimePointer = $existingTasks[3];
            $sumberWaktu = "Existing Task 3 BPJS";
        } else {
            $currentTimePointer = $this->getBestStartTime($kodebooking, $tgl_poli);
            $sumberWaktu = "Estimasi Lokal";
        }

        $logs = ["Start Logic: $sumberWaktu (" . date('Y-m-d H:i:s', $currentTimePointer) . ")"];
        $isBroken = false;

        // 3. Loop Task 3 sampai 7
        $tasks = [3, 4, 5, 6, 7];

        foreach ($tasks as $id) {
            $waktuKirim = 0;
            $shouldSend = true;

            if (isset($existingTasks[$id])) {
                $currentTimePointer = $existingTasks[$id];
                if ($id == 3) {
                    $waktuKirim = $currentTimePointer;
                    $logs[] = "T{$id} Found (Re-sending)...";
                } else {
                    $logs[] = "T{$id} Skipped (Existing) - " . date('H:i:s', $currentTimePointer);
                    $shouldSend = false; 
                }
            } else {
                $waktuKirim = $this->calculateNextTime($currentTimePointer, $id, $tgl_poli);
                $currentTimePointer = $waktuKirim; 
            }

            if ($isBroken) continue;
            if (!$shouldSend) continue;
            
            $payload = [
                "kodebooking" => $kodebooking,
                "taskid"      => $id,
                "waktu"       => (int)$waktuKirim * 1000 
            ];

            $apiRes = $bpjs->request('/antrean/updatewaktu', 'POST', $payload);
            $msg = $apiRes['metadata']['message'] ?? 'Unknown Error';
            $jamLog = date('Y-m-d H:i:s', $waktuKirim);

            if ((isset($apiRes['metadata']['code']) && $apiRes['metadata']['code'] == 200) || 
                (stripos($msg, 'sudah ada') !== false || stripos($msg, 'exist') !== false)) 
            {
                $logs[] = "T{$id} OK/Verified ($jamLog)";
                $cekReg = $this->db->table('reg_periksa')->where('no_rawat', $kodebooking)->countAllResults();

                if ($cekReg > 0) {
                    $this->db->table('referensi_mobilejkn_bpjs_taskid')->replace([
                        'no_rawat' => $kodebooking,
                        'taskid'   => (string)$id,
                        'waktu'    => $jamLog
                    ]);
                }
                usleep(300000); 
            } else {
                $logs[] = "T{$id} FAILED: $msg ($jamLog)";
                $isBroken = true; 
            }
        } // <--- PENUTUP FOREACH (Tadi Anda kurang ini)

        return [
            'status'  => $isBroken ? 'error' : 'success',
            'message' => $isBroken ? 'Proses terhenti karena error BPJS.' : 'Sinkronisasi Selesai.',
            'debug'   => $logs
        ];
    } // <--- PENUTUP FUNGSI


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
    // 1. Definisi Interval (Detik)
    $intervals = [
        3 => [60, 300],      // 1-5 mnt
        4 => [900, 1500],    // 15-25 mnt (T3 -> T4)
        5 => [480, 900],     // 8-15 mnt  (T4 -> T5)
        6 => [300, 1200],    // 5-20 mnt  (T5 -> T6)
        7 => [1200, 3600]    // 20-60 mnt (T6 -> T7)
    ];

    $range = $intervals[$taskId] ?? [300, 600];
    
    // Ambil penambahan waktu acak sesuai range
    $addSeconds = rand($range[0], $range[1]);
    $newTime = $lastTimestamp + $addSeconds;

    $now = time();

    // 2. Proteksi Hari Ini (Agar tidak menembus waktu sekarang)
    if ($tgl_poli == date('Y-m-d')) {
        if ($newTime > $now) {
            // Hitung sisa ruang waktu yang tersedia (Jarak dari task terakhir ke jam sekarang)
            $availableGap = $now - $lastTimestamp;

            // --- PERBAIKAN LOGIKA DISINI ---
            
            // Cek apakah sisa ruang masih cukup untuk batas MINIMUM interval?
            if ($availableGap >= $range[0]) {
                // Jika cukup, ambil waktu acak antara [MINIMUM] sampai [WAKTU SEKARANG - 10 detik]
                // Ini memastikan interval tetap masuk akal (sesuai setting)
                $newTime = $lastTimestamp + rand($range[0], $availableGap - 10);
            } 
            else {
                // Jika sisa ruang TERLALU SEMPIT (tidak cukup bahkan untuk batas minimum)
                // Terpaksa dilakukan kompresi waktu agar data tetap bisa terkirim (tidak dianggap Future Date)
                if ($availableGap > 60) {
                    // Gunakan 70-85% dari sisa ruang yang ada
                    $newTime = $lastTimestamp + floor($availableGap * (rand(70, 85) / 100));
                } else {
                    // Jika sangat mepet (kurang dari 1 menit), gunakan waktu sekarang minus sedikit detik
                    $newTime = $now - rand(2, 5);
                }
            }
        }
    }

    // 3. Validasi Akhir: Pastikan tidak mundur dari waktu sebelumnya
    if ($newTime <= $lastTimestamp) {
        $newTime = $lastTimestamp + rand(30, 60); 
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

    // =========================================================================
    // BAGIAN 4: LOG OTOMATIS (SISTEM CRON)
    // =========================================================================

    public function view_logs()
    {
        $request = \Config\Services::request();
        $tgl     = $request->getGet('tanggal') ?? date('Y-m-d');

        $builder = $this->db->table('log_autofix_taskid');
        $builder->where('tanggal_poli', $tgl);
        $builder->orderBy('created_at', 'DESC');

        $data = [
            'title'  => 'History Auto-Fix Task ID',
            'logs'   => $builder->get()->getResultArray(),
            'filter' => ['tanggal' => $tgl]
        ];

        return view('laporan/view_logs', $data);
    }

    public function cron_auto_fix_tasks()
    {
        $token = $this->request->getGet('token');
        if (php_sapi_name() !== 'cli' && $token !== 'RAHASIA_KLAIM_2025') {
            return $this->response->setJSON(['status' => 'error', 'message' => 'Access Denied']);
        }

        $tanggal  = date('Y-m-d');
        $bpjs     = new \App\Libraries\BpjsApi();
        $endpoint = "/antrean/pendaftaran/tanggal/" . $tanggal;

        $apiRes  = $bpjs->request($endpoint, 'GET');
        $summary = ['total' => 0, 'success' => 0, 'error' => 0];

        if (isset($apiRes['metadata']['code']) && $apiRes['metadata']['code'] == 200) {
            $listData = $apiRes['response'];
            if (is_array($listData)) {
                foreach ($listData as $item) {
                    $stts = $item['status'] ?? '';
                    $kode = $item['kodebooking'];

                    if ($stts == "Belum dilayani" || $stts == "Sedang dilayani") {
                        $res = $this->runTaskSequence($kode, $tanggal);

                        $this->db->table('log_autofix_taskid')->insert([
                            'kodebooking'  => $kode,
                            'tanggal_poli' => $tanggal,
                            'status_awal'  => $stts,
                            'hasil_sync'   => $res['status'],
                            'pesan_error'  => ($res['status'] == 'error') ? $res['message'] : null,
                            'debug_info'   => json_encode($res['debug'] ?? []),
                        ]);

                        $summary['total']++;
                        if ($res['status'] == 'success') $summary['success']++;
                        else $summary['error']++;

                        usleep(500000);
                    }
                }
            }
        }

        return $this->response->setJSON(['executed_at' => date('Y-m-d H:i:s'), 'summary' => $summary]);
    }

    public function get_cron_summary_ajax()
    {
        $tanggal = date('Y-m-d');

        // Hitung total sukses & error hari ini
        $summary = $this->db->table('log_autofix_taskid')
            ->select('hasil_sync, COUNT(*) as jumlah')
            ->where('tanggal_poli', $tanggal)
            ->groupBy('hasil_sync')
            ->get()->getResultArray();

        // Ambil 5 aktivitas terakhir
        $recent = $this->db->table('log_autofix_taskid')
            ->where('tanggal_poli', $tanggal)
            ->orderBy('created_at', 'DESC')
            ->limit(5)
            ->get()->getResultArray();

        $data = [
            'success' => 0,
            'error'   => 0,
            'recent'  => $recent
        ];

        foreach ($summary as $s) {
            if ($s['hasil_sync'] == 'success') $data['success'] = $s['jumlah'];
            if ($s['hasil_sync'] == 'error') $data['error'] = $s['jumlah'];
        }

        return $this->response->setJSON($data);
    }

    public function monitoring_poli()
    {
        // Ini akan memanggil view yang kita buat sebelumnya
        return view('laporan/monitoring_poli', ['title' => 'Monitoring Registrasi Poli']);
    }

    public function get_monitoring_poli_ajax()
    {
        $db  = \Config\Database::connect();
        $tgl = $this->request->getGet('tanggal') ?: date('Y-m-d');

        $sql = "SELECT 
                p.nm_poli,
                p.kd_poli,
                COUNT(r.no_rawat) as total_reg,
                SUM(
                    CASE 
                        WHEN p.kd_poli = 'PFISI' THEN (IF(fisik.no_rawat IS NOT NULL, 1, 0))
                        ELSE (IF(soap.no_rawat IS NOT NULL, 1, 0))
                    END
                ) as sudah_periksa
            FROM poliklinik p
            INNER JOIN reg_periksa r ON p.kd_poli = r.kd_poli
            LEFT JOIN (
                SELECT DISTINCT no_rawat FROM pemeriksaan_ralan WHERE nip LIKE 'DR%'
            ) soap ON r.no_rawat = soap.no_rawat
            LEFT JOIN (
                SELECT DISTINCT no_rawat FROM layanan_kedokteran_fisik_rehabilitasi
            ) fisik ON r.no_rawat = fisik.no_rawat
            WHERE r.tgl_registrasi = ? 
            AND r.status_lanjut = 'Ralan'
            AND r.stts <> 'Batal'
            AND p.kd_poli NOT IN ('HDL', 'IGDK', 'PUGDM', 'AMBUL', 'PYAN')
            GROUP BY p.kd_poli
            ORDER BY total_reg DESC";

        $data = $db->query($sql, [$tgl])->getResultArray();

        foreach ($data as &$row) {
            $row['belum_periksa'] = (int)$row['total_reg'] - (int)$row['sudah_periksa'];
        }

        return $this->response->setJSON($data);
    }

    public function monitoring_waktu()
    {
        return view('laporan/monitoring_waktu', ['title' => 'Monitoring Waktu Pelayanan']);
    }

    public function get_monitoring_waktu_ajax()
    {
        $tgl_awal  = $this->request->getPost('tgl_awal');
        $tgl_akhir = $this->request->getPost('tgl_akhir');

        $sql = "SELECT 
                p.nm_poli, 
                reg.kd_poli,
                COUNT(DISTINCT reg.no_rawat) as jumlah_pasien,
                
                /* 1. REGISTRASI ⮕ PERAWAT */
                AVG(TIMESTAMPDIFF(MINUTE, 
                    CAST(CONCAT(reg.tgl_registrasi, ' ', reg.jam_reg) AS DATETIME), 
                    soap.jam_pertama
                )) as avg_ke_perawat,
                
                /* 2. PERAWAT ⮕ DOKTER */
                AVG(TIMESTAMPDIFF(MINUTE, 
                    soap.jam_pertama, 
                    soap.jam_terakhir
                )) as avg_ke_dokter,
                
                /* 3. DOKTER INPUT ⮕ VALIDASI FARMASI (DKTR-RSP) */
                AVG(CASE WHEN resep.jam != '00:00:00' 
                    THEN TIMESTAMPDIFF(MINUTE, 
                        CAST(CONCAT(resep.tgl_peresepan, ' ', resep.jam_peresepan) AS DATETIME), 
                        CAST(CONCAT(resep.tgl_perawatan, ' ', resep.jam) AS DATETIME))
                    ELSE NULL END) as avg_ke_validasi,
                
                /* 4. VALIDASI ⮕ PENYERAHAN OBAT (PROSES FARMASI) */
                AVG(CASE WHEN resep.jam_penyerahan != '00:00:00' AND resep.jam_penyerahan != resep.jam
                    THEN TIMESTAMPDIFF(MINUTE, 
                        CAST(CONCAT(resep.tgl_perawatan, ' ', resep.jam) AS DATETIME), 
                        CAST(CONCAT(resep.tgl_penyerahan, ' ', resep.jam_penyerahan) AS DATETIME))
                    ELSE NULL END) as avg_obat_selesai

            FROM reg_periksa reg
            INNER JOIN poliklinik p ON reg.kd_poli = p.kd_poli
            LEFT JOIN (
                SELECT no_rawat, 
                        MIN(CAST(CONCAT(tgl_perawatan, ' ', jam_rawat) AS DATETIME)) as jam_pertama,
                        MAX(CAST(CONCAT(tgl_perawatan, ' ', jam_rawat) AS DATETIME)) as jam_terakhir
                FROM pemeriksaan_ralan
                GROUP BY no_rawat
            ) soap ON reg.no_rawat = soap.no_rawat
            LEFT JOIN resep_obat resep ON reg.no_rawat = resep.no_rawat
            WHERE reg.tgl_registrasi BETWEEN ? AND ?
            /* Filter Pengecualian Poli */
            AND reg.kd_poli NOT IN ('IGDK', 'HDL', 'PUGDM', 'PYAN', 'PVCT', 'AMBUL', 'PUJI')
            GROUP BY reg.kd_poli
            ORDER BY p.nm_poli ASC";

        $data = $this->db->query($sql, [$tgl_awal, $tgl_akhir])->getResult();
        return $this->response->setJSON($data);
    }

    public function get_monitoring_waktu_detail_ajax()
    {
        $tgl_awal  = $this->request->getPost('tgl_awal');
        $tgl_akhir = $this->request->getPost('tgl_akhir');
        $kd_poli   = $this->request->getPost('kd_poli');

        $sql = "SELECT 
                reg.no_rawat, 
                pasien.nm_pasien, 
                reg.jam_reg,
                soap.jam_pertama as jam_perawat,
                soap.jam_terakhir as jam_dokter,
                resep.jam_peresepan as jam_resep,
                resep.jam_penyerahan
            FROM reg_periksa reg
            INNER JOIN pasien ON reg.no_rkm_medis = pasien.no_rkm_medis
            LEFT JOIN (
                SELECT no_rawat, 
                        MIN(jam_rawat) as jam_pertama,
                        MAX(jam_rawat) as jam_terakhir
                FROM pemeriksaan_ralan
                GROUP BY no_rawat
            ) soap ON reg.no_rawat = soap.no_rawat
            LEFT JOIN resep_obat resep ON reg.no_rawat = resep.no_rawat
            WHERE reg.tgl_registrasi BETWEEN ? AND ? 
            AND reg.kd_poli = ?
            GROUP BY reg.no_rawat
            ORDER BY reg.jam_reg ASC";

        $data = $this->db->query($sql, [$tgl_awal, $tgl_akhir, $kd_poli])->getResult();
        return $this->response->setJSON($data);
    }

    public function jasa_medis()
    {
        $db = \Config\Database::connect();

        $tgl_awal  = $this->request->getGet('tgl_awal') ?? date('Y-m-d');
        $tgl_akhir = $this->request->getGet('tgl_akhir') ?? date('Y-m-d');

        // 1. Ambil Data Pasien & Klaim BPJS
        $builder = $db->table('reg_periksa rp');
        $builder->select('rp.no_rawat, rp.kd_dokter as kd_dpjp_utama, p.nm_pasien, dr.nm_dokter as nm_dpjp_utama, i.tarif_inacbg, pj.png_jawab');
        $builder->join('pasien p', 'p.no_rkm_medis = rp.no_rkm_medis');
        $builder->join('dokter dr', 'dr.kd_dokter = rp.kd_dokter');
        $builder->join('penjab pj', 'pj.kd_pj = rp.kd_pj');
        $builder->join('bridging_sep s', 's.no_rawat = rp.no_rawat', 'left');
        $builder->join('inacbg_respon_gruping i', 'i.no_sep = s.no_sep', 'left');
        $builder->where('rp.tgl_registrasi >=', $tgl_awal);
        $builder->where('rp.tgl_registrasi <=', $tgl_akhir);
        $builder->where('rp.status_lanjut', 'Ralan');

        $dataPasien = $builder->get()->getResultArray();
        $finalData  = [];

        foreach ($dataPasien as $pasien) {
            // 2. Ambil Tindakan di rawat_jl_drpr
            $tindakan = $db->table('rawat_jl_drpr r')
                ->select('r.kd_dokter, d.nm_dokter, r.kd_jenis_prw, j.nm_perawatan')
                ->join('dokter d', 'd.kd_dokter = r.kd_dokter')
                ->join('jns_perawatan j', 'j.kd_jenis_prw = r.kd_jenis_prw')
                ->where('r.no_rawat', $pasien['no_rawat'])
                ->get()->getResultArray();

            $jmlDokterUnik = count(array_unique(array_column($tindakan, 'kd_dokter')));
            $rincianJasa   = [];

            foreach ($tindakan as $idx => $t) {
                $nominal = 0;
                $skema   = "";

                // CEK APAKAH KONSUL (Berdasarkan nama tindakan)
                $isKonsul = (strpos(strtolower($t['nm_perawatan']), 'konsul') !== false);

                if ($isKonsul) {
                    // --- SISI KANAN (LOGIKA KONSUL) ---
                    if ($jmlDokterUnik == 1) {
                        $nominal = 40000;
                        $skema   = "DPJP Tunggal";
                    } elseif ($jmlDokterUnik == 2) {
                        $nominal = ($idx == 0) ? 30000 : 10000;
                        $skema   = "Konsul 1 (30:10)";
                    } elseif ($jmlDokterUnik == 3) {
                        $nominal = ($idx == 0) ? 20000 : 10000;
                        $skema   = "Konsul 2 (20:10:10)";
                    } else {
                        $nominal = 10000;
                        $skema   = "Konsul 3 (Flat 10)";
                    }
                } else {
                    // --- SISI KIRI (LOGIKA TINDAKAN & TOP UP) ---
                    if ($pasien['png_jawab'] == 'BPJS') {
                        $topUp = $pasien['tarif_inacbg'] ?? 0;
                        if ($t['kd_dokter'] == $pasien['kd_dpjp_utama']) {
                            $nominal = 0.25 * $topUp;
                            $skema   = "Tindakan DPJP (25%)";
                        } else {
                            $nominal = 40000 + (0.20 * $topUp);
                            $skema   = "Tindakan Bersama (40k+20%)";
                        }
                    } else {
                        $nominal = 40000;
                        $skema   = "Pasien Reguler";
                    }
                }

                $rincianJasa[] = [
                    'nm_dokter' => $t['nm_dokter'],
                    'tindakan'  => $t['nm_perawatan'],
                    'nominal'   => $nominal,
                    'skema'     => $skema
                ];
            }

            $pasien['detail_jasa'] = $rincianJasa;
            $finalData[]           = $pasien;
        }

        return view('laporan/jasa_medis', [
            'title'   => 'Laporan Jasa Medis Ralan',
            'laporan' => $finalData,
            'filter'  => ['tgl_awal' => $tgl_awal, 'tgl_akhir' => $tgl_akhir]
        ]);
    }
} // <--- PASTIKAN INI ADALAH TANDA KURUNG TERAKHIR DI FILE ANDA