<?php

namespace App\Http\Controllers\controllerUser;

use App\Http\Controllers\Controller;
use App\Models\Booking;
use App\Models\CheckIn;
use Carbon\Carbon;
use Illuminate\Http\Request;

class CheckInController extends Controller
{
    // Menampilkan daftar pemesanan milik user
    public function index(Request $request)
    {
        $bookings = Booking::with(['location', 'checkIn'])
            ->where('user_id', $request->user()->id)
            ->whereIn('status', ['confirmed', 'completed'])
            ->orderByDesc('check_in_date')
            ->paginate(10);

        return view('user.checkin.index', compact('bookings'));
    }

    // Menampilkan detail check-in
    public function detail(Request $request, int $id)
    {
        $booking = Booking::with([
            'location',
            'payment',
            'checkIn'
        ])
            ->where('user_id', $request->user()->id)
            ->whereIn('status', ['confirmed', 'completed'])
            ->findOrFail($id);

        return view('user.checkin.detail', compact('booking'));
    }

    // User mengajukan check-in
    public function konfirmasi(Request $request, int $id)
    {
        $booking = Booking::with('checkIn')
            ->where('user_id', $request->user()->id)
            ->findOrFail($id);

        if ($booking->status !== 'confirmed') {
            return back()->withErrors([
                'status' => 'Hanya pemesanan yang sudah dikonfirmasi yang bisa check-in.'
            ]);
        }

        if (Carbon::parse($booking->check_in_date)->gt(today())) {
            return back()->withErrors([
                'status' => 'Check-in baru bisa diajukan pada tanggal check-in.'
            ]);
        }

        if ($booking->checkIn) {
            return back()->withErrors([
                'status' => 'Check-in untuk pemesanan ini sudah diajukan.'
            ]);
        }

        CheckIn::create([
            'booking_id' => $booking->id,
            'status' => 'waiting',
        ]);

        return redirect()
            ->route('user.checkin.detail', $booking->id)
            ->with('sukses', 'Check-in diajukan. Mohon tunggu konfirmasi admin.');
    }
}
