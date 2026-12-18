@props(['label', 'nilai', 'warna' => 'text-sky-700'])

<div class="rounded-xl bg-white p-5 shadow-sm">
    <p class="text-xs text-gray-500">{{ $label }}</p>
    <p class="mt-1 text-2xl font-bold {{ $warna }}">{{ $nilai }}</p>
</div>