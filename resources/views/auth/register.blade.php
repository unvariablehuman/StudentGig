{{--
    Daftar (laravel/ui, di-restyle). Tampilan & field dari Figma Masuk Mahasiswa (11:106) / Masuk Perusahaan (11:107),
    ditambah nama (mahasiswa) serta kata sandi + konfirmasi (wajib untuk auth).
--}}
@extends('layouts.auth', ['role' => $role])

@php
    $company = $role === 'perusahaan';
@endphp

@section('title', $company ? 'Daftar perusahaan' : 'Daftar mahasiswa')

@section('form')
    <div class="d-flex flex-column gap-3">
        <x-badge tone="surface" class="align-self-start text-uppercase">{{ $company ? 'Perusahaan' : 'Mahasiswa' }}</x-badge>
        <h1>
            {{ $company ? 'Kenalkan perusahaanmu.' : 'Mulai langkah barumu.' }}
        </h1>
        <p class="text-body-secondary">
            {{ $company ? 'Lengkapi informasi untuk mengakses workspace perusahaan.' : 'Isi data akun mahasiswa untuk melanjutkan.' }}
        </p>
    </div>

    <form method="POST" action="{{ route('register') }}" class="mt-4 d-flex flex-column gap-3" novalidate>
        @csrf
        <input type="hidden" name="role" value="{{ $role }}">

        @if ($company)
            <x-input name="name" label="Nama perusahaan" placeholder="Contoh: Kreasi Studio" autocomplete="organization" required autofocus />
            <x-input name="address" label="Alamat perusahaan" placeholder="Alamat lengkap perusahaan" autocomplete="street-address" required />
            <x-input name="industry" label="Bidang perusahaan" placeholder="Contoh: Desain & teknologi" required />
            <x-input name="nib" label="Legalitas perusahaan" placeholder="Nomor NIB / izin usaha" required />
            <x-input name="phone" type="tel" label="Nomor telepon perusahaan" placeholder="+62 812 3456 7890" autocomplete="tel" inputmode="tel" required />
            <x-input name="email" type="email" label="Email perusahaan" placeholder="hr@perusahaan.com" autocomplete="email" required />
        @else
            <x-input name="name" label="Nama lengkap" placeholder="Jane Doe" autocomplete="name" required autofocus />
            <x-input name="email" type="email" label="Email" placeholder="jane.doe@email.com" autocomplete="email" required />
            <x-input name="phone" type="tel" label="Nomor telepon" placeholder="+62 812 3456 7890" autocomplete="tel" inputmode="tel" required />
        @endif

        <x-input name="password" type="password" label="Kata sandi" placeholder="Minimal 8 karakter" autocomplete="new-password" required />
        <x-input name="password_confirmation" type="password" label="Konfirmasi kata sandi" placeholder="Ulangi kata sandi" autocomplete="new-password" required />

        <x-button type="submit" variant="secondary" class="w-100">
            Daftar sebagai {{ $role }}
            <x-icon name="arrow-right" />
        </x-button>
    </form>

    <p class="mt-3 text-body-secondary">
        Sudah punya akun?
        <a href="{{ route('login.role', $role) }}" class="py-2 fw-bold">Masuk sebagai {{ $role }}</a>
    </p>

    <x-button variant="ghost" :href="route('pilih-peran')" class="mt-2 px-0 align-self-start">
        <x-icon name="arrow-left" />
        Ganti peran
    </x-button>
@endsection
