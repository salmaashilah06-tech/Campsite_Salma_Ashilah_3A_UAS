<?php

namespace App\Http\Controllers\controllerAdmin;

use App\Http\Controllers\Controller;
use App\Models\Booking;
use App\Models\Payment;
use Illuminate\Filesystem\FilesystemAdapter;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Symfony\Component\HttpFoundation\StreamedResponse;

class TransaksiController extends Controller
{
    // Disk privat untuk bukti pembayaran
    private function disk(): FilesystemAdapter
    {
        return Storage::disk('local');
    }

    // Menampilkan daftar transaksi
    public function index(Request $request)
    {
        $payments = Payment::with(['booking.user', 'booking.location'])
            ->when($request->filled('status'), function ($q) use ($request) {
                $q->where('status', $request->status);
            })
            ->when($request->filled('cari'), function ($q) use ($request) {
                $cari = $request->cari;

                $q->whereHas('booking', function ($b) use ($cari) {
                    $b->where('booking_code', 'like', "%{$cari}%")
                      ->orWhereHas('user', function ($u) use ($cari) {
                          $u->where('name', 'like', "%{$cari}%");
                      });
                });
            })
            ->latest()
            ->paginate(10)
            ->withQueryString();

        return view('admin.transaksi.index', compact('payments'));
    }

    // Melihat detail transaksi
    public function show(int $id)
    {
        $payment = Payment::with([
            'booking.user',
            'booking.location'
        ])->findOrFail($id);

        return view('admin.transaksi.show', compact('payment'));
    }

    // Menampilkan bukti pembayaran
    public function bukti(int $id): StreamedResponse
    {
        $payment = Payment::findOrFail($id);
        $disk = $this->disk();

        abort_unless(
            $payment->payment_proof &&
            $disk->exists($payment->payment_proof),
            404,
            'Bukti pembayaran tidak ditemukan.'
        );

        return $disk->response($payment->payment_proof);
    }

    // Memverifikasi pembayaran
    public function verifikasi(int $id)
    {
        $hasil = DB::transaction(function () use ($id) {

            $payment = Payment::lockForUpdate()->findOrFail($id);
            $booking = Booking::lockForUpdate()
                ->findOrFail($payment->booking_id);

            if ($payment->status !== 'pending') {
                return [
                    'error' => 'Hanya pembayaran berstatus pending yang bisa diverifikasi.'
                ];
            }

            if (in_array($booking->status, ['cancelled', 'completed'])) {
                return [
                    'error' => 'Pemesanan sudah dibatalkan atau selesai.'
                ];
            }

            $payment->update([
                'status' => 'verified'
            ]);

            if ($booking->status === 'pending') {
                $booking->update([
                    'status' => 'confirmed'
                ]);
            }

            return [
                'kode' => $booking->booking_code
            ];
        });

        if (isset($hasil['error'])) {
            return back()->withErrors([
                'status' => $hasil['error']
            ]);
        }

        return back()->with(
            'sukses',
            'Pembayaran ' . $hasil['kode'] . ' berhasil diverifikasi.'
        );
    }

    // Menolak pembayaran
    public function tolak(int $id)
    {
        $payment = Payment::with('booking')->findOrFail($id);

        if ($payment->status !== 'pending') {
            return back()->withErrors([
                'status' => 'Hanya pembayaran berstatus pending yang bisa ditolak.'
            ]);
        }

        $payment->update([
            'status' => 'rejected'
        ]);

        return back()->with(
            'sukses',
            'Pembayaran ' . $payment->booking->booking_code . ' ditolak.'
        );
    }
}
