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
        $this->userModel = new UserModel();
        $this->menuModel = new MenuModel();
        $this->accessModel = new UserAccessModel();
    }

    public function index()
    {
        $userModel = new UserModel();
        $menuModel = new MenuModel();

        $data = [
            'title' => 'Manajemen User',
            'users' => $userModel->findAll(),
            'menus' => $menuModel->orderBy('category', 'ASC')->findAll()
        ];

        return view('setting/users', $data);
    }

    public function save()
    {
        $id = $this->request->getPost('id');
        
        // Ambil data dari input
        $data = [
            'username' => $this->request->getPost('username'),
            'nama'     => $this->request->getPost('nama'),
            'role'     => $this->request->getPost('role'),
        ];

        // Cek apakah password diisi (untuk update, password boleh kosong)
        $password = $this->request->getPost('password');
        if (!empty($password)) {
            $data['password'] = password_hash($password, PASSWORD_DEFAULT);
        }

        // VALIDASI: Pastikan $data tidak kosong sebelum dikirim ke Model
        if (empty($data)) {
            return redirect()->back()->with('error', 'Tidak ada data yang diubah');
        }

        if ($id) {
            // Proses Update
            // Pastikan 'id' ada nilainya dan tidak kosong
            $this->userModel->update($id, $data);
            session()->setFlashdata('success', 'User berhasil diupdate');
        } else {
            // Proses Insert
            $this->userModel->insert($data);
            session()->setFlashdata('success', 'User berhasil ditambahkan');
        }

        return redirect()->to(base_url('setting/users'));
    }

    public function delete()
    {
        $id = $this->request->getPost('id');
        $this->userModel->delete($id);
        // Hapus juga aksesnya
        $this->accessModel->where('user_id', $id)->delete();
        
        session()->setFlashdata('success', 'User berhasil dihapus');
        return redirect()->to(base_url('setting/users'));
    }

    public function getAccess()
    {
        $userId = $this->request->getPost('user_id');
        $access = $this->accessModel->where('user_id', $userId)->findAll();
        
        // Ambil hanya ID menunya saja
        $menuIds = array_column($access, 'menu_id');
        
        return $this->response->setJSON($menuIds);
    }

    public function saveAccess()
    {
        $userId = $this->request->getPost('user_id');
        $menuIds = $this->request->getPost('menu_ids'); // Berupa array

        // Hapus akses lama
        $this->accessModel->where('user_id', $userId)->delete();

        // Simpan akses baru
        if (!empty($menuIds)) {
            foreach ($menuIds as $mId) {
                $this->accessModel->insert([
                    'user_id' => $userId,
                    'menu_id' => $mId
                ]);
            }
        }

        return $this->response->setJSON(['status' => 'success']);
    }
}