<?php

namespace App\Http\Controllers\controllerAdmin;

use App\Http\Controllers\Controller;
use App\Models\Payment;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;

class TransaksiController extends Controller
{
    // Menampilkan daftar transaksi pembayaran, bisa difilter status dan dicari
    public function index(Request $request)
    {
        $payments = Payment::with(['booking.user', 'booking.location'])
            ->when($request->filled('status'), fn ($q) => $q->where('status', $request->status))
            ->when($request->filled('cari'), function ($q) use ($request) {
                $cari = $request->cari;
                $q->whereHas('booking', function ($b) use ($cari) {
                    $b->where('booking_code', 'like', "%{$cari}%")
                      ->orWhereHas('user', fn ($u) => $u->where('name', 'like', "%{$cari}%"));
                });
            })
            ->latest()
            ->paginate(10)
            ->withQueryString();

        return view('admin.transaksi.index', compact('payments'));
    }

    // Melihat detail transaksi
    public function show($id)
    {
        $payment = Payment::with(['booking.user', 'booking.location'])->findOrFail($id);

        return view('admin.transaksi.show', compact('payment'));
    }

    // Menampilkan file bukti pembayaran (disimpan privat, hanya admin yang bisa melihat)
    public function bukti($id)
    {
        $payment = Payment::findOrFail($id);

        abort_unless(
            $payment->payment_proof && Storage::disk('local')->exists($payment->payment_proof),
            404,
            'Bukti pembayaran tidak ditemukan.'
        );

        return Storage::disk('local')->response($payment->payment_proof);
    }

    // Memverifikasi pembayaran pengunjung, pemesanan otomatis dikonfirmasi
    public function verifikasi($id)
    {
        $payment = Payment::with('booking')->findOrFail($id);

        if ($payment->status !== 'pending') {
            return back()->withErrors(['status' => 'Hanya pembayaran berstatus pending yang bisa diverifikasi.']);
        }

        if (in_array($payment->booking->status, ['cancelled', 'completed'])) {
            return back()->withErrors(['status' => 'Pemesanan ini sudah dibatalkan atau selesai, pembayaran tidak bisa diverifikasi.']);
        }

        DB::transaction(function () use ($payment) {
            $payment->update(['status' => 'verified']);

            if ($payment->booking->status === 'pending') {
                $payment->booking->update(['status' => 'confirmed']);
            }
        });

        return back()->with('sukses', 'Pembayaran ' . $payment->booking->booking_code . ' diverifikasi dan pemesanan dikonfirmasi.');
    }

    // Menolak pembayaran, pengunjung bisa mengunggah ulang bukti
    public function tolak($id)
    {
        $payment = Payment::with('booking')->findOrFail($id);

        if ($payment->status !== 'pending') {
            return back()->withErrors(['status' => 'Hanya pembayaran berstatus pending yang bisa ditolak.']);
        }

        $payment->update(['status' => 'rejected']);

        return back()->with('sukses', 'Pembayaran ' . $payment->booking->booking_code . ' ditolak. Pengunjung dapat mengunggah ulang bukti.');
    }
}
