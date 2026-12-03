{{--
    Kerangka halaman error (403, 404, 419, 500) bergaya StudentGig.
    Variabel dari tiap halaman: $code, $heading, $message, $safe (true = jangan sentuh session/database, untuk 500).
    Tombol utama: dashboard sesuai role kalau sudah masuk, selain itu Beranda.
--}}
@extends('layouts.public')

@php
    $user = null;
    if (! ($safe ?? false)) {
        try {
            $user = auth()->user();
        } catch (\Throwable) {
            $user = null;
        }
    }
    $homeUrl = $user ? route($user->dashboardRoute()) : url('/');
    $homeLabel = $user ? 'Kembali ke dashboard' : 'Kembali ke Beranda';
    $previous = url()->previous();
    $showBack = ($back ?? true) && $previous !== url()->current() && $previous !== $homeUrl;
@endphp

@section('title', $heading)

@section('navbar')
    <x-navbar :home="url('/')" />
@endsection

@section('content')
    <div class="mx-auto flex w-full max-w-page flex-1 items-center px-5 py-16 md:px-8 md:py-24 xl:px-16">
        <section class="mx-auto flex w-full max-w-140 flex-col items-center gap-4 rounded-24 bg-white p-8 text-center md:p-12">
            <p class="text-13 font-bold tracking-wide text-dark">KODE {{ $code }}</p>
            <h1 class="text-24 font-extrabold text-ink md:text-30">{{ $heading }}</h1>
            <p class="max-w-120 text-16 text-muted">{{ $message }}</p>

            <div class="mt-4 flex w-full flex-col gap-3 sm:w-auto sm:flex-row">
                <x-button variant="secondary" :href="$homeUrl" class="w-full sm:w-auto">{{ $homeLabel }}</x-button>
                @isset($extraAction)
                    <x-button variant="outline" :href="$extraAction[1]" class="w-full sm:w-auto">{{ $extraAction[0] }}</x-button>
                @elseif ($showBack)
                    <x-button variant="outline" :href="$previous" class="w-full sm:w-auto">
                        <x-icon name="arrow-left" class="h-2.5 w-3 shrink-0" />
                        Halaman sebelumnya
                    </x-button>
                @endisset
            </div>
        </section>
    </div>
@endsection
