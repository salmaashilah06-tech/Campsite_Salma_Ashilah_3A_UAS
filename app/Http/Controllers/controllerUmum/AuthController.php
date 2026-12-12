<?php

namespace App\Http\Controllers\controllerUmum;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class AuthController extends Controller
{
    // Menampilkan halaman login
    public function login()
    {
        if (Auth::check()) {
            if (Auth::user()->role === 'admin') {
                return redirect()->route('admin.dashboard');
            }

            return redirect()->route('user.beranda');
        }

        return view('auth.login');
    }

    // Memproses login
    public function prosesLogin(Request $request)
    {
        $kredensial = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required'],
        ]);

        // Memeriksa email dan password
        if (!Auth::attempt($kredensial, $request->boolean('ingat'))) {
            return back()
                ->withErrors([
                    'email' => 'Email atau password salah.',
                ])
                ->onlyInput('email');
        }

        // Memperbarui session setelah login
        $request->session()->regenerate();

        // Mengambil data pengguna
        $user = Auth::user();

        // Jika akun tidak ditemukan
        if (!$user) {
            Auth::logout();

            $request->session()->invalidate();
            $request->session()->regenerateToken();

            return redirect()->route('login')
                ->withErrors([
                    'email' => 'Data akun tidak ditemukan.',
                ]);
        }

        // Login sebagai admin
        if ($user->role === 'admin') {
            return redirect()->route('admin.dashboard');
        }

        // Login sebagai pengunjung
        if ($user->role === 'user') {
            return redirect()->route('user.beranda');
        }

        // Jika role tidak dikenali
        Auth::logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login')
            ->withErrors([
                'email' => 'Role akun tidak dikenali.',
            ]);
    }

    // Menampilkan halaman register
    public function register()
    {
        if (Auth::check()) {
            return redirect()->route('user.beranda');
        }

        return view('auth.register');
    }

    // Memproses pendaftaran akun
    public function prosesRegister(Request $request)
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:255'],

            'email' => [
                'required',
                'email',
                'max:255',
                'unique:users,email',
            ],

            'password' => [
                'required',
                'min:8',
                'confirmed',
            ],
        ]);

        // Membuat akun pengunjung baru
        User::create([
            'name' => $data['name'],
            'email' => $data['email'],
            'password' => Hash::make($data['password']),
            'role' => 'user',
        ]);

        return redirect()->route('login')
            ->with('sukses', 'Akun berhasil dibuat. Silakan login.');
    }

    // Memproses logout
    public function logout(Request $request)
    {
        Auth::logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('user.beranda')
            ->with('sukses', 'Kamu berhasil logout.');
    }
}
