@props([
    'variant' => 'primary',
    'heartbeat' => false,
    'href' => null,
    'type' => 'button',
])

@php
    $base = 'min-h-11 inline-flex items-center justify-center gap-2 px-5 rounded-xl text-sm font-semibold rm-transition rm-btn';
    $variants = [
        'primary' => 'bg-[#C81E1E] hover:bg-[#B91C1C] text-white',
        'accent' => 'bg-[#FBC02D] hover:bg-[#F9A825] text-[#262322]',
        'secondary' => 'border border-[#EAE6DF] bg-white hover:bg-[#FAF8F5] text-[#262322]',
        'ghost' => 'text-[#262322] hover:bg-[#FAF8F5]',
    ];
    $classes = $base . ' ' . ($variants[$variant] ?? $variants['primary']) . ($heartbeat ? ' rm-heartbeat' : '');
@endphp

@if($href)
    <a href="{{ $href }}" {{ $attributes->merge(['class' => $classes]) }}>
        {{ $slot }}
    </a>
@else
    <button type="{{ $type }}" {{ $attributes->merge(['class' => $classes]) }}>
        {{ $slot }}
    </button>
@endif
