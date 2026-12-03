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
    <div class="flex flex-col gap-3">
        <x-badge tone="surface" class="self-start uppercase">{{ $company ? 'Perusahaan' : 'Mahasiswa' }}</x-badge>
        <h1 class="text-24 font-extrabold text-ink md:text-30">
            {{ $company ? 'Kenalkan perusahaanmu.' : 'Mulai langkah barumu.' }}
        </h1>
        <p class="text-15 text-muted">
            {{ $company ? 'Lengkapi informasi untuk mengakses workspace perusahaan.' : 'Isi data akun mahasiswa untuk melanjutkan.' }}
        </p>
    </div>

    <form method="POST" action="{{ route('register') }}" class="mt-6 flex flex-col gap-4 md:gap-5" novalidate>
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

        <x-button type="submit" variant="secondary" class="w-full">
            Daftar sebagai {{ $role }}
            <x-icon name="arrow-right" class="h-2.5 w-3 shrink-0" />
        </x-button>
    </form>

    <p class="mt-4 text-15 text-muted">
        Sudah punya akun?
        <a href="{{ route('login.role', $role) }}" class="rounded-8 py-3 font-bold text-dark underline-offset-2 hover:underline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-dark">Masuk sebagai {{ $role }}</a>
    </p>

    <x-button variant="ghost" :href="route('pilih-peran')" class="mt-2 -ml-6 self-start">
        <x-icon name="arrow-left" class="h-2.5 w-3 shrink-0" />
        Ganti peran
    </x-button>
@endsection
