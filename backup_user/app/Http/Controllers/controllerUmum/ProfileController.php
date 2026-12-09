<?php

namespace App\Http\Controllers\controllerUmum;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class ProfileController extends Controller
{
    // Menampilkan halaman login
    public function login()
    {
        return view('auth.login');
    }

    // Memproses login pengguna
    public function prosesLogin(Request $request)
    {
        return view('user.home');
    }

    // Menampilkan halaman registrasi
    public function register()
    {
        return view('auth.register');
    }

    // Memproses pendaftaran akun
    public function prosesRegister(Request $request)
    {
        return view('auth.login');
    }

    // Mengakhiri sesi pengguna
    public function logout()
    {
        return view('user.home');
    }
}
