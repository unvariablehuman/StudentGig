{{--
    Layout halaman publik / auth (navbar atas, latar soft seperti dashboard).
    Dipakai oleh: Beranda, Pilih Peran, Masuk, Cari Lowongan, Detail Lowongan.

    Section:
    - navbar  : isi <x-navbar> (wajib di tiap halaman, karena teks & aksinya beda per halaman)
    - content : isi halaman
    - footer  : opsional, hanya Beranda (<x-footer />)
--}}
@extends('layouts.base')

@section('body-class', 'bg-light')

@section('body')
    <div class="d-flex flex-column min-vh-100">
        @yield('navbar')

        <main class="d-flex flex-column flex-fill">
            @yield('content')
        </main>

        @yield('footer')
    </div>
@endsection
