{{--
    Figma: Brand / Logo (11:56).
    size: 'default' (simbol 40px, teks 24) | 'small' (footer & header mobile) | 'large' (Beranda, simbol 72px, teks 43,2→48)
--}}
@props(['size' => 'default', 'href' => null])

@php
    $tag = $href ? 'a' : 'div';
    [$wrap, $symbol, $text] = match ($size) {
        'small' => ['gap-2', 'brand-symbol brand-symbol-sm rounded', 'fs-6'],
        'large' => ['gap-3', 'brand-symbol brand-symbol-lg rounded-5', 'hero-title'],
        default => ['gap-2', 'brand-symbol rounded-3', 'fs-4'],
    };
@endphp

<{{ $tag }}
    @if ($href) href="{{ $href }}" @endif
    {{ $attributes->class([
        'navbar-brand d-inline-flex align-items-center flex-shrink-0 m-0 p-0 text-body',
        $wrap,
    ]) }}
>
    <span class="bg-dark text-info fw-extrabold {{ $symbol }}" aria-hidden="true">
        {{-- Koreksi optik: huruf kecil "s" duduk di bawah titik tengah kotak teks, jadi dinaikkan 0,08em. --}}
        <span class="brand-letter">s</span>
    </span>
    <span class="fw-extrabold {{ $text }}">StudentGig</span>
</{{ $tag }}>
