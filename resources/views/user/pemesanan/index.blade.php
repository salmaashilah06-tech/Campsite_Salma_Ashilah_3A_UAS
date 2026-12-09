@extends('layouts.user')

@section('title', 'Pesanan Saya')

@section('content')
<div class="cs-wrap">
    <h2 class="cs-title">Pesanan Saya</h2>

    <div class="cs-box" style="margin-top:24px;">
        @include('user.partials.alert')

        <div class="table-responsive">
            <table class="table align-middle">
                <thead>
                    <tr>
                        <th>Kode</th>
                        <th>Lokasi</th>
                        <th>Menginap</th>
                        <th>Total</th>
                        <th>Pemesanan</th>
                        <th>Pembayaran</th>
                        <th></th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($bookings as $b)
                        <tr>
                            <td><strong>{{ $b->booking_code }}</strong></td>
                            <td>{{ $b->location->name ?? '-' }}</td>
                            <td style="white-space:nowrap">
                                {{ \Carbon\Carbon::parse($b->check_in_date)->format('d/m/Y') }}
                                &ndash;
                                {{ \Carbon\Carbon::parse($b->check_out_date)->format('d/m/Y') }}
                            </td>
                            <td style="white-space:nowrap">Rp{{ number_format($b->total_price, 0, ',', '.') }}</td>
                            <td>@include('user.partials.badge', ['status' => $b->status])</td>
                            <td>
                                @if ($b->payment)
                                    @include('user.partials.badge', ['status' => $b->payment->status])
                                @else
                                    @include('user.partials.badge', ['status' => 'belum', 'label' => 'Belum bayar'])
                                @endif
                            </td>
                            <td><a href="{{ route('user.pemesanan.show', $b->id) }}" class="cs-btn" style="padding:6px 12px;">Detail</a></td>
                        </tr>
                    @empty
                        <tr><td colspan="7" class="text-center text-muted">Belum ada pesanan.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        {{ $bookings->links('pagination::bootstrap-5') }}
    </div>
</div>
@endsection
