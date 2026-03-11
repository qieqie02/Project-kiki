<?php

use CodeIgniter\Router\RouteCollection;

/**
 * @var RouteCollection $routes
 */

// --- 1. ROUTE PUBLIK & AUTH ---
$routes->get('/', 'Auth::index'); 
$routes->get('login', 'Auth::index');
$routes->post('login/auth', 'Auth::login');
$routes->get('logout', 'Auth::logout');
$routes->get('dashboard', 'Dashboard::index');
$routes->get('informasi-bed', 'BedMonitoring::index');

// --- 2. ANTRIAN & MONITORING ---
$routes->get('antrian-farmasi', 'AntrianFarmasi::index');
$routes->get('antrian-farmasi/get-racikan', 'AntrianFarmasi::getRacikan');
$routes->get('antrian-farmasi/get-non-racikan', 'AntrianFarmasi::getNonRacikan');

$routes->get('monitoring-poli', 'Laporan::monitoring_poli'); 
$routes->get('monitoring-poli/get-data', 'Laporan::get_monitoring_poli_ajax');
$routes->get('monitoring-waktu', 'Laporan::monitoring_waktu');
$routes->post('monitoring-waktu/get-data', 'Laporan::get_monitoring_waktu_ajax');
$routes->post('monitoring-waktu/get-detail', 'Laporan::get_monitoring_waktu_detail_ajax');

$routes->get('antrian', 'Antrian::index');
$routes->get('antrian/ambilDataJson', 'Antrian::ambilDataJson');
$routes->get('antrian/cekKoneksi', 'Antrian::cekKoneksi');

// --- 3. MONITORING SERVER & STOK ---
$routes->get('darurat-stok', 'DaruratStok::index');
$routes->get('darurat-stok/cetak', 'DaruratStok::cetak');
$routes->get('tidak-bergerak', 'TidakBergerak::index');
$routes->get('server-monitor', 'ServerMonitor::index');
$routes->get('server-monitor/realtime', 'ServerMonitor::realtime_stats');
$routes->get('bridging-monitor', 'BridgingMonitor::index');
$routes->get('bridging-monitor/get-status', 'BridgingMonitor::get_endpoints_status');

// --- 4. DASHBOARD BPJS MONITORING ---
$routes->group('dashboardbpjs', function($routes) {
    $routes->get('/', 'DashboardBPJS::index');
    $routes->get('get_main_stats', 'DashboardBPJS::get_main_stats');
    $routes->get('get_task_completeness', 'DashboardBPJS::get_task_completeness');
    $routes->get('get_waktu_tunggu', 'DashboardBPJS::get_waktu_tunggu');
    $routes->get('check_api_status', 'DashboardBPJS::check_api_status');
    $routes->get('ping_realtime', 'DashboardBPJS::ping_realtime');
    $routes->get('get_latency_history', 'DashboardBPJS::get_latency_history');
});

