<?php

namespace App\Http\Controllers\controllerUser;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class CheckOutController extends Controller
{
    // Menampilkan informasi check-out
    public function index()
    {
        return view('user.checkout.index');
    }

    // Mengajukan proses check-out atau kepulangan
    public function ajukan(Request $request)
    {
        return view('user.checkout.detail');
    }

    // Menampilkan detail check-out
    public function detail($id)
    {
        return view('user.checkout.detail', compact('id'));
    }
}
