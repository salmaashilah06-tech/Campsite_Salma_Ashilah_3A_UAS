<?php

namespace App\Http\Controllers\controllerAdmin;

use App\Http\Controllers\Controller;
use App\Models\Booking;
use App\Models\Location;
use App\Models\User;

class DashboardController extends Controller
{
    // Menampilkan dashboard admin
    // Berisi total lokasi, reservasi, dan pengguna
    public function index()
    {
        $totalLokasi   = Location::count();
        $totalPemesanan = Booking::count();
        $totalPengguna = User::where('role', 'user')->count();

        return view('admin.dashboard', compact(
            'totalLokasi',
            'totalPemesanan',
            'totalPengguna'
        ));
    }
}