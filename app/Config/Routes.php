<?php

use CodeIgniter\Router\RouteCollection;

/**
 * @var RouteCollection $routes
 */

// --- 1. ROUTE PUBLIK ---
$routes->get('/', 'Auth::index'); 
$routes->get('login', 'Auth::index');
$routes->post('login/auth', 'Auth::login');
$routes->get('logout', 'Auth::logout');
$routes->get('dashboard', 'Dashboard::index');
// Cari bagian ROUTE PUBLIK, tambahkan baris ini:
$routes->get('informasi-bed', 'BedMonitoring::index');
// Antrian Farmasi Routes
$routes->get('antrian-farmasi', 'AntrianFarmasi::index');
$routes->get('antrian-farmasi/get-racikan', 'AntrianFarmasi::getRacikan');
$routes->get('antrian-farmasi/get-non-racikan', 'AntrianFarmasi::getNonRacikan');
// Tambahkan ini untuk Monitoring Poli Publik
$routes->get('monitoring-poli', 'Laporan::monitoring_poli'); 
$routes->post('monitoring-poli/get-data', 'Laporan::get_monitoring_poli_ajax');
$routes->get('monitoring-waktu', 'Laporan::monitoring_waktu');
$routes->post('monitoring-waktu/get-data', 'Laporan::get_monitoring_waktu_ajax');
$routes->post('monitoring-waktu/get-detail', 'Laporan::get_monitoring_waktu_detail_ajax');


// --- GROUP LAPORAN ---
$routes->group('laporan', function($routes) {
    // URL: /laporan
    $routes->get('/', 'Laporan::index'); 
    
    // URL: /laporan/rekap, dll
    $routes->get('rekap', 'Laporan::rekap'); 
    $routes->get('pending', 'Laporan::pending');
    $routes->get('penyakit', 'Laporan::penyakit');
    $routes->get('kunjungan', 'Laporan::kunjungan');
    $routes->get('kepatuhan', 'Laporan::kepatuhan');
    $routes->get('taskid', 'Laporan::taskid');
    $routes->get('antrean_harian', 'Laporan::antrean_harian');
    
    // AJAX
    $routes->post('selesai_full_ajax', 'Laporan::selesai_full_ajax');
    $routes->post('selesai_partial_ajax', 'Laporan::selesai_partial_ajax');
    $routes->post('cek_bpjs', 'Laporan::cek_bpjs_ajax');
    $routes->post('get_total_sep', 'Laporan::get_total_sep_ajax');
    $routes->post('get_antrean_harian', 'Laporan::get_antrean_harian_ajax');
    $routes->post('get_task_detail', 'Laporan::get_task_detail_ajax');
    $routes->post('update_task_bpjs', 'Laporan::update_task_bpjs_ajax');
    $routes->post('paksa_selesai', 'Laporan::paksa_selesai_ajax');

    // MENU BARU: MONITORING TASK
    $routes->get('monitor_task', 'Laporan::monitor_task'); 
    $routes->post('get_monitor_data', 'Laporan::get_monitor_data_ajax'); 
    $routes->post('cek_status_task_lengkap', 'Laporan::cek_status_task_lengkap'); 

    // --- PERBAIKAN DI SINI (Hapus kata 'laporan/' di depan) ---
    $routes->get('view_logs', 'Laporan::view_logs'); // URL jadi: /laporan/view_logs
    $routes->get('cron_auto_fix_tasks', 'Laporan::cron_auto_fix_tasks'); // URL jadi: /laporan/cron_auto_fix_tasks
    $routes->post('get_cron_summary', 'Laporan::get_cron_summary_ajax');

    
});

// Group Setting
$routes->group('setting', function($routes) {
    $routes->get('users', 'SettingUser::index');
    $routes->post('users/save', 'SettingUser::save');
    $routes->post('users/delete', 'SettingUser::delete');
    $routes->post('users/get_access', 'SettingUser::getAccess');
    $routes->post('users/save_access', 'SettingUser::saveAccess');
});

// --- ROUTE FITUR UTAMA ---

$routes->get('import', 'Import::index');
$routes->post('import/upload', 'Import::upload');

$routes->get('detailtindakan', 'DetailTindakan::index');
$routes->post('detailtindakan/getdata', 'DetailTindakan::getData');

$routes->get('cekdouble', 'CekDouble::index');
$routes->post('cekdouble/getdata', 'CekDouble::getData');
$routes->post('cekdouble/detail', 'CekDouble::getDetail');
$routes->post('cekdouble/delete', 'CekDouble::deleteItem');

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

// Group Detail Klaim
$routes->group('detailklaim', function($routes) {
    // (:segment) akan menangkap string "2025_11_07_000277"
    $routes->get('(:segment)', 'DetailKlaim::index/$1'); 
    
    $routes->post('hitung_billing', 'DetailKlaim::hitungBilling');
    $routes->post('bridge_request', 'DetailKlaim::bridgeRequest');
    $routes->post('cari_icd', 'DetailKlaim::cari_icd');
    $routes->post('tambah_item', 'DetailKlaim::tambah_item');
    $routes->post('hapus_item', 'DetailKlaim::hapus_item');
}); // <--- INI PENUTUP GROUP DETAILKLAIM YANG TADI KURANG

// Group Aplicare (DITARUH DI LUAR, BUKAN DI DALAM DETAILKLAIM)
$routes->group('aplicare', function($routes) {
    // URL: /aplicare  (Cukup pakai garis miring '/')
    $routes->get('/', 'Aplicare::index');
    
    // URL: /aplicare/get_kamar_list
    $routes->get('get_kamar_list', 'Aplicare::get_kamar_list');

    // URL: /aplicare/sync_single_room
    $routes->add('sync_single_room', 'Aplicare::sync_single_room');
});

$routes->group('lab', function($routes) {
    $routes->get('booking', 'LabBooking::index');
    $routes->post('get-pasien', 'LabBooking::getPasien'); // Ambil data pasien dari sik_real
    $routes->post('simpan-booking', 'LabBooking::simpan');
});

$routes->get('klaim', 'Klaim::index');

$routes->group('detailklaim', function($routes) {
    $routes->get('index/(:any)', 'DetailKlaim::index/$1');
    $routes->post('cari_icd', 'DetailKlaim::cari_icd');
    $routes->post('tambah_item', 'DetailKlaim::tambah_item');
    $routes->get('get_coding_data/(:any)', 'DetailKlaim::get_coding_data/$1');
    $routes->post('bridge_request', 'DetailKlaim::bridge_request');
});

