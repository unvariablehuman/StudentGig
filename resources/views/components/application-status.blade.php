{{-- Badge status lamaran. status: 'baru' | 'ditinjau' | 'shortlist' --}}
@props(['status' => 'baru'])

@php
    [$label, $tone] = match ($status) {
        'ditinjau' => ['Ditinjau', 'default'],
        'shortlist' => ['Shortlist', 'strong'],
        default => ['Baru', 'accent'],
    };
@endphp

<x-badge :tone="$tone" {{ $attributes }}>{{ $label }}</x-badge>
