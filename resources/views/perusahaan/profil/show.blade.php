{{-- Profil Perusahaan (HR) — acuan Figma 11:112. Isi memakai komponen <x-company-profile> (dipakai ulang di versi publik). --}}
@extends('layouts.dashboard', ['role' => 'perusahaan', 'active' => 'profil'])

@section('title', 'Profil perusahaan')

@php
    $route = fn (string $name) => Route::has($name) ? route($name) : null;
    $kelolaLowongan = $route('perusahaan.lowongan.index');
    $kelolaPelamar = $route('perusahaan.pelamar.index');
@endphp

@section('content')
    <div class="flex flex-col gap-6">
        <header class="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
            <div class="flex flex-col gap-1">
                <h1 class="text-24 font-extrabold text-ink md:text-30">Profil perusahaan</h1>
                <p class="text-15 text-muted">Profil perusahaan dan informasi kontak resmi.</p>
            </div>
            <x-button variant="secondary" :href="route('perusahaan.profil.edit')" class="w-full sm:w-auto">Edit profil</x-button>
        </header>

        <x-flash />

        <x-company-profile :company="$company" viewer="owner">
            <x-slot:aside>
                {{-- Figma: kartu aqua "Ruang untuk talenta muda." → kartu putih supaya tidak ada dua blok berwarna. --}}
                <section class="flex flex-col gap-3 rounded-16 border border-line bg-white p-6">
                    <h3 class="text-20 font-bold text-ink">Ruang untuk talenta muda.</h3>
                    <p class="text-15 text-ink">Kelola kesempatan kerja dan kenali kandidat mahasiswa yang tertarik bergabung.</p>
                    <p class="text-14 text-muted">{{ $openJobs }} lowongan sedang dibuka.</p>
                    <div class="mt-1 flex flex-col gap-2">
                        <x-button variant="secondary" :href="$kelolaLowongan ?? '#'" :disabled="! $kelolaLowongan" class="w-full">Kelola lowongan</x-button>
                        <x-button variant="outline" :href="$kelolaPelamar ?? '#'" :disabled="! $kelolaPelamar" class="w-full">Lihat pelamar</x-button>
                    </div>
                </section>
            </x-slot:aside>
        </x-company-profile>
    </div>
@endsection
