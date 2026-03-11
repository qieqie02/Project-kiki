<?php

namespace Config;

use CodeIgniter\Config\Filters as BaseFilters;
use CodeIgniter\Filters\Cors;
use CodeIgniter\Filters\CSRF;
use CodeIgniter\Filters\DebugToolbar;
use CodeIgniter\Filters\ForceHTTPS;
use CodeIgniter\Filters\Honeypot;
use CodeIgniter\Filters\InvalidChars;
use CodeIgniter\Filters\PageCache;
use CodeIgniter\Filters\PerformanceMetrics;
use CodeIgniter\Filters\SecureHeaders;

class Filters extends BaseFilters
{
    public array $aliases = [
        'csrf'          => CSRF::class,
        'toolbar'       => DebugToolbar::class,
        'honeypot'      => Honeypot::class,
        'invalidchars'  => InvalidChars::class,
        'secureheaders' => SecureHeaders::class,
        'cors'          => Cors::class,
        'forcehttps'    => ForceHTTPS::class,
        'pagecache'     => PageCache::class,
        'performance'   => PerformanceMetrics::class,
        'auth'          => \App\Filters\AuthFilter::class, 
    ];

    public array $globals = [
        'before' => [
            // 1. CORS
            'cors', 

            // 2. FILTER AUTH (Halaman yang bisa diakses TANPA LOGIN)
            'auth' => [
                'except' => [
                    '/', 
                    'login', 
                    'login/*', 
                    'logout', 
                    'informasi-bed',
                    'antrian-farmasi', 
                    'antrian-farmasi/*', 
                    'monitoring-poli', 
                    'monitoring-poli/*',
                    'monitoring-waktu', 
                    'monitoring-waktu/*',
                    'antrian',
                    'antrian/*',
                    'monitoring-poli/get-data',
                    'darurat-stok', 'darurat-stok/*',
                    'monitoring-stok',
                    'tidak-bergerak', 'tidak-bergerak/*' // <-- SUDAH DIPERBAIKI (Tambah Koma)
                ]
            ],

            // 3. FILTER CSRF (Halaman yang dibolehkan POST tanpa token)
            'csrf' => [
                'except' => [
                    'login/*',
                    'import/*',
                    'laporan/*',
                    'detailklaim/*',
                    'cekdouble/*',
                    'aplicare/*',
                    'informasi-bed',
                    'monitoring-waktu/get-data',
                    'monitoring-waktu/get-detail', 
                    'antrian/ambilDataJson',
                    'darurat-stok/cetak',
                    'tidak-bergerak/cetak',
                    'bridging-sep/search', // <-- TAMBAHKAN INI (Fix Error 403)
                    'bridging-sep/update',  // <-- TAMBAHKAN INI (Fix Error 403)
                    'resep-obat/search',
                    'resep-obat/update',
                    'resep-obat/get-dokter',
                    'resep-obat/*',
                    'permintaan-lab/*'
                ]
            ],
        ],
        'after' => [
            'toolbar',
        ],
    ];

    public array $methods = [];
    public array $filters = [];
}