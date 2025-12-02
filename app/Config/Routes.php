<?php

use CodeIgniter\Router\RouteCollection;

/**
 * @var RouteCollection $routes
 */

// --- 1. ROUTE PUBLIK ---
$routes->get('login', 'Auth::index');
$routes->post('login/auth', 'Auth::login');
$routes->get('logout', 'Auth::logout');


// --- 2. ROUTE PROTEKSI (Mulai Group Utama) ---
$routes->group('', ['filter' => 'auth'], function($routes) {
    
    $routes->get('/', 'Dashboard::index');
    
    // Group Laporan
    $routes->group('laporan', function($routes) {
        $routes->get('/', 'Laporan::index');          
        $routes->post('update_task_bpjs', 'Laporan::update_task_bpjs_ajax');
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

    // Group Detail Klaim (Nested Group)
    // Filter auth tidak perlu ditulis ulang karena sudah ada di parent group
    $routes->group('detailklaim', function($routes) {
        // (:segment) akan menangkap string "2025_11_07_000277" sebagai satu kesatuan
        $routes->get('(:segment)', 'DetailKlaim::index/$1'); 
        
        $routes->post('hitung_billing', 'DetailKlaim::hitungBilling');
        $routes->post('bridge_request', 'DetailKlaim::bridgeRequest');
        $routes->post('cari_icd', 'DetailKlaim::cari_icd');
        $routes->post('tambah_item', 'DetailKlaim::tambah_item');
        $routes->post('hapus_item', 'DetailKlaim::hapus_item');
    });

}); // <--- PENUTUP GROUP UTAMA (INI YANG SEBELUMNYA HILANG)