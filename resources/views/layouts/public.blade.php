{{--
    Layout halaman publik / auth (navbar atas, latar soft seperti dashboard).
    Dipakai oleh: Beranda, Pilih Peran, Masuk, Cari Lowongan, Detail Lowongan.

    Section:
    - navbar  : isi <x-navbar> (wajib di tiap halaman, karena teks & aksinya beda per halaman)
    - content : isi halaman
    - footer  : opsional, hanya Beranda (<x-footer />)
--}}
@extends('layouts.base')

@section('body-class', 'bg-soft')

@section('body')
    <div class="flex min-h-screen flex-col">
        @yield('navbar')

        <main class="flex flex-1 flex-col">
            @yield('content')
        </main>

        @yield('footer')
    </div>
@endsection
