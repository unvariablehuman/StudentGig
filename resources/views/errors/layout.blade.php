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
    <div class="container-fluid container-page d-flex flex-fill align-items-center px-3 px-md-4 px-xl-5 py-5">
        <section class="card card-body border-0 rounded-5 col-md-8 col-lg-6 flex-grow-0 mx-auto align-items-center gap-3 p-4 text-center">
            <p class="small fw-bold text-primary">KODE {{ $code }}</p>
            <h1>{{ $heading }}</h1>
            <p class="fs-6 text-body-secondary">{{ $message }}</p>

            <div class="mt-3 d-flex w-100 flex-column gap-3 w-sm-auto flex-sm-row">
                <x-button variant="secondary" :href="$homeUrl" class="w-100 w-sm-auto">{{ $homeLabel }}</x-button>
                @isset($extraAction)
                    <x-button variant="outline" :href="$extraAction[1]" class="w-100 w-sm-auto">{{ $extraAction[0] }}</x-button>
                @elseif ($showBack)
                    <x-button variant="outline" :href="$previous" class="w-100 w-sm-auto">
                        <x-icon name="arrow-left" />
                        Halaman sebelumnya
                    </x-button>
                @endisset
            </div>
        </section>
    </div>
@endsection
