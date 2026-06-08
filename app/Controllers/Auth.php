<?php

namespace App\Controllers;

use App\Models\UserModel;

class Auth extends BaseController
{
    public function login()
    {
        // Jika user sudah login, langsung lempar ke halaman utama masing-masing role
        if (session()->get('logged_in')) {
            return redirect()->to('/' . session()->get('role'));
        }
        return view('auth/login');
    }

    public function attemptLogin()
    {
        $session = session();
        $model = new UserModel();

        $username = $this->request->getPost('username');
        $password = $this->request->getPost('password');

        $user = $model->where('username', $username)->first();

        if ($user) {
            // Memeriksa password (menggunakan password_verify agar aman)
            if (password_verify($password, $user['password'])) {
                $loginData = [
                    'id'        => $user['id'],
                    'username'  => $user['username'],
                    'role'      => $user['role'],
                    'logged_in' => true
                ];
                $session->set($loginData);

                // Arahkan ke dashboard sesuai role masing-masing
                return redirect()->to('/' . $user['role']);
            } else {
                $session->setFlashdata('msg', 'Password salah!');
                return redirect()->to('/auth');
            }
        } else {
            $session->setFlashdata('msg', 'Username tidak ditemukan!');
            return redirect()->to('/auth');
        }
    }

    public function logout()
    {
        session()->destroy();
        return redirect()->to('/auth');
    }
}