@extends('layouts.user')

@section('title', 'Check-in')

@section('content')
<div class="cs-wrap">
    <h2 class="cs-title">Check-in</h2>

    <div class="cs-box" style="margin-top:24px;">
        @include('user.partials.alert')

        <div class="table-responsive">
            <table class="table align-middle">
                <thead>
                    <tr><th>Kode</th><th>Lokasi</th><th>Tanggal Check-in</th><th>Status</th><th></th></tr>
                </thead>
                <tbody>
                    @forelse ($bookings as $b)
                        <tr>
                            <td><strong>{{ $b->booking_code }}</strong></td>
                            <td>{{ $b->location->name ?? '-' }}</td>
                            <td>{{ \Carbon\Carbon::parse($b->check_in_date)->format('d/m/Y') }}</td>
                            <td>@include('user.partials.badge', ['status' => $b->checkIn->status ?? 'belum', 'label' => $b->checkIn ? null : 'Belum check-in'])</td>
                            <td><a href="{{ route('user.checkin.detail', $b->id) }}" class="cs-btn">Detail</a></td>
                        </tr>
                    @empty
                        <tr><td colspan="5" class="text-center text-muted">Belum ada pemesanan yang dikonfirmasi.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
