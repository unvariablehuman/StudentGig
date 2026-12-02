{{-- Profil Mahasiswa — acuan Figma 11:111. Isi profil memakai komponen <x-student-profile> (dipakai ulang oleh HR). --}}
@extends('layouts.dashboard', ['role' => 'mahasiswa', 'active' => 'profil'])

@section('title', 'Profil saya')

@section('content')
    <div class="flex flex-col gap-6">
        <header class="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
            <div class="flex flex-col gap-1">
                <h1 class="text-24 font-extrabold text-ink md:text-30">Profil mahasiswa</h1>
                <p class="text-15 text-muted">Cerita tentang kamu, skill, dan karya terbaikmu.</p>
            </div>
            <x-button variant="secondary" :href="route('mahasiswa.profil.edit')" class="w-full sm:w-auto">Edit profil</x-button>
        </header>

        <x-flash />

        <x-student-profile :student="$student" viewer="self" />
    </div>
@endsection
