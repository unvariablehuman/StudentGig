{{--
    Avatar (Figma 11:74) — lingkaran bg aqua dengan inisial; kalau ada foto profil, foto yang tampil.
    size: 'default' (44px) | 'lg' (72px mobile / 96px desktop, untuk halaman profil)
--}}
@props(['initials' => '', 'src' => null, 'size' => 'default', 'alt' => ''])

@php
    $sizeClass = $size === 'lg' ? 'size-18 text-24 md:size-24 md:text-30' : 'size-11 text-14';
@endphp

@if ($src)
    <img src="{{ $src }}" alt="{{ $alt }}" {{ $attributes->class("{$sizeClass} shrink-0 rounded-full bg-aqua object-cover") }}>
@else
    <span {{ $attributes->class("{$sizeClass} inline-flex shrink-0 items-center justify-center rounded-full bg-aqua font-bold text-ink") }}>
        {{ $initials }}
    </span>
@endif
