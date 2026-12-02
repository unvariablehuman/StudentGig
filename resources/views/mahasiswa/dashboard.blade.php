{{--
    Dashboard Mahasiswa — acuan Figma 11:110, dirapikan sesuai "Prinsip desain" di CLAUDE.md:
    tanpa scroll di dalam kartu, tinggi mengikuti isi, teks isi 15–16px, satu fokus per bagian.
--}}
@extends('layouts.dashboard', ['role' => 'mahasiswa', 'active' => 'dashboard'])

@section('title', 'Dashboard')

@php
    // Tujuan tombol; nonaktif sampai halamannya dibuat.
    $route = fn (string $name) => Route::has($name) ? route($name) : null;
    $cariLowongan = $route('lowongan.index');
    $lihatProfil = $route('mahasiswa.profil');
    $editProfil = $route('mahasiswa.profil.edit');
    $semuaLamaran = $route('mahasiswa.lamaran');

    $firstName = strtok(auth()->user()->name, ' ');
    $profileComplete = $profileCompleteness >= 100;

    // Kolom yang sama untuk judul kolom & baris: posisi (fleksibel) · status · tanggal.
    $columns = 'md:grid md:grid-cols-[minmax(0,1fr)_8rem_7rem] md:items-center md:gap-6';
@endphp

