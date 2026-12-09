<?php

namespace App\Http\Controllers\controllerUser;

use App\Http\Controllers\Controller;
use App\Models\Booking;
use App\Models\Payment;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;

class PembayaranController extends Controller
{
    // Daftar metode pembayaran yang diterima
    private const METODE = ['Transfer BCA', 'Transfer BRI', 'Transfer Mandiri', 'DANA', 'GoPay'];

    // Menampilkan halaman pembayaran ($id = id pemesanan)
    public function create(Request $request, $id = null)
    {
        if (! $id) {
            return redirect()->route('user.pemesanan.index');
        }

        $booking = Booking::with(['location', 'payment'])
            ->where('user_id', $request->user()->id)
            ->findOrFail($id);

        if ($booking->status !== 'pending') {
            return redirect()->route('user.pemesanan.show', $booking->id)
                ->withErrors(['status' => 'Pemesanan ini tidak bisa dibayar (status: ' . $booking->status . ').']);
        }

        // Pembayaran yang sedang diproses atau sudah lunas tidak perlu diunggah ulang
        if ($booking->payment && $booking->payment->status !== 'rejected') {
            return redirect()->route('user.pembayaran.status', $booking->id);
        }

        $metode = self::METODE;

        return view('user.pembayaran.create', compact('booking', 'metode'));
    }

    // Menyimpan informasi pembayaran, jumlah selalu diambil dari total pemesanan
    public function store(Request $request)
    {
        $data = $request->validate([
            'booking_id'     => ['required', 'exists:bookings,id'],
            'payment_method' => ['required', Rule::in(self::METODE)],
            'payment_proof'  => ['required', 'file', 'mimes:jpg,jpeg,png,pdf', 'max:2048'],
        ], [
            'payment_proof.required' => 'Bukti pembayaran wajib diunggah.',
            'payment_proof.mimes'    => 'Bukti pembayaran harus berupa JPG, PNG, atau PDF.',
            'payment_proof.max'      => 'Ukuran bukti pembayaran maksimal 2 MB.',
        ]);

        $booking = Booking::with('payment')
            ->where('user_id', $request->user()->id)
            ->findOrFail($data['booking_id']);

        if ($booking->status !== 'pending') {
            return back()->withErrors(['status' => 'Pemesanan ini tidak bisa dibayar (status: ' . $booking->status . ').']);
        }

        if ($booking->payment && $booking->payment->status !== 'rejected') {
            return back()->withErrors(['status' => 'Pembayaran untuk pemesanan ini sudah diunggah.']);
        }

        $path = $request->file('payment_proof')->store('bukti-pembayaran', 'local');

        // Jika sebelumnya ditolak, bukti lama diganti
        if ($booking->payment && $booking->payment->payment_proof) {
            Storage::disk('local')->delete($booking->payment->payment_proof);
        }

        Payment::updateOrCreate(
            ['booking_id' => $booking->id],
            [
                'payment_method' => $data['payment_method'],
                'amount'         => $booking->total_price,
                'payment_proof'  => $path,
                'status'         => 'pending',
            ]
        );

        return redirect()->route('user.pembayaran.status', $booking->id)
            ->with('sukses', 'Bukti pembayaran berhasil diunggah. Mohon tunggu verifikasi admin.');
    }

    // Melihat status pembayaran ($id = id pemesanan)
    public function status(Request $request, $id = null)
    {
        if (! $id) {
            return redirect()->route('user.pemesanan.index');
        }

        $booking = Booking::with(['location', 'payment'])
            ->where('user_id', $request->user()->id)
            ->findOrFail($id);

        return view('user.pembayaran.status', compact('booking'));
    }
}
