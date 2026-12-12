{{-- Stat card (acuan Figma 11:78) — putih, border line, radius 16, padding 24. Teks sekunder 13px. --}}
@props(['label', 'value', 'note' => null])

<div {{ $attributes->class('card card-body h-100 gap-2 p-4') }}>
    <p class="fw-medium text-body-secondary">{{ $label }}</p>
    <p class="h1">{{ $value }}</p>
    @if ($note)
        <p class="small fw-medium text-primary">{{ $note }}</p>
    @endif
</div>
