@props(['status'])

@php
    $warna = [
        'berhasil'    => 'bg-green-100 text-green-700',
        'pending'     => 'bg-yellow-100 text-yellow-700',
        'gagal'       => 'bg-red-100 text-red-700',
        'kedaluwarsa' => 'bg-gray-200 text-gray-700',
    ][$status] ?? 'bg-gray-100 text-gray-600';
@endphp

<span class="rounded-full px-3 py-1 text-xs font-semibold {{ $warna }}">{{ ucfirst($status) }}</span>