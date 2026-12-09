<?php

namespace App\Http\Controllers\controllerUser;

use App\Http\Controllers\Controller;
use App\Models\Booking;
use App\Models\CheckOut;
use Carbon\Carbon;
use Illuminate\Http\Request;

class CheckOutController extends Controller
{
    // Hanya mengambil pemesanan milik user yang login
    private function milikSaya(Request $request)
    {
        return Booking::where('user_id', $request->user()->id);
    }

    // Menampilkan daftar pemesanan untuk check-out
    public function index(Request $request)
    {
        $bookings = $this->milikSaya($request)
            ->with(['location', 'checkOut'])
            ->whereIn('status', ['confirmed', 'completed'])
            ->whereHas('checkIn', function ($q) {
                $q->where('status', 'completed');
            })
            ->orderByDesc('check_out_date')
            ->get();

        return view('user.checkout.index', compact('bookings'));
    }

    // Menampilkan detail check-out
    public function detail(Request $request, int $id)
    {
        $booking = $this->milikSaya($request)
            ->with(['location', 'checkIn', 'checkOut'])
            ->whereIn('status', ['confirmed', 'completed'])
            ->whereHas('checkIn', function ($q) {
                $q->where('status', 'completed');
            })
            ->findOrFail($id);

        return view('user.checkout.detail', compact('booking'));
    }

    // Mengajukan check-out
    public function ajukan(Request $request)
    {
        $data = $request->validate([
            'booking_id' => ['required', 'integer']
        ]);

        $booking = $this->milikSaya($request)
            ->with(['checkIn', 'checkOut'])
            ->findOrFail($data['booking_id']);

        if (
            $booking->status !== 'confirmed' ||
            ($booking->checkIn->status ?? null) !== 'completed'
        ) {
            return back()->withErrors([
                'status' => 'Check-out hanya bisa diajukan setelah check-in dikonfirmasi.'
            ]);
        }

        // Memastikan tanggal check-out sudah tiba
        if (today()->lt(Carbon::parse($booking->check_out_date))) {
            return back()->withErrors([
                'status' => 'Check-out hanya bisa diajukan pada tanggal check-out.'
            ]);
        }

        if ($booking->checkOut) {
            return back()->withErrors([
                'status' => 'Pengajuan check-out sudah pernah dilakukan.'
            ]);
        }

        CheckOut::create([
            'booking_id' => $booking->id,
            'status' => 'waiting'
        ]);

        return redirect()
            ->route('user.checkout.detail', $booking->id)
            ->with('sukses', 'Pengajuan check-out terkirim. Tunggu konfirmasi admin.');
    }
}
