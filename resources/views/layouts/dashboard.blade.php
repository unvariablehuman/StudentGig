{{--
    Layout dashboard (sidebar kiri 248px + header 88px, background soft).
    Dipakai oleh semua halaman di dalam akun Mahasiswa dan Perusahaan/HR.

    Cara pakai:
    @extends('layouts.dashboard', ['role' => 'mahasiswa', 'active' => 'dashboard'])
    role   : 'mahasiswa' | 'perusahaan'
    active : key menu sidebar yang aktif (lihat components/sidebar.blade.php)
--}}
@extends('layouts.base')

@section('body-class', 'bg-soft')

@section('body')
    @php
        $role = $role ?? 'mahasiswa';
        $active = $active ?? 'dashboard';
    @endphp

    <div class="min-h-screen lg:flex">
        <x-sidebar :role="$role" :active="$active" />

        <div class="flex min-w-0 flex-1 flex-col">
            <x-workspace-header :role="$role" />

            {{-- Padding: 20px mobile, 32px tablet, 40px desktop (sama dengan Figma: konten mulai x=288, sidebar 248) --}}
            <main class="flex-1 px-5 py-6 md:px-8 md:py-8 xl:px-10 xl:pb-16">
                @yield('content')
            </main>
        </div>
    </div>
@endsection
