{{--
    Figma: Beranda (1:2). Logo besar + tombol "Masuk / Daftar" di tengah,
    dengan "Mint spotlight" (Beranda / Spotlight 51:826) yang mengikuti kursor di grid 3×4.
--}}
@extends('layouts.public')

@section('content')
    <section class="relative flex flex-1 items-center justify-center overflow-hidden px-5 py-12 md:px-8 xl:px-16" data-spotlight>
        <img
            src="{{ asset('images/mint-spotlight.svg') }}"
            alt=""
            width="900"
            height="900"
            class="pointer-events-none absolute top-0 left-0 size-225 max-w-none opacity-0 transition-[opacity,transform] duration-160 ease-out motion-reduce:transition-none"
            data-spotlight-light
        >

        <div class="relative flex w-full max-w-150 flex-col items-center gap-10">
            <x-brand-logo size="large" />

            <x-button
                variant="secondary"
                :href="Route::has('pilih-peran') ? route('pilih-peran') : route('login')"
                class="w-full max-w-84"
            >
                Masuk / Daftar
                <x-icon name="arrow-right" class="h-2.5 w-3 shrink-0" />
            </x-button>
        </div>
    </section>
@endsection

@section('footer')
    <x-footer />
@endsection
