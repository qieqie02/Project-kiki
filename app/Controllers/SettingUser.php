<?php

namespace App\Controllers;

use App\Controllers\BaseController;
use App\Models\SettingUserModel;

class SettingUser extends BaseController
{
    protected $model;

    public function __construct()
    {
        $this->model = new SettingUserModel();
    }

    public function index()
    {
        // Cek apakah user yg login adalah admin (opsional)
        if(session()->get('role') != 'admin'){
            return redirect()->to('/')->with('error', 'Akses Ditolak');
        }

        $data = [
            'title' => 'Manajemen User & Hak Akses',
            'users' => $this->model->findAll(),
            'menus' => $this->model->getAllMenus() // Untuk modal setting akses
        ];
        return view('setting/users', $data);
    }

    public function save()
    {
        $id = $this->request->getPost('id');
        $username = $this->request->getPost('username');
        $password = $this->request->getPost('password');
        $nama = $this->request->getPost('nama');
        $role = $this->request->getPost('role');

        $data = [
            'username' => $username,
            'nama' => $nama,
            'role' => $role
        ];

        // Jika password diisi, hash dan update. Jika kosong, abaikan (untuk edit).
        if (!empty($password)) {
            $data['password'] = password_hash($password, PASSWORD_DEFAULT);
        }

        if (empty($id)) {
            $this->model->insert($data);
        } else {
            $this->model->update($id, $data);
        }

        return redirect()->to('setting/users')->with('success', 'Data berhasil disimpan.');
    }

    public function delete()
    {
        $id = $this->request->getPost('id');
        $this->model->delete($id);
        return redirect()->to('setting/users')->with('success', 'User dihapus.');
    }

    // AJAX: Ambil daftar akses user untuk ditampilkan di checkbox modal
    public function getAccess()
    {
        $user_id = $this->request->getPost('user_id');
        $access = $this->model->getUserAccess($user_id);
        
        // Ambil ID menunya saja
        $menu_ids = array_column($access, 'menu_id');
        
        return $this->response->setJSON($menu_ids);
    }

    // AJAX: Simpan Akses
    public function saveAccess()
    {
        $user_id = $this->request->getPost('user_id');
        $menu_ids = $this->request->getPost('menu_ids'); // Array dari checkbox

        $this->model->updateUserAccess($user_id, $menu_ids);
        
        return $this->response->setJSON(['status' => 'success']);
    }
}