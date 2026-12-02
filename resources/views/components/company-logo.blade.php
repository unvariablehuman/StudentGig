{{--
    Logo perusahaan: kotak membulat (logo biasanya persegi). Tanpa logo → inisial nama perusahaan.
    size: 'default' (48px) | 'lg' (72px mobile / 96px desktop)
--}}
@props(['name', 'src' => null, 'size' => 'default'])

@php
    $sizeClass = $size === 'lg' ? 'size-18 rounded-16 text-24 md:size-24 md:rounded-24 md:text-30' : 'size-12 rounded-12 text-16';
    $initials = collect(explode(' ', $name))->filter()->take(2)->map(fn ($w) => mb_strtoupper(mb_substr($w, 0, 1)))->implode('');
@endphp

@if ($src)
    <img src="{{ $src }}" alt="Logo {{ $name }}" {{ $attributes->class("{$sizeClass} shrink-0 bg-white object-contain") }}>
@else
    <span {{ $attributes->class("{$sizeClass} inline-flex shrink-0 items-center justify-center bg-aqua font-extrabold text-ink") }} aria-hidden="true">
        {{ $initials }}
    </span>
@endif
