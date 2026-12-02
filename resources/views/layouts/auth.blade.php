{{--
    Layout halaman Masuk & Daftar (Figma: Masuk Mahasiswa 11:106, Masuk Perusahaan 11:107).
    Panel selamat datang di kiri (hanya lg+), form di kanan.

    Cara pakai: @extends('layouts.auth', ['role' => $role]) lalu isi @section('form').
--}}
@extends('layouts.public')

@section('navbar')
    <x-navbar identity="Mulai perjalananmu" :home="route('beranda')">
        <x-button variant="ghost" :href="route('beranda')" class="justify-start md:justify-center">
            <x-icon name="arrow-left" class="h-2.5 w-3 shrink-0" />
            Halaman awal
        </x-button>
    </x-navbar>
@endsection

@section('content')
    <div class="mx-auto flex w-full max-w-page gap-16 px-5 py-8 md:px-8 md:py-12 xl:gap-24 xl:px-16">
        <x-welcome-panel :role="$role" class="hidden w-120 shrink-0 lg:flex xl:w-140" />

        <section class="mx-auto flex w-full max-w-120 flex-col justify-center py-4 lg:mx-0">
            @yield('form')
        </section>
    </div>
@endsection
