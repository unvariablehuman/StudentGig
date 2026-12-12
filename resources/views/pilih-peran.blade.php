{{-- Figma: Pilih Peran (11:105). --}}
@extends('layouts.public')

@section('title', 'Pilih peran')

@section('navbar')
    <x-navbar identity="Mulai perjalananmu" :home="route('beranda')">
        <x-button variant="ghost" :href="route('beranda')" class="justify-content-start justify-content-md-center">
            <x-icon name="arrow-left" />
            Halaman awal
        </x-button>
    </x-navbar>
@endsection

@section('content')
    <div class="container-fluid container-page px-3 px-md-4 px-xl-5 py-5">
        <header class="d-flex flex-column align-items-center gap-3 text-center">
            <p class="small fw-bold text-primary">MULAI PERJALANANMU</p>
            <h1>Satu platform, banyak kesempatan.</h1>
            <p class="fs-6 text-body-secondary">Pilih peran yang sesuai. Kita mulai dari sini.</p>
        </header>

        <div class="row row-cols-1 row-cols-md-2 col-xl-10 g-4 mx-auto mt-4">
            <div class="col">
                <x-role-card
                    role="mahasiswa"
                    eyebrow="01 / Temukan peluangmu"
                    title="Saya mahasiswa"
                    description="Cari pengalaman, bangun portofolio, dan dapatkan penghasilan di sela jadwal kuliah."
                    :tags="['Part-time', 'Freelance']"
                    cta="Lanjut sebagai mahasiswa"
                    :href="route('login.role', 'mahasiswa')"
                />
            </div>
            <div class="col">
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
    </div>
@endsection