// --- 5. GROUP LAPORAN (VERSI FIX 404) ---
$routes->group('laporan', function($routes) {
    // Rute GET (Halaman)
    $routes->get('/', 'Laporan::index'); 
    $routes->get('rekap', 'Laporan::rekap'); 
    $routes->get('pending', 'Laporan::pending');
    $routes->get('penyakit', 'Laporan::penyakit');
    $routes->get('kunjungan', 'Laporan::kunjungan');
    $routes->get('kepatuhan', 'Laporan::kepatuhan');
    $routes->get('taskid', 'Laporan::taskid');
    $routes->get('antrean_harian', 'Laporan::antrean_harian');
    $routes->get('monitor_task', 'Laporan::monitor_task'); 
    $routes->get('view_logs', 'Laporan::view_logs'); 
    $routes->get('cron_auto_fix_tasks', 'Laporan::cron_auto_fix_tasks'); 

    // Rute POST (AJAX) 
    // Sesuaikan Nama URL (kiri) agar sama dengan yang dipanggil di View JavaScript
    $routes->post('selesai_full_ajax', 'Laporan::selesai_full_ajax');
    $routes->post('selesai_partial_ajax', 'Laporan::selesai_partial_ajax');
    $routes->post('cek_bpjs', 'Laporan::cek_bpjs_ajax');
    
    // Sesuaikan nama ini karena di view kita panggil 'get_total_sep'
    $routes->post('get_total_sep', 'Laporan::get_total_sep_ajax');
    
    // Sesuaikan nama ini karena di view kita panggil 'get_antrean_harian'
    $routes->post('get_antrean_harian', 'Laporan::get_antrean_harian_ajax');
    
    $routes->post('get_task_detail_ajax', 'Laporan::get_task_detail'); 
    $routes->post('update_task_bpjs', 'Laporan::update_task_bpjs_ajax');
    
    // PENTING: Di view Anda memanggil 'paksa_selesai_ajax', maka di sini harus sama
    $routes->post('paksa_selesai_ajax', 'Laporan::paksa_selesai_ajax'); 
    
    $routes->post('get_monitor_data', 'Laporan::get_monitor_data_ajax'); 
    $routes->post('cek_status_task_lengkap', 'Laporan::cek_status_task_lengkap'); 
    
    // PENTING: Di view Anda memanggil 'get_cron_summary_ajax', maka di sini harus sama
    $routes->post('get_cron_summary_ajax', 'Laporan::get_cron_summary_ajax');
});

// --- 6. MANAJEMEN GAJI (FIX CETAKBATCH) ---
// --- 6. MANAJEMEN GAJI ---
$routes->group('gaji', function($routes) {
    // --- 1. RUTE STATIS ---
    $routes->get('/', 'GajiController::index');
    $routes->get('import', 'GajiController::import_view');
    $routes->post('process-import', 'GajiController::importExcel');
    $routes->get('truncate', 'GajiController::truncate');
    
    // Rute batch
    $routes->get('cetakBatch', 'GajiController::cetakBatch'); 
    $routes->get('kirimEmailBatch', 'GajiController::kirimEmailBatch'); 

    // PERBAIKAN: Hapus prefix 'gaji/' karena sudah ada di dalam group
    $routes->get('getBatchIds', 'GajiController::getBatchIds');
    $routes->get('kirimEmailAjax/(:num)', 'GajiController::kirimEmailAjax/$1');

    // --- 2. RUTE DINAMIS / BERPARAMETER ---
    $routes->get('cetakSlip/(:num)', 'GajiController::cetakSlip/$1');
    $routes->get('delete/(:num)', 'GajiController::delete/$1');
    $routes->get('kirimEmail/(:num)', 'GajiController::kirimEmail/$1');
});

// --- 7. KEUANGAN & KLAIM ---
$routes->get('klaim', 'Klaim::index');
$routes->get('detailtindakan', 'DetailTindakan::index');
$routes->post('detailtindakan/getdata', 'DetailTindakan::getData');

$routes->group('cekdouble', function($routes) {
    $routes->get('/', 'CekDouble::index');
    $routes->post('getdata', 'CekDouble::getData');
    $routes->post('getDetail', 'CekDouble::getDetail'); 
    $routes->post('deleteItem', 'CekDouble::deleteItem'); 
});

$routes->get('akomodasi', 'Akomodasi::index');
$routes->post('akomodasi/getdata', 'Akomodasi::getData');
$routes->get('pendapatan_rajal', 'PendapatanRajal::index');
$routes->post('pendapatan_rajal/getdata', 'PendapatanRajal::getData');
$routes->get('rekap_pendapatan', 'RekapPendapatan::index');
$routes->post('rekap_pendapatan/getdata', 'RekapPendapatan::getData');
$routes->get('kunjungan_bayar', 'KunjunganBayar::index');
$routes->post('kunjungan_bayar/getdata', 'KunjunganBayar::getData');
$routes->get('kunjungan_poli', 'KunjunganPoli::index');
$routes->post('kunjungan_poli/getdata', 'KunjunganPoli::getData');
$routes->get('waktu_tunggu', 'WaktuTunggu::index');
$routes->post('waktu_tunggu/getdata', 'WaktuTunggu::getData');
$routes->get('listklaim', 'ListKlaim::index');
$routes->post('listklaim/getdata', 'ListKlaim::getData');

