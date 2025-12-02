<?php

namespace App\Filters;

use CodeIgniter\HTTP\RequestInterface;
use CodeIgniter\HTTP\ResponseInterface;
use CodeIgniter\Filters\FilterInterface;

class AuthFilter implements FilterInterface
{
    public function before(RequestInterface $request, $arguments = null)
    {
        $session = session();

        // 1. Cek Login
        // Jika belum login, tendang ke halaman login
        if (!$session->get('logged_in')) {
            return redirect()->to('/login');
        }

        // ---------------------------------------------------------
        // LOGIKA HAK AKSES (MENU BASED)
        // ---------------------------------------------------------
        
        $role = $session->get('role');

        // A. Jika Admin, loloskan semua (Bypass)
        if ($role == 'admin') {
            return;
        }

        // B. Dapatkan URL yang sedang diakses
        $uri = service('uri');
        
        // Jika di halaman utama (root), biarkan lewat
        if ($uri->getTotalSegments() == 0) {
            return;
        }

        $segment1 = $uri->getSegment(1); // Contoh: 'laporan', 'keuangan'

        // C. Pengecualian untuk route tertentu (Dashboard, Logout, dll)
        // Route ini bisa diakses semua user yang sudah login
        $whitelist = ['dashboard', 'logout', 'profile']; 
        if (in_array($segment1, $whitelist)) {
            return;
        }

        // D. Cek Database: Apakah menu ini terdaftar & user punya akses?
        $db = \Config\Database::connect();

        // Cari menu berdasarkan URL (Segment 1)
        // Kita pakai LIKE agar 'laporan/rekap' tetap kena filter 'laporan'
        $menu = $db->table('menus')
                   ->like('url', $segment1) 
                   ->get()
                   ->getRow();

        // Jika menu ditemukan di database, kita cek izin user
        if ($menu) {
            $hasAccess = $db->table('user_access')
                         ->where('user_id', $session->get('id'))
                         ->where('menu_id', $menu->id)
                         ->countAllResults();

            if ($hasAccess == 0) {
                // E. Jika tidak punya akses, stop dan tampilkan pesan
                $response = service('response');
                $response->setStatusCode(403);
                $response->setBody('
                    <div style="text-align:center; margin-top:50px; font-family:sans-serif;">
                        <h1 style="color:red; font-size:50px;">403</h1>
                        <h2>Akses Ditolak!</h2>
                        <p>Maaf, User <b>'.strtoupper($session->get('nama')).'</b> tidak memiliki izin untuk mengakses menu ini.</p>
                        <br>
                        <a href="'.base_url('/').'" style="background:#0d47a1; color:white; padding:10px 20px; text-decoration:none; border-radius:5px;">Kembali ke Dashboard</a>
                    </div>
                ');
                return $response;
            }
        }
    }

    public function after(RequestInterface $request, ResponseInterface $response, $arguments = null)
    {
        // Do nothing
    }
}