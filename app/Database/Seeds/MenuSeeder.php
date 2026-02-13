<?php

namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;

class MenuSeeder extends Seeder
{
    public function run()
    {
        $data = [
            ['menu_name' => 'Dashboard Utama', 'category' => 'DASHBOARD'],
            ['menu_name' => 'Antrian Farmasi', 'category' => 'ANTRIAN'],
            ['menu_name' => 'Monitoring Poli', 'category' => 'ANTRIAN'],
            ['menu_name' => 'Server Monitor', 'category' => 'IT MONITOR'],
            ['menu_name' => 'Dashboard BPJS', 'category' => 'IT MONITOR'],
            ['menu_name' => 'Darurat Stok', 'category' => 'LOGISTIK'],
            ['menu_name' => 'Rekap Laporan', 'category' => 'LAPORAN'],
            ['menu_name' => 'Monitor Task BPJS', 'category' => 'LAPORAN'],
            ['menu_name' => 'Klaim Billing', 'category' => 'KEUANGAN'],
            ['menu_name' => 'Cek Double Billing', 'category' => 'KEUANGAN'],
            ['menu_name' => 'Manajemen Gaji', 'category' => 'GAJI'],
            ['menu_name' => 'Import Gaji', 'category' => 'GAJI'],
            ['menu_name' => 'Aplicare BPJS', 'category' => 'MEDIS'],
            ['menu_name' => 'Booking Lab', 'category' => 'MEDIS'],
            ['menu_name' => 'RL 1 - 5 (SIRS)', 'category' => 'SIRS RL'],
            ['menu_name' => 'Manajemen User', 'category' => 'SETTING'],
            ['menu_name' => 'Data Pegawai', 'category' => 'SETTING'],
        ];

        // Insert ke tabel menus
        $this->db->table('menus')->insertBatch($data);
    }
}