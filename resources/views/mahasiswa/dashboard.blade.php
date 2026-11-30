{{-- Figma: Dashboard Mahasiswa (11:110). --}}
@extends('layouts.dashboard', ['role' => 'mahasiswa', 'active' => 'dashboard'])

@section('title', 'Dashboard')

@php
    // Tujuan tombol; nonaktif sampai halamannya dibuat.
    $cariLowongan = Route::has('lowongan.index') ? route('lowongan.index') : null;
    $editProfil = Route::has('mahasiswa.profil.edit') ? route('mahasiswa.profil.edit') : null;
    $firstName = strtok(auth()->user()->name, ' ');
@endphp

@section('content')
    <div class="flex flex-col gap-8">
        {{-- Sapaan --}}
        <section class="flex flex-col gap-4 sm:flex-row sm:items-start sm:justify-between sm:gap-6">
            <div class="flex flex-col gap-1">
                <h1 class="text-24 font-extrabold text-ink md:text-30">Halo, {{ $firstName }}!</h1>
                <p class="text-14 text-muted">Siap mengambil langkah baru untuk kariermu?</p>
            </div>
            <x-button variant="secondary" :href="$cariLowongan ?? '#'" :disabled="! $cariLowongan" class="w-full sm:w-57.5">
                Cari peluang baru
                <x-icon name="arrow-up-right" class="size-2.5 shrink-0" />
            </x-button>
        </section>

        {{-- Ringkasan lamaran --}}
        <section aria-label="Ringkasan lamaran" class="grid gap-4 sm:grid-cols-2 xl:grid-cols-4 xl:gap-6">
            <x-stat-card
                label="Lamaran terkirim"
                :value="$stats['total']"
                :note="$stats['thisWeek'] > 0 ? '+'.$stats['thisWeek'].' minggu ini' : 'Belum ada lamaran minggu ini'"
            />
            <x-stat-card label="Dalam proses" :value="$stats['ditinjau']" note="HR sedang meninjau profilmu" />
            <x-stat-card label="Wawancara" :value="$stats['wawancara']" note="Siapkan cerita terbaikmu" />
            <x-stat-card label="Shortlist" :value="$stats['shortlist']" note="Kamu masuk daftar pilihan" />
        </section>

        {{-- Kelengkapan profil --}}
        <section class="flex flex-col gap-6 rounded-16 bg-aqua p-6 lg:flex-row lg:items-start lg:justify-between lg:gap-8">
            <div class="flex min-w-0 flex-1 flex-col gap-2">
                <h2 class="text-20 font-bold text-ink">Profil bagus, peluang lebih luas.</h2>
                <p class="text-14 text-ink">
                    Profilmu sudah {{ $profileCompleteness }}% lengkap. Tambahkan portofolio untuk menunjukkan hasil karyamu.
                </p>
                <div
                    class="mt-1 h-2 w-full max-w-175 overflow-hidden rounded-full bg-white"
                    role="progressbar"
                    aria-label="Kelengkapan profil"
                    aria-valuemin="0"
                    aria-valuemax="100"
                    aria-valuenow="{{ $profileCompleteness }}"
                >
                    <div class="h-full rounded-full bg-dark" style="width: {{ $profileCompleteness }}%"></div>
                </div>
            </div>
            <x-button variant="secondary" :href="$editProfil ?? '#'" :disabled="! $editProfil" class="w-full lg:w-65">
                Lengkapi profil
            </x-button>
        </section>

        <div class="grid gap-8 xl:grid-cols-[2fr_1fr]">
            {{-- Lamaran terbaru --}}
            <section class="flex min-w-0 flex-col gap-3 rounded-16 bg-white p-6 xl:min-h-87.5">
                <h2 class="text-22 font-bold text-ink">Lamaran terbaru</h2>

                @if ($recentApplications->isEmpty())
                    <div class="flex flex-1 flex-col items-start justify-center gap-2 py-6">
                        <p class="text-16 font-bold text-ink">Belum ada lamaran</p>
                        <p class="text-14 text-muted">Lamaran yang kamu kirim akan muncul di sini.</p>
                    </div>
                @else
                    {{-- Judul kolom: hanya di layar md ke atas (di mobile tampil sebagai kartu). --}}
                    <div class="hidden h-7 grid-cols-[minmax(0,334fr)_144px_minmax(0,1fr)] items-center gap-4 text-10 font-bold text-muted md:grid" aria-hidden="true">
                        <span>POSISI & PERUSAHAAN</span>
                        <span>STATUS</span>
                        <span>TANGGAL</span>
                    </div>

                    <ul class="flex flex-col gap-2 md:max-h-53.5 md:overflow-y-auto">
                        @foreach ($recentApplications as $application)
                            <li class="flex flex-col gap-3 rounded-12 border border-line p-4 md:grid md:h-18 md:shrink-0 md:grid-cols-[minmax(0,334fr)_144px_minmax(0,1fr)] md:items-center md:gap-4 md:rounded-none md:border-0 md:p-0">
                                <div class="flex min-w-0 flex-col gap-1">
                                    <p class="truncate text-14 font-bold text-ink">{{ $application->jobPosting->title }}</p>
                                    <p class="truncate text-12 text-muted md:text-11">{{ $application->jobPosting->company->name }}</p>
                                </div>
                                <div class="flex items-center justify-between gap-4 md:contents">
                                    <x-application-status :status="$application->status" side="mahasiswa" class="md:justify-self-start" />
                                    <p class="text-12 text-muted md:text-11">
                                        <span class="sr-only">Dikirim </span>{{ $application->created_at->translatedFormat('j M Y') }}
                                    </p>
                                </div>
                            </li>
                        @endforeach
                    </ul>
                @endif
            </section>

            {{-- Catatan karier --}}
            <section class="flex flex-col gap-5 rounded-16 bg-ink p-6 md:p-8 xl:min-h-87.5">
                <p class="text-12 font-bold text-mint md:text-10">CATATAN KARIER</p>
                <p class="text-24 font-bold text-white md:text-30">Pengalaman pertama dimulai dari keberanian.</p>
                <p class="text-13 text-aqua">Tunjukkan apa yang bisa kamu buat. Portofolio kecil tetap bisa bercerita besar.</p>
                <x-button variant="primary" :href="$cariLowongan ?? '#'" :disabled="! $cariLowongan" class="mt-auto w-full">
                    Jelajahi peluang
                    <x-icon name="arrow-up-right" class="size-2.5 shrink-0" />
                </x-button>
            </section>
        </div>
    </div>
@endsection
