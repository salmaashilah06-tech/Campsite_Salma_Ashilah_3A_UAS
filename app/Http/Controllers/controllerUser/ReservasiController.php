<?php

namespace App\Http\Controllers\controllerUser;

use App\Http\Controllers\Controller;
use App\Models\Booking;
use App\Models\Location;
use App\Models\LocationAvailability;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class ReservasiController extends Controller
{
    // Menampilkan formulir pemesanan lokasi camping
    public function create(?int $id = null)
    {
        if (! $id) {
            return redirect()->route('user.lokasi.index');
        }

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
            'slot_count'     => ['required', 'integer', 'min:1'],
            'notes'          => ['nullable', 'string', 'max:500'],
        ]);

        $checkIn = Carbon::parse($data['check_in_date']);
        $checkOut = Carbon::parse($data['check_out_date']);

        $malam = (int) $checkIn->diffInDays($checkOut);

        // Membuat daftar tanggal malam menginap
        // Tanggal check-out tidak dihitung
        $tanggalMalam = [];

        for ($i = 0; $i < $malam; $i++) {
            $tanggalMalam[] = $checkIn
                ->copy()
                ->addDays($i)
                ->toDateString();
        }

        $hasil = DB::transaction(function () use (
            $data,
            $request,
            $tanggalMalam,
            $malam
        ) {
            // Mengunci data lokasi agar pemesanan bersamaan
            // tidak menggunakan jumlah slot yang sama
            $location = Location::where('is_active', true)
                ->lockForUpdate()
                ->findOrFail($data['location_id']);

            $totalSlot = (int) $location->total_slots;

            // Memastikan jumlah slot yang dipesan tidak melebihi total slot
            if ($data['slot_count'] > $totalSlot) {
                return [
                    'error' => [
                        'slot_count' => "Jumlah slot yang tersedia hanya {$totalSlot} slot."
                    ]
                ];
            }

            // Memeriksa kapasitas tamu
            $kapasitasMaksimal = $location->capacity * $data['slot_count'];

            if ($data['guest_count'] > $kapasitasMaksimal) {
                return [
                    'error' => [
                        'guest_count' => 'Jumlah tamu melebihi kapasitas lokasi.'
                    ]
                ];
            }

            // Membuat data ketersediaan otomatis untuk tanggal
            // yang belum memiliki data di database
            foreach ($tanggalMalam as $tanggal) {
                LocationAvailability::firstOrCreate(
                    [
                        'location_id' => $location->id,
                        'date' => $tanggal,
                    ],
                    [
                        'available_slots' => $totalSlot,
                    ]
                );
            }

            // Mengambil dan mengunci data ketersediaan slot
            $ketersediaan = LocationAvailability::where(
                    'location_id',
                    $location->id
                )
                ->whereIn('date', $tanggalMalam)
                ->lockForUpdate()
                ->get()
                ->keyBy(function ($row) {
                    return Carbon::parse($row->date)->toDateString();
                });

            // Memeriksa ketersediaan slot pada setiap malam
            foreach ($tanggalMalam as $tanggal) {
                $baris = $ketersediaan->get($tanggal);

                if (! $baris || $baris->available_slots < $data['slot_count']) {
                    $tgl = Carbon::parse($tanggal)->format('d-m-Y');

                    return [
                        'error' => [
                            'slot_count' => "Slot tidak mencukupi pada tanggal {$tgl}."
                        ]
                    ];
                }
            }

            // Mengurangi slot pada setiap tanggal malam menginap
            LocationAvailability::where('location_id', $location->id)
                ->whereIn('date', $tanggalMalam)
                ->decrement('available_slots', $data['slot_count']);

            // Menghitung total harga
            $total = $location->price_per_night
                * $malam
                * $data['slot_count'];

            // Membuat kode booking unik
            do {
                $kode = 'CMP-' . now()->format('ymd') . '-'
                    . strtoupper(Str::random(5));
            } while (Booking::where('booking_code', $kode)->exists());

            // Menyimpan data pemesanan
            $booking = Booking::create([
                'user_id' => $request->user()->id,
                'location_id' => $location->id,
                'booking_code' => $kode,
                'check_in_date' => $data['check_in_date'],
                'check_out_date' => $data['check_out_date'],
                'guest_count' => $data['guest_count'],
                'slot_count' => $data['slot_count'],
                'total_price' => $total,
                'status' => 'pending',
                'notes' => $data['notes'] ?? null,
            ]);

            return [
                'booking' => $booking
            ];
        });

        // Menampilkan pesan jika pemesanan gagal
        if (isset($hasil['error'])) {
            return back()
                ->withErrors($hasil['error'])
                ->withInput();
        }

        // Menuju halaman konfirmasi
        return redirect()->route(
            'user.reservasi.konfirmasi',
            $hasil['booking']->id
        );
    }

    // Menampilkan konfirmasi pemesanan
    public function konfirmasi(Request $request, ?int $id = null)
    {
        if (! $id) {
            return redirect()->route('user.pemesanan.index');
        }

        $booking = Booking::with('location')
            ->where('user_id', $request->user()->id)
            ->findOrFail($id);

        return view('user.reservasi.konfirmasi', compact('booking'));
    }

    // Membatalkan pemesanan
    // Pengembalian slot ditangani oleh method batalkan() di model Booking
    public function batal(Request $request, int $id)
    {
        $booking = Booking::where('user_id', $request->user()->id)
            ->findOrFail($id);

        if ($booking->status !== 'pending') {
            return back()->withErrors([
                'status' => 'Hanya pemesanan berstatus pending yang bisa dibatalkan.'
            ]);
        }

        $booking->batalkan();

        return redirect()
            ->route('user.pemesanan.index')
            ->with('sukses', 'Pemesanan berhasil dibatalkan.');
    }
}