$routes->group('detailklaim', function($routes) {
    $routes->get('(:segment)', 'DetailKlaim::index/$1'); 
    $routes->post('hitung_billing', 'DetailKlaim::hitungBilling');
    $routes->post('bridge_request', 'DetailKlaim::bridgeRequest');
    $routes->post('cari_icd', 'DetailKlaim::cari_icd');
    $routes->post('tambah_item', 'DetailKlaim::tambah_item');
    $routes->post('hapus_item', 'DetailKlaim::hapus_item');
    $routes->get('get_coding_data/(:any)', 'DetailKlaim::get_coding_data/$1');
});

// --- 8. APLICARE & LAB ---
$routes->group('aplicare', function($routes) {
    $routes->get('/', 'Aplicare::index');
    $routes->get('get_kamar_list', 'Aplicare::get_kamar_list');
    $routes->add('sync_single_room', 'Aplicare::sync_single_room');
});

$routes->group('lab', function($routes) {
    $routes->get('booking', 'LabBooking::index');
    $routes->post('get-pasien', 'LabBooking::getPasien');
    $routes->post('simpan-booking', 'LabBooking::simpan');
});

// --- 9. LAPORAN SIRS (RL) ---
$routes->group('laporan_rl', function($routes) {
    $routes->get('rl1_1', 'LaporanRL::rl1_1');
    $routes->get('rl1_2', 'LaporanRL::rl1_2');
    $routes->get('rl1_3', 'LaporanRL::rl1_3');
    $routes->get('rl2', 'LaporanRL::rl2');
    $routes->get('rl3_1', 'LaporanRL::rl3_1');
    $routes->get('rl3_2', 'LaporanRL::rl3_2');
    $routes->get('rl3_3', 'LaporanRL::rl3_3');
    $routes->get('rl4a', 'LaporanRL::rl4a');
    $routes->get('rl4b', 'LaporanRL::rl4b');
    $routes->get('rl5_1', 'LaporanRL::rl5_1');
    $routes->get('rl5_2', 'LaporanRL::rl5_2');
    $routes->get('rl5_3', 'LaporanRL::rl5_3');
    $routes->get('rl5_4', 'LaporanRL::rl5_4');
});

// --- 10. SYSTEM & SETTING ---
$routes->get('import', 'Import::index');
$routes->post('import/upload', 'Import::upload');

$routes->group('setting', function($routes) {
    $routes->get('users', 'SettingUser::index');
    $routes->post('users/save', 'SettingUser::save');
    $routes->post('users/delete', 'SettingUser::delete');
    $routes->post('users/get_access', 'SettingUser::getAccess');
    $routes->post('users/save_access', 'SettingUser::saveAccess');
});

// GROUP PEGAWAI (PASTIKAN DITUTUP DENGAN BENAR)
$routes->group('pegawai', function($routes) {
    $routes->get('/', 'PegawaiController::index');
    $routes->post('update', 'PegawaiController::update');
    $routes->get('delete/(:any)', 'PegawaiController::delete/$1'); 
}); // <--- Penutup grup pegawai harus di sini

// --- 11. TOOLS PERBAIKAN SEP ---
$routes->group('bridging-sep', function($routes) {
    $routes->get('/', 'BridgingSepController::index');
    $routes->post('search', 'BridgingSepController::search');
    $routes->post('update', 'BridgingSepController::update');
});

// --- 12. TOOLS PERBAIKAN RESEP ---
$routes->group('resep-obat', function($routes) {
    $routes->get('/', 'ResepObatController::index');
    $routes->post('search', 'ResepObatController::search');
    $routes->post('update', 'ResepObatController::update');
    $routes->post('get-dokter', 'ResepObatController::get_dokter_ajax');
});

// --- 13. TOOLS PERBAIKAN LAB ---
$routes->group('permintaan-lab', function($routes) {
    $routes->get('/', 'PermintaanLabController::index');
    $routes->post('search', 'PermintaanLabController::search');
    $routes->post('update', 'PermintaanLabController::update');
    $routes->post('get-dokter', 'PermintaanLabController::get_dokter_ajax');
});