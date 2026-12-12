@extends('layouts.dashboard', ['role' => 'mahasiswa', 'active' => 'lowongan'])

@section('title', 'Cari lowongan')

@php
    $selected = fn (string $key) => $filters[$key] ?? [];
    $hasAnyFilter = $activeFilterCount > 0 || filled($filters['q'] ?? null) || filled($filters['lokasi'] ?? null);
    $groups = [
        'tipe' => ['Tipe pekerjaan', \App\Models\JobPosting::TYPES],
        'sistem' => ['Sistem kerja', \App\Models\JobPosting::WORK_MODES],
        'bidang' => ['Bidang', \App\Models\JobPosting::CATEGORIES],
    ];
@endphp

@section('content')
    <form method="GET" action="{{ route('lowongan.index') }}" class="w-100" data-filter-form>
        <header class="card card-body border-0 rounded-5 gap-3 bg-info-subtle p-4">
            <p class="small fw-bold text-primary">PELUANG BARU, LANGKAH BARU</p>
            <h1>Cari role yang cocok dengan kamu.</h1>
            <p class="text-measure">Pekerjaan fleksibel untuk skill dan jadwal kuliahmu.</p>
        </header>

        <div class="card card-body border-0 mt-4 gap-2 p-2 flex-md-row align-items-md-center">
            <label class="d-flex min-w-0 flex-fill align-items-center gap-3 rounded-3 px-2">
                <x-icon name="search" class="text-primary" />
                <span class="visually-hidden">Kata kunci</span>
                <input
                    type="search"
                    name="q"
                    value="{{ $filters['q'] ?? '' }}"
                    placeholder="Posisi, keahlian, atau nama perusahaan"
                    class="form-control border-0 bg-transparent px-0"
                >
            </label>

            <div class="d-flex align-items-center gap-2">
                <x-dropdown
                    name="lokasi"
                    label="Lokasi"
                    block
                    :options="['' => 'Semua lokasi'] + $locations->mapWithKeys(fn ($l) => [$l => $l])->all()"
                    :selected="$filters['lokasi'] ?? ''"
                    data-autosubmit
                />

                <x-button type="submit" variant="secondary" class="flex-shrink-0">Cari lowongan</x-button>
            </div>
        </div>

        <div class="mt-4 d-flex flex-column gap-4 flex-lg-row align-items-lg-start">
            <aside id="filter-panel" class="card card-body filter-panel d-none d-lg-flex flex-grow-0 border-0 gap-2 p-4" aria-label="Filter lowongan">
                <h2 class="h5">Filter lowongan</h2>

                @foreach ($groups as $key => [$heading, $options])
                    <fieldset class="d-flex flex-column gap-1">
                        <legend class="mb-1 small fw-bold">{{ $heading }}</legend>
                        @foreach ($options as $value => $label)
                            <x-filter-checkbox :name="$key.'[]'" :value="$value" :label="$label" :checked="in_array($value, $selected($key), true)" />
                        @endforeach
                    </fieldset>
                @endforeach

                <div class="mt-2 d-flex flex-column gap-2 d-lg-none">
                    <x-button type="submit" variant="secondary" class="w-100">Terapkan filter</x-button>
                </div>

                @if ($hasAnyFilter)
                    <a href="{{ route('lowongan.index') }}" class="mt-1 align-self-start py-2 small fw-bold">
                        Hapus semua filter
                    </a>
                @endif
            </aside>

            <section class="d-flex min-w-0 flex-fill flex-column gap-3" aria-live="polite">
                <div class="d-flex flex-wrap align-items-center justify-content-between column-gap-4 row-gap-2">
                    <h2 class="h5">{{ $jobs->total() }} peluang untuk kamu</h2>

                    <div class="d-flex align-items-center gap-2">
                        <button
                            type="button"
                            class="btn btn-sm btn-outline-secondary rounded-pill d-lg-none"
                            aria-controls="filter-panel"
                            aria-expanded="false"
                            data-toggle="filter-panel"
                        >
                            Filter
                            @if ($activeFilterCount)
                                <span class="rounded-pill bg-primary px-2 small text-white">{{ $activeFilterCount }}</span>
                            @endif
                        </button>

                        <x-dropdown
                            name="urut"
                            prefix="Urutkan:"
                            align="right"
                            :options="['terbaru' => 'Terbaru', 'gaji' => 'Gaji tertinggi']"
                            :selected="$filters['urut'] ?? 'terbaru'"
                            data-autosubmit
                        />
                    </div>
                </div>

                @if ($jobs->isEmpty())
                    <div class="card card-body align-items-start gap-2 p-4">
                        <p class="fs-6 fw-bold">Belum ada lowongan yang cocok</p>
                        <p class="text-body-secondary">Coba ubah kata kunci, lokasi, atau filter yang kamu pilih.</p>
                        @if ($hasAnyFilter)
                            <x-button variant="outline" :href="route('lowongan.index')" class="mt-2">Hapus semua filter</x-button>
                        @endif
                    </div>
                @else
                    <div class="row row-cols-1 row-cols-md-2 row-cols-lg-1 row-cols-xl-2 g-3">
                        @foreach ($jobs as $job)
                            <div class="col">
                                <x-job-card
                                    compact
                                    :title="$job->title"
                                    :company="$job->company->name"
                                    :logo="$job->company->perusahaanProfile?->logoUrl()"
                                    :location="$job->location.' · '.$job->workModeLabel()"
                                    :tags="[$job->typeLabel(), $job->workModeLabel()]"
                                    :salary="$job->salaryLabel()"
                                    :posted="str_replace(' yang lalu', ' lalu', $job->created_at->diffForHumans())"
                                    :href="route('lowongan.show', $job)"
                                />
                            </div>
                        @endforeach
                    </div>

                    <x-pagination :paginator="$jobs" class="mt-2" />
                @endif
            </section>
        </div>
    </form>
@endsection
