{{--
    Detail Lowongan — acuan Figma 11:109, mengikuti prinsip desain proyek.
    Satu blok gelap saja (kartu Lamar & hubungi). Kontak langsung ke perusahaan lewat wa.me / mailto
    (tidak ada chat internal). Info perusahaan singkat untuk kredibilitas.
    Urutan di HP: ringkasan → lamar & hubungi → deskripsi → perusahaan.
--}}
@extends('layouts.dashboard', ['role' => 'mahasiswa', 'active' => 'lowongan'])

@section('title', $job->title)

@php
    [$salaryAmount, $salaryPeriod] = array_pad(explode(' / ', (string) $job->salaryLabel()), 2, null);
    $compensationNote = collect([$salaryPeriod ? 'per '.$salaryPeriod : null, $job->hours_per_week])->filter()->implode(' · ');
    $posted = str_replace(' yang lalu', ' lalu', $job->created_at->diffForHumans());
@endphp

@section('content')
    <div class="d-flex flex-column gap-4">
        {{-- Breadcrumb --}}
        <nav aria-label="Breadcrumb" class="d-flex min-w-0 align-items-center gap-2 small">
            <a href="{{ route('lowongan.index') }}" class="d-inline-flex flex-shrink-0 align-items-center gap-2 py-2 fw-bold">
                <x-icon name="arrow-left" />
                Cari lowongan
            </a>
            <span class="text-body-secondary" aria-hidden="true">/</span>
            <span class="text-truncate text-body-secondary" aria-current="page">{{ $job->title }}</span>
        </nav>

        <x-flash />

        {{-- Ringkasan --}}
        <section class="card card-body border-0 rounded-5 gap-4 p-4">
            <div class="d-flex align-items-start gap-3">
                <x-company-logo :name="$job->company->name" :src="$profile?->logoUrl()" />
                <div class="d-flex min-w-0 flex-column gap-1">
                    <h1>{{ $job->title }}</h1>
                    <p class="text-body-secondary">{{ $job->company->name }} · {{ $job->location }}</p>
                </div>
            </div>
            <div class="d-flex flex-wrap align-items-center gap-2">
                <x-job-status :status="$job->status" />
                <x-badge>{{ $job->typeLabel() }}</x-badge>
                <x-badge>{{ $job->workModeLabel() }}</x-badge>
                <span class="ms-1 small text-body-secondary">Diposting {{ $posted }}</span>
            </div>
        </section>

        <div class="job-detail">
            {{-- Lamar & hubungi (satu-satunya blok gelap) --}}
            <section class="card card-body border-0 gap-3 bg-dark p-4" aria-labelledby="lamar-heading">
                <h2 id="lamar-heading" class="small fw-medium text-info">Kompensasi</h2>
                @if ($salaryAmount)
                    <div class="d-flex flex-column gap-1">
                        <p class="h2 text-white">{{ $salaryAmount }}</p>
                        @if ($compensationNote)
                            <p class="small text-info">{{ $compensationNote }}</p>
                        @endif
                    </div>
                @else
                    <p class="text-info">Kompensasi dibicarakan langsung dengan perusahaan.</p>
                @endif

                <div class="mt-2 d-flex flex-column gap-3">
                    @if ($application)
                        <div class="d-flex flex-wrap align-items-center justify-content-between gap-3 rounded-3 bg-white p-3">
                            <p class="fw-semibold">Kamu sudah melamar</p>
                            <x-application-status :status="$application->status" side="mahasiswa" />
                        </div>
                    @elseif (! $job->isOpen())
                        <p class="rounded-3 bg-white p-3 fw-semibold">Lowongan ini sudah ditutup.</p>
                    @else
                        <form method="POST" action="{{ route('lowongan.lamar', $job) }}">
                            @csrf
                            <x-button type="submit" variant="primary" class="w-100">
                                Lamar sekarang
                                <x-icon name="arrow-up-right" />
                            </x-button>
                        </form>
                        <p class="small text-info">Lengkapi skill dan portofolio di profilmu sebelum melamar.</p>
                    @endif

                    @error('lowongan')
                        <p class="small fw-semibold text-white" role="alert">{{ $message }}</p>
                    @enderror
                </div>

                <div class="mt-2 d-flex flex-column gap-3 border-top border-white border-opacity-25 pt-4">
                    <p class="fw-semibold text-white">Ingin bertanya dulu?</p>
                    @if ($contact['whatsapp'])
                        <x-button variant="outline" :href="$contact['whatsapp']" target="_blank" rel="noopener" class="w-100">
                            Hubungi via WhatsApp
                        </x-button>
                    @endif
                    <x-button variant="outline" :href="$contact['email']" class="w-100">Kirim email</x-button>
                </div>
            </section>

            {{-- Deskripsi --}}
            <x-job-description :job="$job" />

            {{-- Tentang perusahaan (kredibilitas) --}}
            <section class="card card-body border-0 gap-3 p-4" aria-labelledby="perusahaan-heading">
                <h2 id="perusahaan-heading" class="small fw-bold text-body-secondary text-uppercase">Tentang perusahaan</h2>
                <div class="d-flex align-items-center gap-3">
                    <x-company-logo :name="$job->company->name" :src="$profile?->logoUrl()" />
                    <p class="min-w-0 fs-6 fw-bold">{{ $job->company->name }}</p>
                </div>

                @if ($profile)
                    <dl class="row row-gap-2 small">
                        <dt class="col-4 text-body-secondary">Bidang</dt>
                        <dd class="col-8">{{ $profile->industry }}</dd>
                        <dt class="col-4 text-body-secondary">Alamat</dt>
                        <dd class="col-8">{{ $profile->address }}</dd>
                        <dt class="col-4 text-body-secondary">Legalitas</dt>
                        <dd class="col-8">NIB {{ $profile->nib }}</dd>
                    </dl>
                @endif

                <a href="{{ route('perusahaan.publik', $job->company) }}" class="d-inline-flex align-items-center gap-2 align-self-start py-2 small fw-bold">
                    Lihat profil perusahaan <x-icon name="arrow-right" />
                </a>
            </section>
        </div>
    </div>
@endsection
