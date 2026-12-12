{{-- Profil Mahasiswa — acuan Figma 11:111. Isi profil memakai komponen <x-student-profile> (dipakai ulang oleh HR). --}}
@extends('layouts.dashboard', ['role' => 'mahasiswa', 'active' => 'profil'])

@section('title', 'Profil saya')

@section('content')
    <div class="d-flex flex-column gap-4">
        <header class="d-flex flex-column gap-3 flex-sm-row align-items-sm-center justify-content-sm-between">
            <div class="d-flex flex-column gap-1">
                <h1>Profil mahasiswa</h1>
                <p class="text-body-secondary">Cerita tentang kamu, skill, dan karya terbaikmu.</p>
            </div>
            <x-button variant="secondary" :href="route('mahasiswa.profil.edit')" class="w-100 w-sm-auto">Edit profil</x-button>
        </header>

        <x-flash />

        <x-student-profile :student="$student" viewer="self" />
    </div>
@endsection
