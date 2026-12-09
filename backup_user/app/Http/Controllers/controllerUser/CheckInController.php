<?php

namespace App\Http\Controllers\controllerUser;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class CheckInController extends Controller
{
    // Menampilkan informasi check-in
    public function index()
    {
        return view('user.checkin.index');
    }

    // Menampilkan detail jadwal check-in
    public function detail($id)
    {
        return view('user.checkin.detail', compact('id'));
    }

    // Mengonfirmasi kedatangan pengunjung
    public function konfirmasi($id)
    {
        return view('user.checkin.detail', compact('id'));
    }
}
