<?php

namespace App\Http\Controllers\controllerAdmin;

use App\Http\Controllers\Controller;
use App\Models\Booking;
use App\Models\CheckIn;
use Illuminate\Http\Request;

class CheckInController extends Controller
{
    // Menampilkan daftar pemesanan yang bisa check-in beserta status check-in-nya
    // Filter status: belum (belum ada pengajuan), waiting, completed
    public function index(Request $request)
    {
        $bookings = Booking::with(['user', 'location', 'checkIn'])
            ->whereIn('status', ['confirmed', 'completed'])
            ->when($request->status === 'belum', fn ($q) => $q->doesntHave('checkIn'))
            ->when(in_array($request->status, ['waiting', 'completed']), function ($q) use ($request) {
                $q->whereHas('checkIn', fn ($c) => $c->where('status', $request->status));
            })
            ->when($request->filled('cari'), function ($q) use ($request) {
                $cari = $request->cari;
                $q->where(function ($qq) use ($cari) {
                    $qq->where('booking_code', 'like', "%{$cari}%")
                       ->orWhereHas('user', fn ($u) => $u->where('name', 'like', "%{$cari}%"));
                });
            })
            ->orderByDesc('check_in_date')
            ->paginate(10)
            ->withQueryString();

        return view('admin.checkin.index', compact('bookings'));
    }

    // Melihat detail check-in satu pemesanan ($id = id pemesanan)
    public function show($id)
    {
        $booking = Booking::with(['user', 'location', 'payment', 'checkIn.verifiedBy'])
            ->whereIn('status', ['confirmed', 'completed'])
            ->findOrFail($id);

        return view('admin.checkin.show', compact('booking'));
    }

    // Mengonfirmasi check-in pengunjung ($id = id pemesanan)
    // Bisa dari pengajuan pengunjung (waiting) maupun langsung oleh admin
    public function konfirmasi(Request $request, $id)
    {
        $booking = Booking::with('checkIn')->findOrFail($id);

        if ($booking->status !== 'confirmed') {
            return back()->withErrors(['status' => 'Hanya pemesanan berstatus confirmed yang bisa check-in.']);
        }

        if ($booking->checkIn && $booking->checkIn->status === 'completed') {
            return back()->withErrors(['status' => 'Pemesanan ini sudah check-in.']);
        }

        CheckIn::updateOrCreate(
            ['booking_id' => $booking->id],
            [
                'verified_by'   => $request->user()->id,
                'checked_in_at' => now(),
                'status'        => 'completed',
            ]
        );

        return back()->with('sukses', 'Check-in ' . $booking->booking_code . ' berhasil dikonfirmasi.');
    }
}
