{{-- Badge status lowongan. status: 'dibuka' | 'ditutup' --}}
@props(['status' => 'dibuka'])

@php
    $closed = $status === 'ditutup';
@endphp

<x-badge :tone="$closed ? 'closed' : 'default'" {{ $attributes }}>
    {{ $closed ? 'Ditutup' : 'Dibuka' }}
</x-badge>
