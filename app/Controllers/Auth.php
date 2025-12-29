<?php

namespace App\Controllers;

use App\Models\UserModel;

class Auth extends BaseController
{
    public function index()
    {
        // Jika sudah login, JANGAN lempar ke '/', tapi ke halaman dashboard (misal: laporan)
        if (session()->get('logged_in')) {
            return redirect()->to('dashboard'); // <--- GANTI INI
        }
        return view('auth/login');
    }

    public function login()
    {
        $session = session();
        $model = new UserModel();
        
        $username = $this->request->getVar('username');
        $password = $this->request->getVar('password');
        
        $data = $model->where('username', $username)->first();
        
        if ($data) {
            $pass = $data['password'];
            // Verifikasi Password Hash
            if (password_verify($password, $pass)) {
                $ses_data = [
                    'id'        => $data['id'],
                    'username'  => $data['username'],
                    'nama'      => $data['nama'],
                    'role'      => $data['role'],
                    'logged_in' => TRUE
                ];
                $session->set($ses_data);
                
                // Update Last Login
                $model->update($data['id'], ['last_login' => date('Y-m-d H:i:s')]);

                return redirect()->to('/');
            } else {
                $session->setFlashdata('msg', 'Password Salah');
                return redirect()->to('/login');
            }
        } else {
            $session->setFlashdata('msg', 'Username Tidak Ditemukan');
            return redirect()->to('/login');
        }
    }

    public function logout()
    {
        session()->destroy();
        return redirect()->to('/login');
    }
}