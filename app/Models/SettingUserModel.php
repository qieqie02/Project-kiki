<?php

namespace App\Models;

use CodeIgniter\Model;

class SettingUserModel extends Model
{
    protected $table = 'users';
    protected $primaryKey = 'id';
    protected $allowedFields = ['username', 'password', 'nama', 'role'];

    // Ambil semua menu dikelompokkan per kategori
    public function getAllMenus()
    {
        $db = \Config\Database::connect();
        return $db->table('menus')->orderBy('category', 'ASC')->get()->getResultArray();
    }

    // Ambil akses spesifik user
    public function getUserAccess($user_id)
    {
        $db = \Config\Database::connect();
        return $db->table('user_access')
                  ->where('user_id', $user_id)
                  ->get()
                  ->getResultArray();
    }

    // Simpan Akses (Hapus dulu semua, lalu insert baru)
    public function updateUserAccess($user_id, $menu_ids)
    {
        $db = \Config\Database::connect();
        $builder = $db->table('user_access');

        // 1. Hapus akses lama
        $builder->where('user_id', $user_id)->delete();

        // 2. Insert akses baru
        if (!empty($menu_ids)) {
            $data = [];
            foreach ($menu_ids as $menu_id) {
                $data[] = [
                    'user_id' => $user_id,
                    'menu_id' => $menu_id
                ];
            }
            $builder->insertBatch($data);
        }
        return true;
    }
}