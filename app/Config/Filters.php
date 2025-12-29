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
    /**
     * Configures aliases for Filter classes.
     */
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

    /**
     * List of filter aliases that are always applied.
     */
    public array $globals = [
        'before' => [
            // 1. FILTER AUTH (Cek Login)
            'auth' => [
                'except' => [
                    '/',             // Halaman Utama/Login
                    'login',         // Halaman Login
                    'login/*',       // Proses Login
                    'logout',        // Proses Logout
                    'informasi-bed'  // IZINKAN halaman bed dibuka tanpa login
                ]
            ],

            // 2. FILTER CSRF (Token Keamanan)
            'csrf' => [
                'except' => [
                    'login',
                    'login/*',
                    'import/*',
                    'laporan/*',
                    'detailklaim/*',
                    'cekdouble/*',
                    'aplicare/*',
                    'informasi-bed' // CSRF juga dikecualikan untuk halaman ini jika ada POST
                ]
            ],
        ],
        'after' => [
            'toolbar',
        ],
    ];

    /**
     * List of filter aliases that works on a particular method.
     */
    public array $methods = [];

    /**
     * List of filter aliases that should run on any before or after URI patterns.
     */
    public array $filters = [];
    
    /**
     * Special filters that are required for the framework.
     */
    public array $required = [
        'before' => [
            'forcehttps',
            'pagecache',
        ],
        'after' => [
            'pagecache',
            'performance',
            'toolbar',
        ],
    ];
}