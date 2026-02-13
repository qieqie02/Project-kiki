<?php

function has_access($menu_name) {
    $session = session();

    // 1. Cek apakah user sudah login
    if (!$session->has('user_id')) {
        return false;
    }

    // 2. Jika role adalah admin, berikan akses penuh (True)
    if ($session->get('role') === 'admin') {
        return true;
    }

    // 3. Ambil daftar menu dari Session (untuk menghemat query database)
    $user_menus = $session->get('user_menus');

    // 4. Jika session 'user_menus' belum ada, kita ambil dari DB (hanya sekali per login)
    if ($user_menus === null) {
        $db = \Config\Database::connect();
        $userId = $session->get('user_id');

        $results = $db->table('user_access')
                      ->join('menus', 'menus.id = user_access.menu_id')
                      ->where('user_access.user_id', $userId)
                      ->select('menus.menu_name')
                      ->get()
                      ->getResultArray();

        // Ubah hasil query menjadi array satu dimensi: ['Menu A', 'Menu B']
        $user_menus = array_column($results, 'menu_name');

        // Simpan ke session agar query tidak berulang
        $session->set('user_menus', $user_menus);
    }

    // 5. Cek apakah nama menu yang dicari ada di dalam daftar akses
    // Gunakan trim() untuk menghindari error karena spasi tidak sengaja di database
    return in_array(trim($menu_name), $user_menus);
}