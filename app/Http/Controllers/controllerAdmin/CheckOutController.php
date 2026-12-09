<?php

namespace App\Http\Controllers\controllerAdmin;

use App\Http\Controllers\Controller;
use App\Models\Booking;
use App\Models\CheckOut;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class CheckOutController extends Controller
{
    // Daftar pengunjung yang sudah check-in
    public function index(Request $request)
    {
        $bookings = Booking::with(['user', 'location', 'checkOut'])
            ->whereIn('status', ['confirmed', 'completed'])
            ->whereHas('checkIn', fn ($c) => $c->where('status', 'completed'))
            ->when($request->status === 'belum', fn ($q) => $q->doesntHave('checkOut'))
            ->when(in_array($request->status, ['waiting', 'completed']), function ($q) use ($request) {
                $q->whereHas('checkOut', fn ($c) => $c->where('status', $request->status));
            })
            ->when($request->filled('cari'), function ($q) use ($request) {
                $cari = $request->cari;
                $q->where(function ($qq) use ($cari) {
                    $qq->where('booking_code', 'like', "%{$cari}%")
                       ->orWhereHas('user', fn ($u) => $u->where('name', 'like', "%{$cari}%"));
                });
            })
            ->orderByDesc('check_out_date')
            ->paginate(10)
            ->withQueryString();

        return view('admin.checkout.index', compact('bookings'));
    }

    // Detail check-out
    public function show(int $id)
    {
        $booking = Booking::with([
            'user',
            'location',
            'checkIn',
            'checkOut.verifiedBy'
        ])
            ->whereIn('status', ['confirmed', 'completed'])
            ->findOrFail($id);

        return view('admin.checkout.show', compact('booking'));
    }

    // Mengonfirmasi check-out
    public function konfirmasi(Request $request, int $id)
    {
        $hasil = DB::transaction(function () use ($request, $id) {

            $booking = Booking::with(['checkIn', 'checkOut'])
                ->lockForUpdate()
                ->findOrFail($id);

            if ($booking->status !== 'confirmed') {
                return ['error' => 'Hanya pemesanan berstatus confirmed yang bisa check-out.'];
            }

            if (! $booking->checkIn || $booking->checkIn->status !== 'completed') {
                return ['error' => 'Pengunjung belum check-in, check-out belum bisa dikonfirmasi.'];
            }

            if ($booking->checkOut && $booking->checkOut->status === 'completed') {
                return ['error' => 'Pemesanan ini sudah check-out.'];
            }

            CheckOut::updateOrCreate(
                ['booking_id' => $booking->id],
                [
                    'verified_by'    => $request->user()->id,
                    'checked_out_at' => now(),
                    'status'         => 'completed',
                ]
            );

            $booking->update(['status' => 'completed']);

            return ['kode' => $booking->booking_code];
        });

        if (isset($hasil['error'])) {
            return back()->withErrors(['status' => $hasil['error']]);
        }

        return back()->with(
            'sukses',
            'Check-out ' . $hasil['kode'] . ' berhasil dikonfirmasi.'
        );
    }
}
