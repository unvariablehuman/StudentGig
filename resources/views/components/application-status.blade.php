{{--
    Badge status lamaran.
    status : 'baru' | 'ditinjau' | 'wawancara' | 'shortlist'
    side   : 'perusahaan' (label "Baru") | 'mahasiswa' (label "Terkirim" untuk status baru)
--}}
@props(['status' => 'baru', 'side' => 'perusahaan'])

@php
    [$label, $tone] = match ($status) {
        'ditinjau' => ['Ditinjau', 'default'],
        'wawancara' => ['Wawancara', 'mint'],
        'shortlist' => ['Shortlist', 'strong'],
        default => [$side === 'mahasiswa' ? 'Terkirim' : 'Baru', 'accent'],
    };
@endphp

<x-badge :tone="$tone" {{ $attributes }}>{{ $label }}</x-badge>
