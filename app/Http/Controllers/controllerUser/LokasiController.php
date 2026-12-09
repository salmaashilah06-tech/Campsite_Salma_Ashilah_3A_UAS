<?php

namespace App\Http\Controllers\controllerUser;

use App\Http\Controllers\Controller;
use App\Models\Location;
use Illuminate\Http\Request;

class LokasiController extends Controller
{
    // Menampilkan katalog lokasi camping
    public function index()
    {
        $locations = Location::with('category')
            ->where('is_active', true)
            ->latest()
            ->get();

        return view('user.lokasi.index', compact('locations'));
    }

    // Mencari lokasi berdasarkan nama
    public function cari(Request $request)
    {
        $locations = Location::with('category')
            ->where('is_active', true)
            ->where('name', 'like', '%' . $request->input('keyword', '') . '%')
            ->latest()
            ->get();

        return view('user.lokasi.index', compact('locations'));
    }

    // Menampilkan detail lokasi camping
    public function show(int $id)
    {
        $location = Location::with('category')
            ->where('is_active', true)
            ->findOrFail($id);

        return view('user.lokasi.show', compact('location'));
    }
}
