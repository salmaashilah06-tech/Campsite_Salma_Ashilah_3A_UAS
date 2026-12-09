<?php

namespace App\Http\Controllers\controllerAdmin;

use App\Http\Controllers\Controller;
use App\Models\Booking;
use Illuminate\Http\Request;

class PemesananController extends Controller
{
    // Menampilkan daftar pemesanan, bisa difilter status dan dicari
    public function index(Request $request)
    {
        $bookings = Booking::with(['user', 'location'])
            ->when($request->filled('status'), fn ($q) => $q->where('status', $request->status))
            ->when($request->filled('cari'), function ($q) use ($request) {
                $cari = $request->cari;
                $q->where(function ($qq) use ($cari) {
                    $qq->where('booking_code', 'like', "%{$cari}%")
                       ->orWhereHas('user', fn ($u) => $u->where('name', 'like', "%{$cari}%"));
                });
            })
            ->latest()
            ->paginate(10)
            ->withQueryString();

        return view('admin.pemesanan.index', compact('bookings'));
    }

    // Menampilkan detail satu pemesanan
    public function show($id)
    {
        $booking = Booking::with(['user', 'location.category', 'payment'])->findOrFail($id);

        return view('admin.pemesanan.show', compact('booking'));
    }

    // Mengonfirmasi pemesanan yang masih pending
    public function konfirmasi($id)
    {
        $booking = Booking::findOrFail($id);

        if ($booking->status !== 'pending') {
            return back()->withErrors(['status' => 'Hanya pemesanan berstatus pending yang bisa dikonfirmasi.']);
        }

        $booking->update(['status' => 'confirmed']);

        return back()->with('sukses', 'Pemesanan ' . $booking->booking_code . ' dikonfirmasi.');
    }

    // Menolak pemesanan, slot otomatis dikembalikan
    public function tolak($id)
    {
        $booking = Booking::findOrFail($id);

        if (! $booking->batalkan()) {
            return back()->withErrors(['status' => 'Pemesanan ini sudah dibatalkan atau selesai.']);
        }

        return back()->with('sukses', 'Pemesanan ' . $booking->booking_code . ' dibatalkan dan slot dikembalikan.');
    }
}