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
        if (!$session->get('logged_in')) {
            return redirect()->to('/login');
        }

        $role = $session->get('role');
        
        // --- PERBAIKAN DI SINI ---
        // Ganti 'id' menjadi 'user_id' agar sesuai dengan Auth Controller Anda
        $userId = $session->get('user_id'); 

        // 2. Jika Admin, bypass
        if ($role == 'admin') {
            return;
        }

        // 3. Ambil URL (Path)
        $uri = service('uri');
        $currentPath = trim($uri->getPath(), '/');

        // 4. Whitelist
        $whitelist = ['', 'dashboard', 'logout', 'profile']; 
        if (in_array($currentPath, $whitelist)) {
            return;
        }

        $db = \Config\Database::connect();

        // 5. Cari Menu berdasarkan URL yang sama persis di DB
        $menu = $db->table('menus')
                   ->where('url', $currentPath)
                   ->get()
                   ->getRow();

        if ($menu) {
            // 6. Cek Akses menggunakan $userId yang sudah diperbaiki
            $hasAccess = $db->table('user_access')
                         ->where('user_id', $userId)
                         ->where('menu_id', $menu->id)
                         ->countAllResults();

            if ($hasAccess == 0) {
                // Tampilkan pesan 403
                $response = service('response');
                $response->setStatusCode(403);
                $response->setBody('
                    <div style="text-align:center; margin-top:100px; font-family:sans-serif;">
                        <h1 style="color:#d9534f; font-size:60px;">403</h1>
                        <h2>Akses Ditolak!</h2>
                        <p>User <b>'.strtoupper($session->get('nama')).'</b> tidak punya izin ke menu ini.</p>
                        <p>Path: <i>'.$currentPath.'</i></p>
                        <br>
                        <a href="'.base_url('dashboard').'" style="background:#0d47a1; color:white; padding:10px 20px; text-decoration:none; border-radius:5px;">Kembali</a>
                    </div>
                ');
                return $response;
            }
        }
    }

    public function after(RequestInterface $request, ResponseInterface $response, $arguments = null) {}
}