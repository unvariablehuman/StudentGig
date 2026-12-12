{{--
    Logo perusahaan: kotak membulat (logo biasanya persegi). Tanpa logo → inisial nama perusahaan.
    size: 'default' (48px) | 'lg' (72px mobile / 96px desktop)
--}}
@props(['name', 'src' => null, 'size' => 'default'])

@php
    $sizeClass = $size === 'lg' ? 'media media-lg rounded-4' : 'media rounded-3 fs-6';
    $initials = collect(explode(' ', $name))->filter()->take(2)->map(fn ($w) => mb_strtoupper(mb_substr($w, 0, 1)))->implode('');
@endphp

@if ($src)
    <img src="{{ $src }}" alt="Logo {{ $name }}" {{ $attributes->class("{$sizeClass} bg-white object-fit-contain") }}>
@else
    <span {{ $attributes->class("{$sizeClass} bg-info-subtle fw-extrabold") }} aria-hidden="true">
        {{ $initials }}
    </span>
@endif
