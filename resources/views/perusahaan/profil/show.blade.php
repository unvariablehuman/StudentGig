{{-- Profil Perusahaan (HR) — acuan Figma 11:112. Isi memakai komponen <x-company-profile> (dipakai ulang di versi publik). --}}
@extends('layouts.dashboard', ['role' => 'perusahaan', 'active' => 'profil'])

@section('title', 'Profil perusahaan')

@section('content')
    <div class="d-flex flex-column gap-4">
        <header class="d-flex flex-column gap-3 flex-sm-row align-items-sm-center justify-content-sm-between">
            <div class="d-flex flex-column gap-1">
                <h1>Profil perusahaan</h1>
                <p class="text-body-secondary">Profil perusahaan dan informasi kontak resmi.</p>
            </div>
            <x-button variant="secondary" :href="route('perusahaan.profil.edit')" class="w-100 w-sm-auto">Edit profil</x-button>
        </header>

        <x-flash />

        <x-company-profile :company="$company" viewer="owner">
            <x-slot:aside>
                {{-- Figma: kartu aqua "Ruang untuk talenta muda." → kartu putih supaya tidak ada dua blok berwarna. --}}
                <section class="card card-body gap-3 p-4">
                    <h3 class="h5">Ruang untuk talenta muda.</h3>
                    <p>Kelola kesempatan kerja dan kenali kandidat mahasiswa yang tertarik bergabung.</p>
                    <p class="small text-body-secondary">{{ $openJobs }} lowongan sedang dibuka.</p>
                    <div class="mt-1 d-flex flex-column gap-2">
                        <x-button variant="secondary" :href="route('perusahaan.lowongan.index')" class="w-100">Kelola lowongan</x-button>
                        <x-button variant="outline" :href="route('perusahaan.pelamar.index')" class="w-100">Lihat pelamar</x-button>
                    </div>
                </section>
            </x-slot:aside>
        </x-company-profile>
    </div>
@endsection
