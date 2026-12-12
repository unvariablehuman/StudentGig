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
        'primary' => 'btn-warning',
        'secondary' => 'btn-primary',
        'outline' => 'btn-outline-secondary',
        'ghost' => 'btn-link',
    ];

    $classes = implode(' ', [
        'btn',
        $variants[$variant] ?? $variants['primary'],
        $block ? 'w-100 w-sm-auto' : '',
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
