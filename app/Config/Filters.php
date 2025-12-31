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
            // 1. FILTER AUTH (Cek Login)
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
                    'monitoring-waktu', 'monitoring-waktu/*' // TAMBAHKAN INI
                ]
            ],

            // 2. FILTER CSRF (Token Keamanan)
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
                    'monitoring-waktu/get-detail' // TAMBAHKAN INI
                ]
            ],
        ],
        'after' => [
            'toolbar',
        ],
    ];

    // ... sisa kode ke bawah tetap sama ...
    public array $methods = [];
    public array $filters = [];
    public array $required = [
        'before' => ['forcehttps', 'pagecache'],
        'after' => ['pagecache', 'performance', 'toolbar'],
    ];
}