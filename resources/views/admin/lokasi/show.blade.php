<?php

namespace App\Http\Controllers\controllerUser;

use App\Http\Controllers\Controller;
use App\Models\Booking;
use App\Models\Location;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class ReservasiController extends Controller
{
    // Menampilkan formulir pemesanan lokasi camping
    public function create($id)
    {
        $location = Location::with('category')
            ->where('is_active', true)
            ->findOrFail($id);

        return view('user.reservasi.create', compact('location'));
    }

    // Menyimpan data reservasi
    public function store(Request $request)
    {
        $data = $request->validate([
            'location_id'    => ['required', 'exists:locations,id'],
            'check_in_date'  => ['required', 'date', 'after_or_equal:today'],
            'check_out_date' => ['required', 'date', 'after:check_in_date'],
            'guest_count'    => ['required', 'integer', 'min:1', 'max:100'],
            'slot_count'     => ['required', 'integer', 'min:1', 'max:20'],
            'notes'          => ['nullable', 'string', 'max:500'],
        ]);

        // Transaksi + lock mencegah dua pemesan mengambil slot terakhir bersamaan
        $hasil = DB::transaction(function () use ($data, $request) {
            $location = Location::where('is_active', true)
                ->lockForUpdate()
                ->findOrFail($data['location_id']);

            // Jumlah tamu tidak boleh melebihi kapasitas semua slot yang dipesan
            if ($data['guest_count'] > $location->capacity * $data['slot_count']) {
                return ['error' => ['guest_count' => 'Jumlah tamu melebihi kapasitas lokasi.']];
            }

            // Hitung slot yang sudah terpakai pada rentang tanggal yang tumpang tindih
            $slotTerpakai = Booking::where('location_id', $location->id)
                ->whereNotIn('status', ['cancelled'])
                ->where('check_in_date', '<', $data['check_out_date'])
                ->where('check_out_date', '>', $data['check_in_date'])
                ->sum('slot_count');

            $slotTersisa = $location->total_slots - $slotTerpakai;

            if ($data['slot_count'] > $slotTersisa) {
                return ['error' => [
                    'slot_count' => $slotTersisa > 0
                        ? "Slot tersisa pada tanggal tersebut hanya {$slotTersisa}."
                        : 'Slot pada tanggal tersebut sudah penuh.',
                ]];
            }

            $malam = (int) Carbon::parse($data['check_in_date'])
                ->diffInDays(Carbon::parse($data['check_out_date']));

            $total = $location->price_per_night * $malam * $data['slot_count'];

            // Pastikan kode booking unik
            do {
                $kode = 'CMP-' . now()->format('ymd') . '-' . strtoupper(Str::random(5));
            } while (Booking::where('booking_code', $kode)->exists());

            $booking = Booking::create([
                'user_id'        => $request->user()->id,
                'location_id'    => $location->id,
                'booking_code'   => $kode,
                'check_in_date'  => $data['check_in_date'],
                'check_out_date' => $data['check_out_date'],
                'guest_count'    => $data['guest_count'],
                'slot_count'     => $data['slot_count'],
                'total_price'    => $total,
                'status'         => 'pending',
                'notes'          => $data['notes'] ?? null,
            ]);

            return ['booking' => $booking];
        });

        if (isset($hasil['error'])) {
            return back()->withErrors($hasil['error'])->withInput();
        }

        return redirect()->route('user.reservasi.konfirmasi', $hasil['booking']->id);
    }

    // Menampilkan konfirmasi pemesanan
    public function konfirmasi(Request $request, $id)
    {
        $booking = Booking::with('location')
            ->where('user_id', $request->user()->id)
            ->findOrFail($id);

        return view('user.reservasi.konfirmasi', compact('booking'));
    }
}