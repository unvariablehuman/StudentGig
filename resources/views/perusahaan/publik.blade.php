{{--
    Profil perusahaan versi publik untuk mahasiswa (tidak ada frame khusus; memakai <x-company-profile viewer="public">).
    Berisi info perusahaan, kontak langsung (WhatsApp/email), dan lowongan yang masih dibuka.
--}}
@extends('layouts.dashboard', ['role' => 'mahasiswa', 'active' => 'lowongan'])

@section('title', $company->name)

@section('content')
    <div class="d-flex flex-column gap-4">
        <nav aria-label="Breadcrumb" class="d-flex min-w-0 align-items-center gap-2 small">
            <a href="{{ route('lowongan.index') }}" class="d-inline-flex flex-shrink-0 align-items-center gap-2 py-2 fw-bold">
                <x-icon name="arrow-left" />
                Cari lowongan
            </a>
            <span class="text-body-secondary" aria-hidden="true">/</span>
            <span class="text-truncate text-body-secondary" aria-current="page">{{ $company->name }}</span>
        </nav>

        <x-company-profile :company="$company" viewer="public" heading="h1">
            <section class="card card-body gap-3 p-4">
                <h2 class="h5">Lowongan dibuka <span class="text-body-secondary">({{ $jobs->count() }})</span></h2>
                @if ($jobs->isNotEmpty())
                    <div class="row row-cols-1 row-cols-md-2 row-cols-xl-1 row-cols-xxl-2 g-3">
                        @foreach ($jobs as $job)
                            <div class="col">
                                <x-job-card
                                    compact
                                    :title="$job->title"
                                    :company="$company->name"
                                    :logo="$company->perusahaanProfile?->logoUrl()"
                                    :location="$job->location.' · '.$job->workModeLabel()"
                                    :tags="[$job->typeLabel(), $job->workModeLabel()]"
                                    :salary="$job->salaryLabel()"
                                    :posted="str_replace(' yang lalu', ' lalu', $job->created_at->diffForHumans())"
                                    :href="route('lowongan.show', $job)"
                                />
                            </div>
                        @endforeach
                    </div>
                @else
                    <p class="text-body-secondary">Belum ada lowongan yang dibuka saat ini.</p>
                @endif
            </section>
        </x-company-profile>
    </div>
@endsection
