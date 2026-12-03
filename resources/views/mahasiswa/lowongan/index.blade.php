{{--
    Figma: Cari Lowongan (11:108). Satu form GET untuk pencarian, lokasi, filter, dan urutan.
    Memakai layout dashboard (sidebar) supaya konsisten dengan halaman mahasiswa lain;
    di Figma halaman ini memakai navbar atas.
--}}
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
    <form method="GET" action="{{ route('lowongan.index') }}" class="w-full" data-filter-form>
        {{-- Header --}}
        <header class="flex flex-col gap-3 rounded-24 bg-aqua p-6 md:p-8">
            <p class="text-12 font-bold tracking-wide text-dark">PELUANG BARU, LANGKAH BARU</p>
            <h1 class="text-24 font-extrabold text-ink md:text-30">Cari role yang cocok dengan kamu.</h1>
            <p class="max-w-170 text-15 text-ink">Pekerjaan fleksibel untuk skill dan jadwal kuliahmu.</p>
        </header>

        {{-- Bar pencarian --}}
        <div class="mt-6 flex flex-col gap-2 rounded-16 bg-white p-2 md:flex-row md:items-center md:gap-4">
            <label class="flex min-w-0 flex-1 items-center gap-3 rounded-12 px-3 focus-within:outline-2 focus-within:outline-dark">
                <x-icon name="search" class="size-5 shrink-0 text-dark" />
                <span class="sr-only">Kata kunci</span>
                <input
                    type="search"
                    name="q"
                    value="{{ $filters['q'] ?? '' }}"
                    placeholder="Posisi, keahlian, atau nama perusahaan"
                    class="h-12 min-w-0 flex-1 bg-transparent text-16 text-ink placeholder:text-muted focus:outline-none md:text-14"
                >
            </label>

            <div class="flex items-center gap-2 md:gap-4">
                <x-dropdown
                    name="lokasi"
                    label="Lokasi"
                    block
                    :options="['' => 'Semua lokasi'] + $locations->mapWithKeys(fn ($l) => [$l => $l])->all()"
                    :selected="$filters['lokasi'] ?? ''"
                    data-autosubmit
                />

                <x-button type="submit" variant="secondary" class="shrink-0 md:w-46.5">Cari lowongan</x-button>
            </div>
        </div>

        <div class="mt-8 flex flex-col gap-6 lg:flex-row lg:items-start lg:gap-8">
            {{-- Filter: sidebar di desktop, panel yang dibuka tombol "Filter" di mobile/tablet --}}
            <aside id="filter-panel" class="hidden flex-col gap-2 rounded-16 bg-white p-5 lg:flex lg:w-66 lg:shrink-0" aria-label="Filter lowongan">
                <h2 class="text-18 font-bold text-ink">Filter lowongan</h2>

                @foreach ($groups as $key => [$heading, $options])
                    <fieldset class="flex flex-col gap-1 lg:gap-2">
                        <legend class="mb-1 text-13 font-bold text-ink">{{ $heading }}</legend>
                        @foreach ($options as $value => $label)
                            <x-filter-checkbox :name="$key.'[]'" :value="$value" :label="$label" :checked="in_array($value, $selected($key), true)" />
                        @endforeach
                    </fieldset>
                @endforeach

                <div class="mt-2 flex flex-col gap-2 lg:hidden">
                    <x-button type="submit" variant="secondary" class="w-full">Terapkan filter</x-button>
                </div>

                @if ($hasAnyFilter)
                    <a href="{{ route('lowongan.index') }}" class="mt-1 self-start rounded-8 py-3 text-14 font-bold text-dark hover:text-ink focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-dark">
                        Hapus semua filter
                    </a>
                @endif
            </aside>

            {{-- Hasil --}}
            <section class="flex min-w-0 flex-1 flex-col gap-4" aria-live="polite">
                <div class="flex flex-wrap items-center justify-between gap-x-6 gap-y-2">
                    <h2 class="text-18 font-bold text-ink">{{ $jobs->total() }} peluang untuk kamu</h2>

                    <div class="flex items-center gap-2">
                        <button
                            type="button"
                            class="inline-flex h-11 items-center gap-2 rounded-full border border-line bg-white px-4 text-14 font-semibold text-ink hover:border-dark hover:bg-soft focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-dark lg:hidden"
                            aria-controls="filter-panel"
                            aria-expanded="false"
                            data-toggle="filter-panel"
                        >
                            Filter
                            @if ($activeFilterCount)
                                <span class="rounded-full bg-dark px-2 text-12 text-white">{{ $activeFilterCount }}</span>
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
                    <div class="flex flex-col items-start gap-2 rounded-16 border border-line bg-white p-6">
                        <p class="text-16 font-bold text-ink">Belum ada lowongan yang cocok</p>
                        <p class="text-15 text-muted">Coba ubah kata kunci, lokasi, atau filter yang kamu pilih.</p>
                        @if ($hasAnyFilter)
                            <x-button variant="outline" :href="route('lowongan.index')" class="mt-2">Hapus semua filter</x-button>
                        @endif
                    </div>
                @else
                    {{-- 2 kolom di tablet (filter jadi panel), 1 kolom saat sidebar filter muncul di lg, 2 kolom lagi mulai xl --}}
                    <div class="grid gap-x-6 gap-y-4 md:grid-cols-2 lg:grid-cols-1 xl:grid-cols-2">
                        @foreach ($jobs as $job)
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
                        @endforeach
                    </div>

                    <x-pagination :paginator="$jobs" class="mt-2" />
                @endif
            </section>
        </div>
    </form>
@endsection
