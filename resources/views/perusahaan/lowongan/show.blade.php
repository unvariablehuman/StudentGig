{{--
    Pratinjau lowongan untuk HR (tidak ada di Figma): isi sama seperti yang dilihat mahasiswa
    (komponen <x-job-description>), ditambah ringkasan status & jumlah pelamar serta aksi.
--}}
@extends('layouts.dashboard', ['role' => 'perusahaan', 'active' => 'lowongan'])

@section('title', $job->title)

@php
    $posted = str_replace(' yang lalu', ' lalu', $job->created_at->diffForHumans());
@endphp

@section('content')
    <div class="d-flex flex-column gap-4">
        <nav aria-label="Breadcrumb" class="d-flex min-w-0 align-items-center gap-2 small">
            <a href="{{ route('perusahaan.lowongan.index') }}" class="d-inline-flex flex-shrink-0 align-items-center gap-2 py-2 fw-bold">
                <x-icon name="arrow-left" />
                Kelola lowongan
            </a>
            <span class="text-body-secondary" aria-hidden="true">/</span>
            <span class="text-truncate text-body-secondary" aria-current="page">{{ $job->title }}</span>
        </nav>

        <x-flash />

        <section class="card card-body border-0 rounded-5 gap-4 p-4">
            <div class="d-flex flex-column gap-1">
                <h1>{{ $job->title }}</h1>
                <p class="text-body-secondary">{{ $job->location }} · {{ \App\Models\JobPosting::CATEGORIES[$job->category] ?? '' }}</p>
            </div>
            <div class="d-flex flex-wrap align-items-center gap-2">
                <x-job-status :status="$job->status" />
                <x-badge>{{ $job->typeLabel() }}</x-badge>
                <x-badge>{{ $job->workModeLabel() }}</x-badge>
                <span class="ms-1 small text-body-secondary">Diposting {{ $posted }}</span>
            </div>
        </section>

        <div class="row align-items-start g-4">
            <div class="col-xl-8 order-2 order-xl-1">
                <x-job-description :job="$job" />
            </div>

            <div class="col-xl-4 order-1 order-xl-2">
                <aside class="card card-body gap-3 p-4">
                    <h2 class="h5">Ringkasan</h2>
                    <dl class="d-flex flex-column gap-3">
                        <div class="d-flex flex-column gap-0">
                            <dt class="small text-body-secondary">Pelamar</dt>
                            <dd class="h2">{{ $job->applications_count }}</dd>
                        </div>
                        <div class="d-flex flex-column gap-0">
                            <dt class="small text-body-secondary">Kompensasi</dt>
                            <dd class="fw-semibold">{{ $job->salaryLabel() ?? 'Dibicarakan langsung' }}</dd>
                        </div>
                        @if ($job->hours_per_week)
                            <div class="d-flex flex-column gap-0">
                                <dt class="small text-body-secondary">Jam kerja</dt>
                                <dd class="fw-semibold">{{ $job->hours_per_week }}</dd>
                            </div>
                        @endif
                    </dl>

                    <div class="mt-1 d-flex flex-column gap-2">
                        <x-button variant="secondary" :href="route('perusahaan.lowongan.edit', $job)" class="w-100">Ubah lowongan</x-button>
                        <form method="POST" action="{{ route('perusahaan.lowongan.toggle', $job) }}" @if ($job->isOpen()) data-confirm="Tutup lowongan {{ $job->title }}? Lowongan tidak tampil lagi di Cari Lowongan." @endif>
                            @csrf
                            @method('PATCH')
                            <x-button type="submit" variant="outline" class="w-100">{{ $job->isOpen() ? 'Tutup lowongan' : 'Buka kembali' }}</x-button>
                        </form>
                        <x-button variant="ghost" :href="route('perusahaan.pelamar.index', ['lowongan' => $job->id])" class="w-100">Lihat pelamar</x-button>
                    </div>
                </aside>
            </div>
        </div>
    </div>
@endsection
