<?php

namespace App\Controllers;

class AuthController extends BaseController
{
    public function index()
    {
        return view('auth/login', ['title' => 'Login SIAKAD UTMJ']);
    }

    public function login()
    {
        $username = $this->request->getPost('username');
        $password = $this->request->getPost('password');

        // Logika sederhana untuk tugas kuliah (bisa dikembangkan dengan database nanti)
        if ($username == 'admin' && $password == 'admin123') {
            session()->set('isLoggedIn', true);
            session()->set('user', 'Farhan Abdilah');
            return redirect()->to('/');
        } else {
            return redirect()->back()->with('error', 'Username atau Password salah!');
        }
    }

    public function logout()
    {
        session()->destroy();
        return redirect()->to('/login');
    }
}