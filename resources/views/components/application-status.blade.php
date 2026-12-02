{{--
    Badge status lamaran. Label dari Application::labels().
    status : baru | ditinjau | shortlist | wawancara | diterima | tidak_lanjut
    side   : 'perusahaan' (label "Baru") | 'mahasiswa' (label "Terkirim" untuk status baru)
    Warna: baru amber/ink, ditinjau soft/dark, shortlist dark/putih, wawancara mint/ink,
    diterima aqua/ink (9,06:1), tidak lanjut line/ink (sama dengan lowongan Ditutup).
--}}
@props(['status' => 'baru', 'side' => 'perusahaan'])

@php
    $tone = match ($status) {
        'ditinjau' => 'default',
        'shortlist' => 'strong',
        'wawancara' => 'mint',
        'diterima' => 'aqua',
        'tidak_lanjut' => 'closed',
        default => 'accent',
    };
    $label = \App\Models\Application::labels($side)[$status] ?? $status;
@endphp

<x-badge :tone="$tone" {{ $attributes }}>{{ $label }}</x-badge>
