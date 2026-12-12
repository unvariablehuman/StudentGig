{{--
    Layout dashboard (sidebar kiri 248px + header 88px, background soft).
    Dipakai oleh semua halaman di dalam akun Mahasiswa dan Perusahaan/HR.

    Cara pakai:
    @extends('layouts.dashboard', ['role' => 'mahasiswa', 'active' => 'dashboard'])
    role   : 'mahasiswa' | 'perusahaan'
    active : key menu sidebar yang aktif (lihat components/sidebar.blade.php)
--}}
@extends('layouts.base')

@section('body-class', 'bg-light')

@section('body')
    @php
        $role = $role ?? 'mahasiswa';
        $active = $active ?? 'dashboard';
    @endphp

    <div class="d-lg-flex min-vh-100">
        <x-sidebar :role="$role" :active="$active" />

        <div class="d-flex flex-column flex-fill min-w-0">
            <x-workspace-header :role="$role" />

            <main class="flex-fill px-3 px-md-4 px-xl-5 py-4 pb-xl-5">
                @yield('content')
            </main>
        </div>
    </div>
@endsection
