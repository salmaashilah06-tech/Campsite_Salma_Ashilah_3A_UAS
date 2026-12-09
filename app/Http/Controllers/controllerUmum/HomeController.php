<?php

namespace App\Http\Controllers\controllerUmum;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class HomeController extends Controller
{
    // Menampilkan halaman Beranda
    public function beranda()
    {
        return view('user.home');
    }

    // Menampilkan halaman pencarian lokasi
    public function cariLokasi(Request $request)
    {
        return view('user.lokasi.index');
    }

    // Menampilkan detail lokasi
    public function detailLokasi(int $id)
    {
        return view('user.lokasi.detail', compact('id'));
    }
}
