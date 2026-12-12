{{--
    Masuk (laravel/ui, di-restyle). Tampilan dari Figma Masuk Mahasiswa (11:106) / Masuk Perusahaan (11:107),
    isi form: email + kata sandi. Field lain dari Figma ada di halaman Daftar.
--}}
@extends('layouts.auth', ['role' => $role])

@php
    $company = $role === 'perusahaan';
@endphp

@section('title', $company ? 'Masuk perusahaan' : 'Masuk mahasiswa')

@section('form')
    <div class="d-flex flex-column gap-3">
        <x-badge tone="surface" class="align-self-start text-uppercase">{{ $company ? 'Perusahaan' : 'Mahasiswa' }}</x-badge>
        <h1>Selamat datang kembali.</h1>
        <p class="text-body-secondary">
            {{ $company ? 'Masuk untuk mengakses workspace perusahaan.' : 'Masuk ke akun mahasiswa untuk melanjutkan.' }}
        </p>
    </div>

    <form method="POST" action="{{ route('login') }}" class="mt-4 d-flex flex-column gap-3" novalidate>
        @csrf
        <input type="hidden" name="role" value="{{ $role }}">

        <x-input
            name="email"
            type="email"
            :label="$company ? 'Email perusahaan' : 'Email'"
            :placeholder="$company ? 'hr@perusahaan.com' : 'jane.doe@email.com'"
            autocomplete="email"
            required
            autofocus
        />
        <x-input name="password" type="password" label="Kata sandi" placeholder="Masukkan kata sandi" autocomplete="current-password" required />

        <x-button type="submit" variant="secondary" class="w-100">
            Masuk sebagai {{ $role }}
            <x-icon name="arrow-right" />
        </x-button>
    </form>

    <p class="mt-3 text-body-secondary">
        Belum punya akun?
        <a href="{{ route('register.role', $role) }}" class="py-2 fw-bold">Daftar sebagai {{ $role }}</a>
    </p>

    <x-button variant="ghost" :href="route('pilih-peran')" class="mt-2 px-0 align-self-start">
        <x-icon name="arrow-left" />
        Ganti peran
    </x-button>
@endsection
