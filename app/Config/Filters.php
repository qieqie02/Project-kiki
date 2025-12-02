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

    public array $globals = [
        'before' => [
            // 'honeypot',
            'csrf' => [
                'except' => [
                    'laporan/*',           
                    'laporan/get_task_detail',
                    'laporan/cek_bpjs',
                    'laporan/get_antrean_harian',
                    'laporan/get_total_sep',
                    'detailtindakan/getdata', 
                    'cekdouble/getdata',      
                    'cekdouble/detail',       
                    'cekdouble/delete',
                    'listklaim/getdata', // <--- BARIS BARU INI PENTING
                    'akomodasi/getdata', // Tambahan opsional jika belum ada
                    'pendapatan_rajal/getdata', // Tambahan opsional
                    'rekap_pendapatan/getdata', // Tambahan opsional
                    'kunjungan_bayar/getdata', // Tambahan opsional
                    'kunjungan_poli/getdata', // Tambahan opsional
                    'waktu_tunggu/getdata' // Tambahan opsional
                ]
            ],
            // 'invalidchars',
        ],
        'after' => [
            'toolbar',
            // 'honeypot',
            // 'secureheaders',
        ],
    ];

    public array $methods = [];

    public array $filters = [];
}