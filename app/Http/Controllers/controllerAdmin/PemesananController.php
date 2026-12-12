<?php

namespace App\Http\Controllers\controllerAdmin;

use App\Http\Controllers\Controller;
use App\Models\Booking;
use Illuminate\Http\Request;

class PemesananController extends Controller
{
    // Menampilkan daftar pemesanan, bisa difilter berdasarkan status dan dicari
    public function index(Request $request)
    {
        $bookings = Booking::with(['user', 'location'])
            ->when($request->filled('status'), function ($query) use ($request) {
                $query->where('status', $request->status);
            })
            ->when($request->filled('cari'), function ($query) use ($request) {
                $cari = $request->cari;

                $query->where(function ($subQuery) use ($cari) {
                    $subQuery->where('booking_code', 'like', "%{$cari}%")
                        ->orWhereHas('user', function ($userQuery) use ($cari) {
                            $userQuery->where('name', 'like', "%{$cari}%");
                        });
                });
            })
            ->latest()
            ->paginate(10)
            ->withQueryString();

        return view('admin.pemesanan.index', compact('bookings'));
    }

    // Menampilkan detail satu pemesanan
    public function show(int $id)
    {
        $booking = Booking::with([
            'user',
            'location.category',
            'payment'
        ])->findOrFail($id);

        return view('admin.pemesanan.show', compact('booking'));
    }

    // Mengonfirmasi pemesanan yang masih pending
    public function konfirmasi(int $id)
    {
        $booking = Booking::findOrFail($id);

        if ($booking->status !== 'pending') {
            return back()->withErrors([
                'status' => 'Hanya pemesanan berstatus pending yang bisa dikonfirmasi.'
            ]);
        }

        $booking->update([
            'status' => 'confirmed'
        ]);

        return back()->with(
            'sukses',
            'Pemesanan ' . $booking->booking_code . ' berhasil dikonfirmasi.'
        );
    }

    // Menolak pemesanan dan mengembalikan slot yang tersedia
    public function tolak(int $id)
    {
        $booking = Booking::findOrFail($id);

        if (! $booking->batalkan()) {
            return back()->withErrors([
                'status' => 'Pemesanan ini sudah dibatalkan atau selesai.'
            ]);
        }

        return back()->with(
            'sukses',
            'Pemesanan ' . $booking->booking_code . ' berhasil dibatalkan dan slot dikembalikan.'
        );
    }
}
