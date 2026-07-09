<?php

namespace App\Controllers\Auth;

use App\Controllers\BaseController;
use App\Models\UserModel;

class Login extends BaseController
{
    public function index()
    {
        if (session()->get('is_logged_in')) {
            return redirect()->to('/dashboard');
        }

        if ($this->request->getMethod() === 'POST') {
            $email    = $this->request->getPost('email');
            $password = $this->request->getPost('password');

            if (!$email || !$password) {
                return redirect()->back()->withInput()->with('error', 'Email dan password wajib diisi');
            }

            $userModel = new UserModel();
            $user      = $userModel->where('email', $email)->first();

            if (!$user || !password_verify($password, $user->password)) {
                return redirect()->back()->withInput()->with('error', 'Email atau password salah');
            }

            if (!$user->is_active) {
                return redirect()->back()->withInput()->with('error', 'Akun Anda telah dinonaktifkan');
            }

            session()->set([
                'id'           => $user->id,
                'name'         => $user->name,
                'email'        => $user->email,
                'role'         => $user->role,
                'is_logged_in' => true,
            ]);

            return redirect()->to('/dashboard');
        }

        return view('Auth/login');
    }

    public function logout()
    {
        session()->destroy();
        return redirect()->to('/login')->with('success', 'Anda telah berhasil logout');
    }
}
