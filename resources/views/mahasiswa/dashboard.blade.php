@extends('layouts.dashboard', ['role' => 'mahasiswa', 'active' => 'dashboard'])

@section('title', 'Dashboard')

@php
    $cariLowongan = route('lowongan.index');

    $firstName = strtok(auth()->user()->name, ' ');
    $profileComplete = $profileCompleteness >= 100;
@endphp

@section('content')
    <div class="d-flex flex-column gap-4">
        <section class="d-flex flex-column gap-3 flex-sm-row align-items-sm-center justify-content-sm-between">
            <div class="d-flex flex-column gap-1">
                <h1>Halo, {{ $firstName }}!</h1>
                <p class="text-body-secondary">Siap mengambil langkah baru untuk kariermu?</p>
            </div>
            <x-button variant="secondary" :href="$cariLowongan" class="w-100 w-sm-auto">
                Cari peluang baru
                <x-icon name="arrow-up-right" />
            </x-button>
        </section>

        <section aria-label="Ringkasan lamaran" class="row row-cols-1 row-cols-sm-2 row-cols-xl-4 g-3">
            <div class="col">
                <x-stat-card
                    label="Lamaran terkirim"
                    :value="$stats['total']"
                    :note="$stats['thisWeek'] > 0 ? '+'.$stats['thisWeek'].' minggu ini' : 'Belum ada lamaran minggu ini'"
                />
            </div>
            <div class="col">
                <x-stat-card label="Dalam proses" :value="$stats['proses']" note="Ditinjau HR atau masuk shortlist" />
            </div>
            <div class="col">
                <x-stat-card label="Wawancara" :value="$stats['wawancara']" note="Siapkan cerita terbaikmu" />
            </div>
            <div class="col">
                <x-stat-card label="Diterima" :value="$stats['diterima']" :note="$stats['diterima'] > 0 ? 'Selamat, kamu diterima!' : 'Kabar baik akan muncul di sini'" />
            </div>
        </section>

        <section class="card card-body border-0 gap-4 bg-info-subtle p-4 flex-lg-row align-items-lg-center justify-content-lg-between">
            <div class="d-flex text-measure min-w-0 flex-fill flex-column gap-2">
                <h2 class="h5">Profil bagus, peluang lebih luas.</h2>
                @if ($profileComplete)
                    <p>Profilmu sudah lengkap. Perbarui portofolio agar perusahaan melihat karya terbarumu.</p>
                @else
                    <p>Profilmu sudah {{ $profileCompleteness }}% lengkap. Lengkapi supaya perusahaan lebih mengenalmu.</p>
                    <div
                        class="progress mt-2 bg-white"
                        role="progressbar"
                        aria-label="Kelengkapan profil"
                        aria-valuemin="0"
                        aria-valuemax="100"
                        aria-valuenow="{{ $profileCompleteness }}"
                    >
                        <div class="progress-bar" style="width: {{ $profileCompleteness }}%"></div>
                    </div>
                @endif
            </div>

            @if ($profileComplete)
                <x-button variant="secondary" :href="route('mahasiswa.profil')" class="w-100 flex-shrink-0 w-lg-auto">
                    Lihat profil
                </x-button>
            @else
                <x-button variant="primary" :href="route('mahasiswa.profil.edit')" class="w-100 flex-shrink-0 w-lg-auto">
                    Lengkapi profil
                </x-button>
            @endif
        </section>

        <div class="row align-items-start g-4">
            <div class="col-xl-8">
                <section class="card card-body border-0 min-w-0 p-4">
                    <div class="d-flex flex-wrap align-items-center justify-content-between column-gap-3">
                        <h2 class="h5">Lamaran terbaru</h2>
                        @if ($recentApplications->isNotEmpty())
                            <a href="{{ route('mahasiswa.lamaran') }}" class="d-inline-flex align-items-center gap-2 py-2 small fw-bold text-nowrap">
                                Lihat semua lamaran <x-icon name="arrow-right" />
                            </a>
                        @endif
                    </div>

                    @if ($recentApplications->isEmpty())
                        <div class="d-flex flex-column gap-1 py-4">
                            <p class="fs-6 fw-bold">Belum ada lamaran</p>
                            <p class="text-body-secondary">Lamaran yang kamu kirim akan muncul di sini.</p>
                        </div>
                    @else
                        <div class="row gx-3 d-none d-md-flex mt-2 border-bottom pb-2 small fw-bold text-body-secondary text-uppercase" aria-hidden="true">
                            <span class="col-md-6">Posisi & perusahaan</span>
                            <span class="col-md-3">Status</span>
                            <span class="col-md-3 text-end">Tanggal</span>
                        </div>

                        <ul class="list-unstyled list-rows">
                            @foreach ($recentApplications as $application)
                                <li class="row gx-3 row-gap-2 align-items-center py-3">
                                    <div class="col-md-6">
                                        <a href="{{ route('lowongan.show', $application->jobPosting) }}" class="d-block text-truncate fw-bold link-body-emphasis">{{ $application->jobPosting->title }}</a>
                                        <p class="text-truncate small text-body-secondary">{{ $application->jobPosting->company->name }}</p>
                                    </div>
                                    <div class="col-6 col-md-3">
                                        <x-application-status :status="$application->status" side="mahasiswa" />
                                    </div>
                                    <div class="col-6 col-md-3 text-end">
                                        <p class="small text-nowrap text-body-secondary">
                                            <span class="visually-hidden">Dikirim </span>{{ $application->created_at->translatedFormat('j M Y') }}
                                        </p>
                                    </div>
                                </li>
                            @endforeach
                        </ul>
                    @endif
                </section>
            </div>

            <div class="col-xl-4">
                <section class="card card-body border-0 gap-3 bg-warning-subtle p-4">
                    <p class="small fw-bold text-primary text-uppercase">Catatan karier</p>
                    <p class="h5">Pengalaman pertama dimulai dari keberanian.</p>
                    <p class="text-body-secondary">Portofolio kecil pun bisa bercerita besar.</p>
                    <x-button variant="outline" :href="$cariLowongan" class="mt-2 w-100">
                        Jelajahi peluang
                        <x-icon name="arrow-up-right" />
                    </x-button>
                </section>
            </div>
        </div>
    </div>
@endsection
