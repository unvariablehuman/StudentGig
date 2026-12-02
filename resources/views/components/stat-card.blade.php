{{-- Stat card (acuan Figma 11:78) — putih, border line, radius 16, padding 24. Teks sekunder 13px. --}}
@props(['label', 'value', 'note' => null])

<div {{ $attributes->class('flex flex-col gap-2 rounded-16 border border-line bg-white p-6') }}>
    <p class="text-14 font-medium text-muted">{{ $label }}</p>
    <p class="text-32 font-extrabold text-ink">{{ $value }}</p>
    @if ($note)
        <p class="text-13 font-medium text-dark">{{ $note }}</p>
    @endif
</div>
