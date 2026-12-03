{{--
    Dashboard HR — acuan Figma 11:113, dirapikan sesuai "Prinsip desain" di CLAUDE.md:
    statistik dari data asli, pelamar terbaru bergaya tabel (sama dengan Dashboard mahasiswa),
    lowongan aktif singkat di samping. Perusahaan baru (belum punya lowongan) melihat dua langkah awal.
--}}
@extends('layouts.dashboard', ['role' => 'perusahaan', 'active' => 'dashboard'])

@section('title', 'Dashboard')

@php
    // Kolom yang sama untuk judul kolom & baris: pelamar (fleksibel) · status · tanggal.
    $columns = 'md:grid md:grid-cols-[minmax(0,1fr)_8rem_7rem] md:items-center md:gap-6';
    $link = 'inline-flex items-center gap-1.5 rounded-8 py-3 text-14 font-bold whitespace-nowrap text-dark hover:text-ink focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-dark';
@endphp

@section('content')
    <div class="flex flex-col gap-8">
        {{-- Sapaan --}}
        <section class="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between sm:gap-6">
            <div class="flex flex-col gap-1">
                <h1 class="text-24 font-extrabold text-ink md:text-30">Selamat datang, {{ $company->name }}.</h1>
                <p class="text-15 text-muted">Temukan potensi baru untuk tumbuh bersama tim kamu.</p>
            </div>
            @if ($hasJobs)
                <x-button variant="secondary" :href="route('perusahaan.lowongan.create')" class="w-full shrink-0 sm:w-auto">+ Buat lowongan</x-button>
            @endif
        </section>

        @if (! $hasJobs)
            {{-- Perusahaan baru: dua langkah awal --}}
            <section class="flex flex-col gap-6 rounded-16 bg-aqua p-6 md:p-8" aria-labelledby="mulai-merekrut">
                <div class="flex max-w-170 flex-col gap-2">
                    <h2 id="mulai-merekrut" class="text-20 font-bold text-ink">Mulai merekrut dalam dua langkah.</h2>
                    <p class="text-15 text-ink">Profil yang lengkap membuat mahasiswa lebih yakin sebelum melamar ke perusahaanmu.</p>
                </div>

                <ol class="grid gap-4 md:grid-cols-2">
                    <li class="flex flex-col items-start gap-2 rounded-12 bg-white p-5">
                        <span class="text-13 font-bold text-dark">Langkah 1</span>
                        <p class="text-16 font-bold text-ink">Lengkapi profil perusahaan</p>
                        <p class="text-15 text-muted">Tambahkan deskripsi, kota, dan ukuran tim supaya mahasiswa mengenal perusahaanmu.</p>
                        @if ($profileComplete)
                            <p class="mt-2 inline-flex min-h-11 items-center gap-2 text-14 font-semibold text-dark">
                                <span class="flex size-6 shrink-0 items-center justify-center rounded-full bg-dark text-white">
                                    <x-icon name="check" class="size-3.5" />
                                </span>
                                Profil sudah lengkap
                            </p>
                        @else
                            <x-button variant="outline" :href="route('perusahaan.profil.edit')" class="mt-2 w-full sm:w-auto">Lengkapi profil</x-button>
                        @endif
                    </li>
                    <li class="flex flex-col items-start gap-2 rounded-12 bg-white p-5">
                        <span class="text-13 font-bold text-dark">Langkah 2</span>
                        <p class="text-16 font-bold text-ink">Buat lowongan pertama</p>
                        <p class="text-15 text-muted">Lowongan yang dibuka langsung tampil di Cari Lowongan dan bisa dilamar mahasiswa.</p>
                        <x-button variant="secondary" :href="route('perusahaan.lowongan.create')" class="mt-2 w-full sm:w-auto">Buat lowongan pertama</x-button>
                    </li>
                </ol>
            </section>
        @else
            {{-- Ringkasan rekrutmen --}}
            <section aria-label="Ringkasan rekrutmen" class="grid gap-4 sm:grid-cols-2 xl:grid-cols-4 xl:gap-6">
                <x-stat-card label="Lowongan dibuka" :value="$stats['open']" :note="$stats['openNote']" />
                <x-stat-card
                    label="Total pelamar"
                    :value="$stats['total']"
                    :note="$stats['thisWeek'] > 0 ? '+'.$stats['thisWeek'].' minggu ini' : 'Belum ada pelamar minggu ini'"
                />
                <x-stat-card label="Pelamar baru" :value="$stats['baru']" note="Belum ditinjau" />
                <x-stat-card label="Wawancara" :value="$stats['wawancara']" note="Kandidat di tahap wawancara" />
            </section>

            <div class="grid grid-cols-1 items-start gap-8 xl:grid-cols-[minmax(0,2fr)_minmax(0,1fr)]">
                {{-- Pelamar terbaru --}}
                <section class="flex min-w-0 flex-col rounded-16 bg-white p-6" aria-labelledby="pelamar-terbaru">
                    <div class="flex flex-wrap items-center justify-between gap-x-4">
                        <h2 id="pelamar-terbaru" class="text-20 font-bold text-ink">Pelamar terbaru</h2>
                        @if ($recentApplications->isNotEmpty())
                            <a href="{{ route('perusahaan.pelamar.index') }}" class="{{ $link }}">
                                Lihat semua pelamar <x-icon name="arrow-right" class="h-2.5 w-3 shrink-0" />
                            </a>
                        @endif
                    </div>

                    @if ($recentApplications->isEmpty())
                        <div class="flex flex-col gap-1 py-6">
                            <p class="text-16 font-bold text-ink">Belum ada pelamar</p>
                            <p class="text-15 text-muted">Pelamar baru akan muncul di sini setelah mahasiswa melamar lowonganmu.</p>
                        </div>
                    @else
                        <div class="mt-4 hidden border-b border-line pb-3 text-12 font-bold tracking-wide text-muted uppercase {{ $columns }}" aria-hidden="true">
                            <span>Pelamar & lowongan</span>
                            <span>Status</span>
                            <span class="text-right">Tanggal</span>
                        </div>

                        <ul class="mt-2 divide-y divide-line md:mt-0">
                            @foreach ($recentApplications as $application)
                                @php $student = $application->student; @endphp
                                <li class="flex flex-col gap-3 py-4 {{ $columns }}">
                                    <div class="flex min-w-0 items-center gap-3">
                                        <x-avatar :initials="$student->initials()" :src="$student->mahasiswaProfile?->photoUrl()" :alt="'Foto profil '.$student->name" />
                                        <div class="min-w-0">
                                            <a href="{{ route('perusahaan.pelamar.show', $application) }}" class="block truncate rounded-8 text-15 font-bold text-ink hover:text-dark hover:underline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-dark md:text-16">{{ $student->name }}</a>
                                            <p class="truncate text-13 text-muted md:text-14">{{ $application->jobPosting->title }}</p>
                                        </div>
                                    </div>
                                    <div class="flex items-center justify-between gap-4 pl-14 md:contents">
                                        <x-application-status :status="$application->status" class="md:justify-self-start" />
                                        <p class="text-13 whitespace-nowrap text-muted md:text-right md:text-14">
                                            <span class="sr-only">Melamar </span>{{ $application->created_at->translatedFormat('j M Y') }}
                                        </p>
                                    </div>
                                </li>
                            @endforeach
                        </ul>
                    @endif
                </section>

                {{-- Lowongan aktif --}}
                <section class="flex flex-col rounded-16 bg-white p-6" aria-labelledby="lowongan-aktif">
                    <div class="flex flex-wrap items-center justify-between gap-x-4">
                        <h2 id="lowongan-aktif" class="text-20 font-bold text-ink">Lowongan aktif</h2>
                        <a href="{{ route('perusahaan.lowongan.index') }}" class="{{ $link }}">
                            Kelola lowongan <x-icon name="arrow-right" class="h-2.5 w-3 shrink-0" />
                        </a>
                    </div>

                    @if ($openJobs->isEmpty())
                        <div class="flex flex-col gap-1 py-4">
                            <p class="text-16 font-bold text-ink">Belum ada lowongan dibuka</p>
                            <p class="text-15 text-muted">Buka kembali lowongan lama atau buat lowongan baru.</p>
                        </div>
                    @else
                        <ul class="mt-2 divide-y divide-line">
                            @foreach ($openJobs as $job)
                                <li class="flex items-start justify-between gap-4 py-4 last:pb-0">
                                    <div class="min-w-0">
                                        <a href="{{ route('perusahaan.lowongan.show', $job) }}" class="block rounded-8 text-15 font-bold text-ink hover:text-dark hover:underline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-dark">{{ $job->title }}</a>
                                        <p class="text-13 text-muted">{{ $job->typeLabel() }} · {{ $job->workModeLabel() }}</p>
                                    </div>
                                    <a href="{{ route('perusahaan.pelamar.index', ['lowongan' => $job->id]) }}" class="-my-2 inline-flex min-h-11 shrink-0 items-center rounded-8 text-14 font-semibold whitespace-nowrap text-dark hover:text-ink hover:underline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-dark">
                                        {{ $job->applications_count }} pelamar<span class="sr-only"> untuk {{ $job->title }}</span>
                                    </a>
                                </li>
                            @endforeach
                        </ul>
                        @if ($moreOpenJobs > 0)
                            <p class="mt-4 border-t border-line pt-4 text-14 text-muted">+{{ $moreOpenJobs }} lowongan lain di Kelola lowongan</p>
                        @endif
                    @endif
                </section>
            </div>
        @endif
    </div>
@endsection
