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
        'cors'          => Cors::class, // Cukup satu saja di sini
        'forcehttps'    => ForceHTTPS::class,
        'pagecache'     => PageCache::class,
        'performance'   => PerformanceMetrics::class,
        'auth'          => \App\Filters\AuthFilter::class, 
    ];

    public array $globals = [
        'before' => [
            // 1. CORS HARUS PALING ATAS
            'cors', 

            // 2. FILTER AUTH (Cek Login)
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
                    'antrian',          // Antrian diizinkan tanpa login
                    'antrian/*',         // Method ambilDataJson diizinkan
                    'monitoring-poli/get-data',
                    'darurat-stok', 'darurat-stok/*', // TAMBAHKAN INI
                    'monitoring-stok',                // TAMBAHKAN INI
                    'tidak-bergerak', 'tidak-bergerak/*' 
                ]
            ],

            // 3. FILTER CSRF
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
                    'antrian/ambilDataJson', // CSRF dikecualikan untuk AJAX antrian
                    'darurat-stok/cetak',
                    'tidak-bergerak/cetak' 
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