{{--
    Figma: Button (18:370) — Primary (amber), Secondary (ink), Outline, Ghost. Tinggi 48px, radius 12, teks 14 bold.
    Jadi <a> kalau ada href, selain itu <button>.

    Props:
    - variant : 'primary' | 'secondary' | 'outline' | 'ghost'
    - href    : URL (opsional)
    - type    : type tombol, default 'button'
    - block   : true = full-width di mobile, auto mulai sm (untuk tombol form)
    - disabled
--}}
@props([
    'variant' => 'primary',
    'href' => null,
    'type' => 'button',
    'block' => false,
    'disabled' => false,
])

@php
    $variants = [
        'primary' => 'bg-amber text-ink hover:bg-amber/85 active:bg-amber/70',
        'secondary' => 'bg-ink text-white hover:bg-dark active:bg-dark/90',
        'outline' => 'border border-line bg-white text-ink hover:bg-soft active:bg-line',
        'ghost' => 'text-ink hover:bg-ink/5 active:bg-ink/10',
    ];

    $classes = implode(' ', [
        'inline-flex h-12 items-center justify-center gap-2 rounded-12 px-6 text-14 font-bold whitespace-nowrap',
        'focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-dark',
        'disabled:cursor-not-allowed disabled:opacity-50 aria-disabled:pointer-events-none aria-disabled:opacity-50',
        $variants[$variant] ?? $variants['primary'],
        $block ? 'w-full sm:w-auto' : '',
    ]);
@endphp

@if ($href)
    {{-- Link nonaktif dirender tanpa href: tidak bisa diklik maupun difokus. --}}
    <a @if ($disabled) role="link" aria-disabled="true" @else href="{{ $href }}" @endif {{ $attributes->class($classes) }}>
        {{ $slot }}
    </a>
@else
    <button type="{{ $type }}" @disabled($disabled) {{ $attributes->class($classes) }}>
        {{ $slot }}
    </button>
@endif
