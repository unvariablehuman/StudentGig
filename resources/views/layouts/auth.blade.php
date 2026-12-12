{{--
    Layout halaman Masuk & Daftar (Figma: Masuk Mahasiswa 11:106, Masuk Perusahaan 11:107).
    Panel selamat datang di kiri (hanya lg+), form di kanan.

    Cara pakai: @extends('layouts.auth', ['role' => $role]) lalu isi @section('form').
--}}
@extends('layouts.public')

@section('navbar')
    <x-navbar identity="Mulai perjalananmu" :home="route('beranda')">
        <x-button variant="ghost" :href="route('beranda')" class="justify-content-start justify-content-md-center">
            <x-icon name="arrow-left" />
            Halaman awal
        </x-button>
    </x-navbar>
@endsection

@section('content')
    <div class="container-fluid container-page px-3 px-md-4 px-xl-5 py-4 py-md-5">
        <div class="row justify-content-center justify-content-lg-start gx-4 gx-lg-5">
            <div class="col-lg-6 d-none d-lg-block">
                <x-welcome-panel :role="$role" class="h-100" />
            </div>

            <section class="col-sm-10 col-md-8 col-lg-6 col-xl-5 d-flex flex-column justify-content-center py-3">
                @yield('form')
            </section>
        </div>
    </div>
@endsection
