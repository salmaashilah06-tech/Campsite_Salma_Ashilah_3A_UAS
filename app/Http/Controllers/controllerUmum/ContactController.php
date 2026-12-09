<?php

namespace App\Http\Controllers\controllerUmum;

use App\Http\Controllers\Controller;
use App\Models\ContactMessage;
use Illuminate\Http\Request;

class ContactController extends Controller
{
    // Menampilkan halaman kontak Campsite
    public function index()
    {
        return view('user.contact.index');
    }

    // Memproses dan menyimpan pesan dari pengunjung
    public function kirimPesan(Request $request)
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255'],
            'message' => ['required', 'string', 'max:2000'],
        ]);

        ContactMessage::create([
            'name' => $data['name'],
            'email' => $data['email'],
            'message' => $data['message'],
        ]);

        return redirect()
            ->route('user.contact.index')
            ->with('sukses', 'Pesan berhasil dikirim. Terima kasih telah menghubungi Campsite!');
    }
}
