<?php

namespace App\Controllers;

use App\Models\UserModel;
use App\Models\MenuModel;
use App\Models\UserAccessModel;

class SettingUser extends BaseController
{
    protected $userModel;
    protected $menuModel;
    protected $accessModel;

    public function __construct() {
        // Inisialisasi model satu kali di constructor
        $this->userModel = new UserModel();
        $this->menuModel = new MenuModel();
        $this->accessModel = new UserAccessModel();
    }

    public function index()
    {
        $data = [
            'title' => 'Manajemen User',
            'users' => $this->userModel->findAll(),
            // Diurutkan berdasarkan kategori agar grouping di View rapi
            'menus' => $this->menuModel->orderBy('category', 'ASC')->orderBy('menu_name', 'ASC')->findAll()
        ];

        return view('setting/users', $data);
    }

    public function save()
    {
        $id = $this->request->getPost('id');
        
        $data = [
            'username' => $this->request->getPost('username'),
            'nama'     => $this->request->getPost('nama'),
            'role'     => $this->request->getPost('role'),
        ];

        $password = $this->request->getPost('password');
        if (!empty($password)) {
            $data['password'] = password_hash($password, PASSWORD_DEFAULT);
        }

        if ($id) {
            $this->userModel->update($id, $data);
            session()->setFlashdata('success', 'User ' . $data['nama'] . ' berhasil diperbarui');
        } else {
            $this->userModel->insert($data);
            session()->setFlashdata('success', 'User baru berhasil ditambahkan');
        }

        return redirect()->to(base_url('setting/users'));
    }

    public function delete()
    {
        $id = $this->request->getPost('id');
        if ($id) {
            $this->userModel->delete($id);
            // Hapus juga aksesnya agar tidak menjadi sampah di database
            $this->accessModel->where('user_id', $id)->delete();
            session()->setFlashdata('success', 'User berhasil dihapus');
        }
        
        return redirect()->to(base_url('setting/users'));
    }

    public function getAccess()
    {
        $userId = $this->request->getPost('user_id');
        $access = $this->accessModel->where('user_id', $userId)->findAll();
        
        // Mengambil array ID menu (misal: [1, 5, 12])
        $menuIds = array_column($access, 'menu_id');
        
        return $this->response->setJSON($menuIds);
    }

    public function saveAccess()
    {
        $userId = $this->request->getPost('user_id');
        $menuIds = $this->request->getPost('menu_ids'); // Array dari checkbox yang dicentang

        // 1. Hapus semua akses lama user tersebut
        $this->accessModel->where('user_id', $userId)->delete();

        // 2. Simpan akses baru jika ada yang dicentang
        if (!empty($menuIds) && is_array($menuIds)) {
            $dataInsert = [];
            foreach ($menuIds as $mId) {
                $dataInsert[] = [
                    'user_id' => $userId,
                    'menu_id' => $mId
                ];
            }
            // Gunakan insertBatch untuk efisiensi database
            $this->accessModel->insertBatch($dataInsert);
        }

        return $this->response->setJSON(['status' => 'success', 'message' => 'Hak akses berhasil diperbarui']);
    }
}