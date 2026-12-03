{{-- Figma: Pilih Peran (11:105). --}}
@extends('layouts.public')

@section('title', 'Pilih peran')

@section('navbar')
    <x-navbar identity="Mulai perjalananmu" :home="route('beranda')">
        <x-button variant="ghost" :href="route('beranda')" class="justify-start md:justify-center">
            <x-icon name="arrow-left" class="h-2.5 w-3 shrink-0" />
            Halaman awal
        </x-button>
    </x-navbar>
@endsection

@section('content')
    <div class="mx-auto w-full max-w-page px-5 pt-12 pb-16 md:px-8 md:pt-19.5 md:pb-24 xl:px-16">
        <header class="flex flex-col items-center gap-3 text-center">
            <p class="text-12 font-bold tracking-wide text-dark">MULAI PERJALANANMU</p>
            <h1 class="text-24 font-extrabold text-ink md:text-30">Satu platform, banyak kesempatan.</h1>
            <p class="text-16 text-muted">Pilih peran yang sesuai. Kita mulai dari sini.</p>
        </header>

        <div class="mx-auto mt-10 grid max-w-236 gap-4 md:mt-14 md:grid-cols-2 md:gap-6">
            <x-role-card
                role="mahasiswa"
                eyebrow="01 / Temukan peluangmu"
                title="Saya mahasiswa"
                description="Cari pengalaman, bangun portofolio, dan dapatkan penghasilan di sela jadwal kuliah."
                :tags="['Part-time', 'Freelance']"
                cta="Lanjut sebagai mahasiswa"
                :href="route('login.role', 'mahasiswa')"
            />
            <x-role-card
                role="perusahaan"
                eyebrow="02 / Rekrut talenta muda"
                title="Saya perusahaan"
                description="Temukan talenta mahasiswa yang punya skill dan semangat untuk tumbuh bersama timmu."
                :tags="['Publikasi lowongan', 'Kelola kandidat']"
                cta="Lanjut sebagai perusahaan"
                :href="route('login.role', 'perusahaan')"
            />
        </div>
    </div>
@endsection
