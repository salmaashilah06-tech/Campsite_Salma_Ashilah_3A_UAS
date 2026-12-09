<?php

namespace App\Http\Controllers\controllerUser;

use App\Http\Controllers\Controller;
use App\Models\Booking;
use Illuminate\Http\Request;

class PemesananController extends Controller
{
    // Menampilkan daftar pemesanan milik user yang login
    public function index(Request $request)
    {
        $bookings = Booking::with([
                'location',
                'payment'
            ])
            ->where('user_id', $request->user()->id)
            ->when($request->status, fn ($q, $s) => $q->where('status', $s))
            ->latest()
            ->paginate(10)
            ->withQueryString();

        return view('user.pemesanan.index', compact('bookings'));
    }

    // Menampilkan detail satu pemesanan
    public function show(Request $request, int $id)
    {
        $booking = Booking::with([
                'location.category',
                'payment',
                'checkIn',
                'checkOut'
            ])
            ->where('user_id', $request->user()->id)
            ->findOrFail($id);

        return view('user.pemesanan.show', compact('booking'));
    }
}
