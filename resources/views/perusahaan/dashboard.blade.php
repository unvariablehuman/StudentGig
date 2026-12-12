{{--
    Dashboard HR — acuan Figma 11:113, dirapikan sesuai prinsip desain proyek:
    statistik dari data asli, pelamar terbaru bergaya tabel (sama dengan Dashboard mahasiswa),
    lowongan aktif singkat di samping. Perusahaan baru (belum punya lowongan) melihat dua langkah awal.
--}}
@extends('layouts.dashboard', ['role' => 'perusahaan', 'active' => 'dashboard'])

@section('title', 'Dashboard')

@php
    $link = 'd-inline-flex align-items-center gap-2 min-h-touch small fw-bold text-nowrap';
@endphp

@section('content')
    <div class="d-flex flex-column gap-4">
        {{-- Sapaan --}}
        <section class="d-flex flex-column gap-3 flex-sm-row align-items-sm-center justify-content-sm-between">
            <div class="d-flex flex-column gap-1">
                <h1>Selamat datang, {{ $company->name }}.</h1>
                <p class="text-body-secondary">Temukan potensi baru untuk tumbuh bersama tim kamu.</p>
            </div>
            @if ($hasJobs)
                <x-button variant="secondary" :href="route('perusahaan.lowongan.create')" class="w-100 flex-shrink-0 w-sm-auto">+ Buat lowongan</x-button>
            @endif
        </section>

        @if (! $hasJobs)
            {{-- Perusahaan baru: dua langkah awal --}}
            <section class="card card-body border-0 gap-4 bg-info-subtle p-4" aria-labelledby="mulai-merekrut">
                <div class="d-flex text-measure flex-column gap-2">
                    <h2 id="mulai-merekrut" class="h5">Mulai merekrut dalam dua langkah.</h2>
                    <p>Profil yang lengkap membuat mahasiswa lebih yakin sebelum melamar ke perusahaanmu.</p>
                </div>

                <ol class="list-unstyled row row-cols-1 row-cols-md-2 g-3">
                    <li class="col">
                        <div class="d-flex flex-column align-items-start gap-2 rounded-3 bg-white p-4 h-100">
                            <span class="small fw-bold text-primary">Langkah 1</span>
                            <p class="fs-6 fw-bold">Lengkapi profil perusahaan</p>
                            <p class="text-body-secondary">Tambahkan deskripsi, kota, dan ukuran tim supaya mahasiswa mengenal perusahaanmu.</p>
                            @if ($profileComplete)
                                <p class="mt-2 d-inline-flex min-h-touch align-items-center gap-2 small fw-semibold text-primary">
                                    <span class="media media-xs rounded-circle bg-primary text-white">
                                        <x-icon name="check" />
                                    </span>
                                    Profil sudah lengkap
                                </p>
                            @else
                                <x-button variant="outline" :href="route('perusahaan.profil.edit')" class="mt-2 w-100 w-sm-auto">Lengkapi profil</x-button>
                            @endif
                        </div>
                    </li>
                    <li class="col">
                        <div class="d-flex flex-column align-items-start gap-2 rounded-3 bg-white p-4 h-100">
                            <span class="small fw-bold text-primary">Langkah 2</span>
                            <p class="fs-6 fw-bold">Buat lowongan pertama</p>
                            <p class="text-body-secondary">Lowongan yang dibuka langsung tampil di Cari Lowongan dan bisa dilamar mahasiswa.</p>
                            <x-button variant="secondary" :href="route('perusahaan.lowongan.create')" class="mt-2 w-100 w-sm-auto">Buat lowongan pertama</x-button>
                        </div>
                    </li>
                </ol>
            </section>
        @else
            {{-- Ringkasan rekrutmen --}}
            <section aria-label="Ringkasan rekrutmen" class="row row-cols-1 row-cols-sm-2 row-cols-xl-4 g-3">
                <div class="col">
                    <x-stat-card label="Lowongan dibuka" :value="$stats['open']" :note="$stats['openNote']" />
                </div>
                <div class="col">
                    <x-stat-card
                        label="Total pelamar"
                        :value="$stats['total']"
                        :note="$stats['thisWeek'] > 0 ? '+'.$stats['thisWeek'].' minggu ini' : 'Belum ada pelamar minggu ini'"
                    />
                </div>
                <div class="col">
                    <x-stat-card label="Pelamar baru" :value="$stats['baru']" note="Belum ditinjau" />
                </div>
                <div class="col">
                    <x-stat-card label="Wawancara" :value="$stats['wawancara']" note="Kandidat di tahap wawancara" />
                </div>
            </section>

            <div class="row align-items-start g-4">
                {{-- Pelamar terbaru --}}
                <div class="col-xl-8">
                    <section class="card card-body border-0 min-w-0 p-4" aria-labelledby="pelamar-terbaru">
                        <div class="d-flex flex-wrap align-items-center justify-content-between column-gap-3">
                            <h2 id="pelamar-terbaru" class="h5">Pelamar terbaru</h2>
                            @if ($recentApplications->isNotEmpty())
                                <a href="{{ route('perusahaan.pelamar.index') }}" class="{{ $link }}">
                                    Lihat semua pelamar <x-icon name="arrow-right" />
                                </a>
                            @endif
                        </div>

                        @if ($recentApplications->isEmpty())
                            <div class="d-flex flex-column gap-1 py-4">
                                <p class="fs-6 fw-bold">Belum ada pelamar</p>
                                <p class="text-body-secondary">Pelamar baru akan muncul di sini setelah mahasiswa melamar lowonganmu.</p>
                            </div>
                        @else
                            <div class="row gx-3 d-none d-md-flex mt-2 border-bottom pb-2 small fw-bold text-body-secondary text-uppercase" aria-hidden="true">
                                <span class="col-md-6">Pelamar & lowongan</span>
                                <span class="col-md-3">Status</span>
                                <span class="col-md-3 text-end">Tanggal</span>
                            </div>

                            <ul class="list-unstyled list-rows">
                                @foreach ($recentApplications as $application)
                                    @php $student = $application->student; @endphp
                                    <li class="row gx-3 row-gap-2 align-items-center py-3">
                                        <div class="col-md-6 d-flex align-items-center gap-2">
                                            <x-avatar :initials="$student->initials()" :src="$student->mahasiswaProfile?->photoUrl()" :alt="'Foto profil '.$student->name" />
                                            <div class="min-w-0">
                                                <a href="{{ route('perusahaan.pelamar.show', $application) }}" class="d-block text-truncate fw-bold link-body-emphasis">{{ $student->name }}</a>
                                                <p class="text-truncate small text-body-secondary">{{ $application->jobPosting->title }}</p>
                                            </div>
                                        </div>
                                        <div class="col-6 col-md-3">
                                            <x-application-status :status="$application->status" />
                                        </div>
                                        <div class="col-6 col-md-3 text-end">
                                            <p class="small text-nowrap text-body-secondary">
                                                <span class="visually-hidden">Melamar </span>{{ $application->created_at->translatedFormat('j M Y') }}
                                            </p>
                                        </div>
                                    </li>
                                @endforeach
                            </ul>
                        @endif
                    </section>
                </div>

                {{-- Lowongan aktif --}}
                <div class="col-xl-4">
                    <section class="card card-body border-0 p-4" aria-labelledby="lowongan-aktif">
                        <div class="d-flex flex-wrap align-items-center justify-content-between column-gap-3">
                            <h2 id="lowongan-aktif" class="h5">Lowongan aktif</h2>
                            <a href="{{ route('perusahaan.lowongan.index') }}" class="{{ $link }}">
                                Kelola lowongan <x-icon name="arrow-right" />
                            </a>
                        </div>

                        @if ($openJobs->isEmpty())
                            <div class="d-flex flex-column gap-1 py-3">
                                <p class="fs-6 fw-bold">Belum ada lowongan dibuka</p>
                                <p class="text-body-secondary">Buka kembali lowongan lama atau buat lowongan baru.</p>
                            </div>
                        @else
                            <ul class="list-unstyled mt-2 list-rows">
                                @foreach ($openJobs as $job)
                                    <li class="d-flex align-items-start justify-content-between gap-3 py-3">
                                        <div class="min-w-0">
                                            <a href="{{ route('perusahaan.lowongan.show', $job) }}" class="d-block fw-bold link-body-emphasis">{{ $job->title }}</a>
                                            <p class="small text-body-secondary">{{ $job->typeLabel() }} · {{ $job->workModeLabel() }}</p>
                                        </div>
                                        <a href="{{ route('perusahaan.pelamar.index', ['lowongan' => $job->id]) }}" class="d-inline-flex min-h-touch flex-shrink-0 align-items-center small fw-semibold text-nowrap">
                                            {{ $job->applications_count }} pelamar<span class="visually-hidden"> untuk {{ $job->title }}</span>
                                        </a>
                                    </li>
                                @endforeach
                            </ul>
                            @if ($moreOpenJobs > 0)
                                <p class="mt-3 border-top pt-3 small text-body-secondary">+{{ $moreOpenJobs }} lowongan lain di Kelola lowongan</p>
                            @endif
                        @endif
                    </section>
                </div>
            </div>
        @endif
    </div>
@endsection
