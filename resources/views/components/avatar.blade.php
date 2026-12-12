{{--
    Avatar (Figma 11:74) — lingkaran bg aqua dengan inisial; kalau ada foto profil, foto yang tampil.
    size: 'default' (44px) | 'lg' (72px mobile / 96px desktop, untuk halaman profil)
--}}
@props(['initials' => '', 'src' => null, 'size' => 'default', 'alt' => ''])

@php
    $sizeClass = $size === 'lg' ? 'media media-lg' : 'media small';
@endphp

@if ($src)
    <img src="{{ $src }}" alt="{{ $alt }}" {{ $attributes->class("{$sizeClass} rounded-circle bg-info-subtle object-fit-cover") }}>
@else
    <span {{ $attributes->class("{$sizeClass} rounded-circle bg-info-subtle fw-bold") }}>
        {{ $initials }}
    </span>
@endif
