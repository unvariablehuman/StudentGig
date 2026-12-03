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
    <div class="flex flex-col gap-3">
        <x-badge tone="surface" class="self-start uppercase">{{ $company ? 'Perusahaan' : 'Mahasiswa' }}</x-badge>
        <h1 class="text-24 font-extrabold text-ink md:text-30">Selamat datang kembali.</h1>
        <p class="text-15 text-muted">
            {{ $company ? 'Masuk untuk mengakses workspace perusahaan.' : 'Masuk ke akun mahasiswa untuk melanjutkan.' }}
        </p>
    </div>

    <form method="POST" action="{{ route('login') }}" class="mt-6 flex flex-col gap-4 md:gap-5" novalidate>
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

        <x-button type="submit" variant="secondary" class="w-full">
            Masuk sebagai {{ $role }}
            <x-icon name="arrow-right" class="h-2.5 w-3 shrink-0" />
        </x-button>
    </form>

    <p class="mt-4 text-15 text-muted">
        Belum punya akun?
        <a href="{{ route('register.role', $role) }}" class="rounded-8 py-3 font-bold text-dark underline-offset-2 hover:underline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-dark">Daftar sebagai {{ $role }}</a>
    </p>

    <x-button variant="ghost" :href="route('pilih-peran')" class="mt-2 -ml-6 self-start">
        <x-icon name="arrow-left" class="h-2.5 w-3 shrink-0" />
        Ganti peran
    </x-button>
@endsection
