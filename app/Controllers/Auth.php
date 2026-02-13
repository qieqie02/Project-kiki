<?php

namespace App\Controllers;
use App\Models\UserModel;

class Auth extends BaseController {
    public function index()
    {
        if (session()->get('logged_in')) {
            return redirect()->to(base_url('dashboard'));
        }
        return view('auth/login');
    }
    
    public function login() {
        $model = new UserModel();
        $username = $this->request->getVar('username');
        $password = $this->request->getVar('password');
        $user = $model->where('username', $username)->first();

        if ($user && password_verify($password, $user['password'])) {
            $ses_data = [
                'user_id'   => $user['id'], // WAJIB user_id
                'username'  => $user['username'],
                'nama'      => $user['nama'],
                'role'      => $user['role'],
                'logged_in' => TRUE
            ];
            session()->set($ses_data);
            return redirect()->to(base_url('dashboard'));
        } else {
            return redirect()->to('/login')->with('msg', 'Login Gagal');
        }
    }

    public function logout() {
        session()->destroy();
        return redirect()->to('/login');
    }
}