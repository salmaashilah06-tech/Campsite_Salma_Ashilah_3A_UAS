<?php

namespace App\Http\Controllers\controllerAdmin;

use App\Http\Controllers\Controller;
use App\Models\Booking;
use App\Models\Location;
use App\Models\LocationAvailability;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class SlotController extends Controller
{
    // Menampilkan form pengaturan dan slot 30 hari ke depan untuk satu lokasi
    public function index(Request $request)
    {
        $lokasi  = Location::orderBy('name')->get();
        $dipilih = $lokasi->firstWhere('id', (int) $request->location_id) ?? $lokasi->first();

        $hari = [];

        if ($dipilih) {
            $mulai   = today();
            $selesai = today()->addDays(29);

            $baris = LocationAvailability::where('location_id', $dipilih->id)
                ->whereBetween('date', [$mulai->toDateString(), $selesai->toDateString()])
                ->get()
                ->keyBy(fn ($r) => $r->date->toDateString());

            $terpakai = $this->terpakaiPerTanggal($dipilih->id, $mulai, $selesai);

            for ($d = $mulai->copy(); $d->lte($selesai); $d = $d->copy()->addDay()) {
                $k = $d->toDateString();

                $hari[] = [
                    'tanggal'  => $d->copy(),
                    'tersisa'  => $baris->has($k) ? $baris[$k]->available_slots : null,
                    'terpesan' => $terpakai[$k] ?? 0,
                ];
            }
        }

        return view('admin.slot.index', compact('lokasi', 'dipilih', 'hari'));
    }

    // Mengisi total slot untuk rentang tanggal
    public function simpan(Request $request)
    {
        $data = $request->validate([
            'location_id'     => ['required', 'exists:locations,id'],
            'tanggal_mulai'   => ['required', 'date', 'after_or_equal:today'],
            'tanggal_selesai' => ['required', 'date', 'after_or_equal:tanggal_mulai'],
            'total_slot'      => ['required', 'integer', 'min:0', 'max:1000'],
        ]);

        $mulai   = Carbon::parse($data['tanggal_mulai'])->startOfDay();
        $selesai = Carbon::parse($data['tanggal_selesai'])->startOfDay();

        if ($mulai->diffInDays($selesai) > 365) {
            return back()
                ->withErrors(['tanggal_selesai' => 'Rentang tanggal maksimal 366 hari.'])
                ->withInput();
        }

        $jumlahHari = 0;
        $kurang     = 0;

        DB::transaction(function () use ($data, $mulai, $selesai, &$jumlahHari, &$kurang) {
            $terpakai = $this->terpakaiPerTanggal((int) $data['location_id'], $mulai, $selesai);

            $baris = LocationAvailability::where('location_id', $data['location_id'])
                ->whereBetween('date', [$mulai->toDateString(), $selesai->toDateString()])
                ->lockForUpdate()
                ->get()
                ->keyBy(fn ($r) => $r->date->toDateString());

            for ($d = $mulai->copy(); $d->lte($selesai); $d = $d->copy()->addDay()) {
                $k        = $d->toDateString();
                $tersedia = $data['total_slot'] - ($terpakai[$k] ?? 0);

                if ($tersedia < 0) {
                    $kurang++;
                    $tersedia = 0;
                }

                $row = $baris->get($k) ?? new LocationAvailability();
                $row->location_id     = $data['location_id'];
                $row->date            = $k;
                $row->available_slots = $tersedia;
                $row->save();

                $jumlahHari++;
            }
        });

        $pesan = "Slot untuk {$jumlahHari} hari berhasil disimpan.";

        if ($kurang > 0) {
            $pesan .= " Pada {$kurang} tanggal, total slot lebih kecil dari slot yang sudah dipesan, jadi sisa slot dibuat 0.";
        }

        return redirect()
            ->route('admin.slot.index', ['location_id' => $data['location_id']])
            ->with('sukses', $pesan);
    }

    // Jumlah slot yang sudah terpakai per tanggal malam (pemesanan yang tidak dibatalkan)
    private function terpakaiPerTanggal(int $locationId, Carbon $mulai, Carbon $selesai): array
    {
        $bookings = Booking::where('location_id', $locationId)
            ->where('status', '!=', 'cancelled')
            ->whereDate('check_in_date', '<=', $selesai->toDateString())
            ->whereDate('check_out_date', '>', $mulai->toDateString())
            ->get(['check_in_date', 'check_out_date', 'slot_count']);

        $hasil = [];

        foreach ($bookings as $b) {
            $masuk  = Carbon::parse($b->check_in_date)->startOfDay();
            $keluar = Carbon::parse($b->check_out_date)->startOfDay();

            for ($d = $masuk->copy(); $d->lt($keluar); $d = $d->copy()->addDay()) {
                if ($d->lt($mulai) || $d->gt($selesai)) {
                    continue;
                }

                $k         = $d->toDateString();
                $hasil[$k] = ($hasil[$k] ?? 0) + $b->slot_count;
            }
        }

        return $hasil;
    }
}