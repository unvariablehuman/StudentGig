{{--
    Figma: Brand / Logo (11:56).
    size: 'default' (simbol 40px, teks 24) | 'small' (footer & header mobile) | 'large' (Beranda, simbol 72px, teks 43,2→48)
--}}
@props(['size' => 'default', 'href' => null])

@php
    $tag = $href ? 'a' : 'div';
    [$wrap, $symbol, $text] = match ($size) {
        'small' => ['gap-2', 'size-8 rounded-8 text-24', 'text-16'],
        'large' => ['gap-4 md:gap-5', 'size-12 rounded-16 text-32 md:size-18 md:rounded-24 md:text-54', 'text-32 md:text-48'],
        default => ['gap-3', 'size-10 rounded-12 text-30', 'text-20 md:text-24'],
    };
@endphp

<{{ $tag }}
    @if ($href) href="{{ $href }}" @endif
    {{ $attributes->class([
        'inline-flex shrink-0 items-center rounded-16',
        $wrap,
        'focus-visible:outline-2 focus-visible:outline-offset-4 focus-visible:outline-dark' => $href,
    ]) }}
>
    <span class="flex shrink-0 items-center justify-center bg-ink font-extrabold leading-none! text-mint {{ $symbol }}" aria-hidden="true">
        {{-- Koreksi optik: huruf kecil "s" duduk di bawah titik tengah kotak teks, jadi dinaikkan 0,08em. --}}
        <span class="-translate-y-[0.08em]">s</span>
    </span>
    <span class="font-extrabold text-ink {{ $text }}">StudentGig</span>
</{{ $tag }}>
