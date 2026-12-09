@php
    $daftar = [
        'belum'     => ['Belum',         '#5b6560', '#e4e6e5'],
        'pending'   => ['Pending',       '#8a6d00', '#fff3cd'],
        'waiting'   => ['Menunggu',      '#8a6d00', '#fff3cd'],
        'confirmed' => ['Dikonfirmasi',  '#1b5aa6', '#d7e8fb'],
        'verified'  => ['Terverifikasi', '#1f6b3f', '#d9f1e2'],
        'completed' => ['Selesai',       '#1f6b3f', '#d9f1e2'],
        'rejected'  => ['Ditolak',       '#a32b2b', '#fdeaea'],
        'cancelled' => ['Dibatalkan',    '#5b6560', '#e4e6e5'],
    ];

    [$teks, $warna, $latar] = $daftar[$status] ?? [ucfirst($status), '#5b6560', '#e4e6e5'];

    // Teks khusus (misalnya "Belum check-in") menggantikan teks bawaan
    $teks = $label ?? $teks;
@endphp
<span @style([
    'display:inline-block',
    'padding:3px 10px',
    'border-radius:999px',
    'font-size:12px',
    'font-weight:600',
    "color:$warna",
    "background:$latar",
])>{{ $teks }}</span>