@section('content')
    <div class="flex flex-col gap-8">
        {{-- Sapaan --}}
        <section class="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between sm:gap-6">
            <div class="flex flex-col gap-1">
                <h1 class="text-24 font-extrabold text-ink md:text-30">Halo, {{ $firstName }}!</h1>
                <p class="text-15 text-muted">Siap mengambil langkah baru untuk kariermu?</p>
            </div>
            <x-button variant="secondary" :href="$cariLowongan ?? '#'" :disabled="! $cariLowongan" class="w-full sm:w-auto">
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
            <x-stat-card label="Dalam proses" :value="$stats['proses']" note="Ditinjau HR atau masuk shortlist" />
            <x-stat-card label="Wawancara" :value="$stats['wawancara']" note="Siapkan cerita terbaikmu" />
            <x-stat-card label="Diterima" :value="$stats['diterima']" :note="$stats['diterima'] > 0 ? 'Selamat, kamu diterima!' : 'Kabar baik akan muncul di sini'" />
        </section>

        {{-- Kelengkapan profil --}}
        <section class="flex flex-col gap-5 rounded-16 bg-aqua p-6 lg:flex-row lg:items-center lg:justify-between lg:gap-8">
            <div class="flex max-w-170 min-w-0 flex-1 flex-col gap-2">
                <h2 class="text-20 font-bold text-ink">Profil bagus, peluang lebih luas.</h2>
                @if ($profileComplete)
                    <p class="text-15 text-ink">Profilmu sudah lengkap. Perbarui portofolio agar perusahaan melihat karya terbarumu.</p>
                @else
                    <p class="text-15 text-ink">Profilmu sudah {{ $profileCompleteness }}% lengkap. Lengkapi supaya perusahaan lebih mengenalmu.</p>
                    <div
                        class="mt-2 h-2 w-full overflow-hidden rounded-full bg-white"
                        role="progressbar"
                        aria-label="Kelengkapan profil"
                        aria-valuemin="0"
                        aria-valuemax="100"
                        aria-valuenow="{{ $profileCompleteness }}"
                    >
                        <div class="h-full rounded-full bg-dark" style="width: {{ $profileCompleteness }}%"></div>
                    </div>
                @endif
            </div>

            @if ($profileComplete)
                <x-button variant="secondary" :href="$lihatProfil ?? '#'" :disabled="! $lihatProfil" class="w-full shrink-0 lg:w-auto">
                    Lihat profil
                </x-button>
            @else
                <x-button variant="primary" :href="$editProfil ?? '#'" :disabled="! $editProfil" class="w-full shrink-0 lg:w-auto">
                    Lengkapi profil
                </x-button>
            @endif
        </section>

        {{-- grid-cols-1 = minmax(0,1fr): mencegah isi yang tidak bisa turun baris melebarkan halaman di HP. --}}
        <div class="grid grid-cols-1 items-start gap-8 xl:grid-cols-[minmax(0,2fr)_minmax(0,1fr)]">
            {{-- Lamaran terbaru --}}
            <section class="flex min-w-0 flex-col rounded-16 bg-white p-6">
                <div class="flex flex-wrap items-center justify-between gap-x-4">
                    <h2 class="text-20 font-bold text-ink">Lamaran terbaru</h2>
                    @if ($recentApplications->isNotEmpty())
                        @if ($semuaLamaran)
                            <a href="{{ $semuaLamaran }}" class="inline-flex items-center gap-1.5 rounded-8 py-3 text-14 font-bold whitespace-nowrap text-dark hover:text-ink focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-dark">
                                Lihat semua lamaran <x-icon name="arrow-right" class="h-2.5 w-3 shrink-0" />
                            </a>
                        @else
                            {{-- SEMENTARA: halaman Lamaran saya belum dibuat. --}}
                            <span aria-disabled="true" title="Halaman ini belum tersedia" class="inline-flex cursor-not-allowed items-center gap-1.5 py-3 text-14 font-bold whitespace-nowrap text-muted">
                                Lihat semua lamaran <x-icon name="arrow-right" class="h-2.5 w-3 shrink-0" />
                            </span>
                        @endif
                    @endif
                </div>

                @if ($recentApplications->isEmpty())
                    <div class="flex flex-col gap-1 py-6">
                        <p class="text-16 font-bold text-ink">Belum ada lamaran</p>
                        <p class="text-15 text-muted">Lamaran yang kamu kirim akan muncul di sini.</p>
                    </div>
                @else
                    {{-- Judul kolom: hanya md ke atas, kolomnya sama dengan baris di bawah. --}}
                    <div class="mt-4 hidden border-b border-line pb-3 text-12 font-bold tracking-wide text-muted uppercase {{ $columns }}" aria-hidden="true">
                        <span>Posisi & perusahaan</span>
                        <span>Status</span>
                        <span class="text-right">Tanggal</span>
                    </div>

                    <ul class="mt-2 divide-y divide-line md:mt-0">
                        @foreach ($recentApplications as $application)
                            <li class="flex flex-col gap-3 py-4 {{ $columns }}">
                                <div class="min-w-0">
                                    <a href="{{ route('lowongan.show', $application->jobPosting) }}" class="block truncate rounded-8 text-15 font-bold text-ink hover:text-dark hover:underline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-dark md:text-16">{{ $application->jobPosting->title }}</a>
                                    <p class="truncate text-13 text-muted md:text-14">{{ $application->jobPosting->company->name }}</p>
                                </div>
                                <div class="flex items-center justify-between gap-4 md:contents">
                                    <x-application-status :status="$application->status" side="mahasiswa" class="md:justify-self-start" />
                                    <p class="text-13 whitespace-nowrap text-muted md:text-right md:text-14">
                                        <span class="sr-only">Dikirim </span>{{ $application->created_at->translatedFormat('j M Y') }}
                                    </p>
                                </div>
                            </li>
                        @endforeach
                    </ul>
                @endif
            </section>

            {{-- Catatan karier: latar cream (terang) supaya tidak ada blok gelap besar di layar. --}}
            <section class="flex flex-col gap-3 rounded-16 bg-cream p-6">
                <p class="text-12 font-bold tracking-wide text-dark uppercase">Catatan karier</p>
                <p class="text-20 font-bold text-ink md:text-24">Pengalaman pertama dimulai dari keberanian.</p>
                <p class="text-15 text-muted">Portofolio kecil pun bisa bercerita besar.</p>
                <x-button variant="outline" :href="$cariLowongan ?? '#'" :disabled="! $cariLowongan" class="mt-2 w-full">
                    Jelajahi peluang
                    <x-icon name="arrow-up-right" class="size-2.5 shrink-0" />
                </x-button>
            </section>
        </div>
    </div>
@endsection
