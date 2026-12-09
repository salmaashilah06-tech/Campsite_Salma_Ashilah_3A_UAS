<?php

namespace App\Http\Controllers\controllerUmum;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class ContactController extends Controller
{
    // Menampilkan halaman kontak Campsite
    public function index()
    {
        return view('user.contact.index');
    }

    // Memproses pesan dari pengunjung
    public function kirimPesan(Request $request)
    {
        return view('user.contact.index');
    }
}
