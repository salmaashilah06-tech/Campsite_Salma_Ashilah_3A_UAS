<?php

namespace App\Http\Controllers\controllerAdmin;

use App\Http\Controllers\Controller;
use App\Models\Booking;
use App\Models\CheckOut;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class CheckOutController extends Controller
{
    // Menampilkan daftar pemesanan yang sudah check-in beserta status check-out-nya
    // Filter status: belum (belum ada pengajuan), waiting, completed
    public function index(Request $request)
    {
        $bookings = Booking::with(['user', 'location', 'checkIn', 'checkOut'])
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

    // Melihat detail check-out satu pemesanan ($id = id pemesanan)
    public function show($id)
    {
        $booking = Booking::with(['user', 'location', 'payment', 'checkIn', 'checkOut.verifiedBy'])
            ->whereHas('checkIn', fn ($c) => $c->where('status', 'completed'))
            ->findOrFail($id);

        return view('admin.checkout.show', compact('booking'));
    }

    // Mengonfirmasi check-out pengunjung ($id = id pemesanan), pemesanan menjadi completed
    public function konfirmasi(Request $request, $id)
    {
        $booking = Booking::with(['checkIn', 'checkOut'])->findOrFail($id);

        if (! $booking->checkIn || $booking->checkIn->status !== 'completed') {
            return back()->withErrors(['status' => 'Pengunjung belum check-in, check-out belum bisa diproses.']);
        }

        if ($booking->status !== 'confirmed') {
            return back()->withErrors(['status' => 'Pemesanan ini sudah selesai atau dibatalkan.']);
        }

        DB::transaction(function () use ($booking, $request) {
            CheckOut::updateOrCreate(
                ['booking_id' => $booking->id],
                [
                    'verified_by'    => $request->user()->id,
                    'checked_out_at' => now(),
                    'status'         => 'completed',
                ]
            );

            $booking->update(['status' => 'completed']);
        });

        return back()->with('sukses', 'Check-out ' . $booking->booking_code . ' berhasil, pemesanan selesai.');
    }
}
