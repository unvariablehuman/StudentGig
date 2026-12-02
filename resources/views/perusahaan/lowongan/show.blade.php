{{--
    Pratinjau lowongan untuk HR (tidak ada di Figma): isi sama seperti yang dilihat mahasiswa
    (komponen <x-job-description>), ditambah ringkasan status & jumlah pelamar serta aksi.
--}}
@extends('layouts.dashboard', ['role' => 'perusahaan', 'active' => 'lowongan'])

@section('title', $job->title)

@php
    $posted = str_replace(' yang lalu', ' lalu', $job->created_at->diffForHumans());
    $pelamarUrl = Route::has('perusahaan.pelamar.index') ? route('perusahaan.pelamar.index', ['lowongan' => $job->id]) : null;
@endphp

@section('content')
    <div class="flex flex-col gap-6">
        <nav aria-label="Breadcrumb" class="flex min-w-0 items-center gap-2 text-14">
            <a href="{{ route('perusahaan.lowongan.index') }}" class="inline-flex shrink-0 items-center gap-1.5 rounded-8 py-3 font-bold text-dark hover:text-ink focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-dark">
                <x-icon name="arrow-left" class="h-2.5 w-3 shrink-0" />
                Kelola lowongan
            </a>
            <span class="text-muted" aria-hidden="true">/</span>
            <span class="truncate text-muted" aria-current="page">{{ $job->title }}</span>
        </nav>

        <x-flash />

        <section class="flex flex-col gap-5 rounded-24 bg-white p-6 md:p-8">
            <div class="flex flex-col gap-1">
                <h1 class="text-24 font-extrabold text-ink md:text-30">{{ $job->title }}</h1>
                <p class="text-15 text-muted">{{ $job->location }} · {{ \App\Models\JobPosting::CATEGORIES[$job->category] ?? '' }}</p>
            </div>
            <div class="flex flex-wrap items-center gap-2">
                <x-job-status :status="$job->status" />
                <x-badge>{{ $job->typeLabel() }}</x-badge>
                <x-badge>{{ $job->workModeLabel() }}</x-badge>
                <span class="ml-1 text-13 text-muted">Diposting {{ $posted }}</span>
            </div>
        </section>

        <div class="grid grid-cols-1 items-start gap-6 xl:grid-cols-[minmax(0,1fr)_22rem]">
            <x-job-description :job="$job" class="order-2 xl:order-1" />

            <aside class="order-1 flex flex-col gap-4 rounded-16 border border-line bg-white p-6 xl:order-2">
                <h2 class="text-20 font-bold text-ink">Ringkasan</h2>
                <dl class="flex flex-col gap-4">
                    <div class="flex flex-col gap-0.5">
                        <dt class="text-13 text-muted">Pelamar</dt>
                        <dd class="text-24 font-extrabold text-ink">{{ $job->applications_count }}</dd>
                    </div>
                    <div class="flex flex-col gap-0.5">
                        <dt class="text-13 text-muted">Kompensasi</dt>
                        <dd class="text-15 font-semibold text-ink">{{ $job->salaryLabel() ?? 'Dibicarakan langsung' }}</dd>
                    </div>
                    @if ($job->hours_per_week)
                        <div class="flex flex-col gap-0.5">
                            <dt class="text-13 text-muted">Jam kerja</dt>
                            <dd class="text-15 font-semibold text-ink">{{ $job->hours_per_week }}</dd>
                        </div>
                    @endif
                </dl>

                <div class="mt-1 flex flex-col gap-2">
                    <x-button variant="secondary" :href="route('perusahaan.lowongan.edit', $job)" class="w-full">Ubah lowongan</x-button>
                    <form method="POST" action="{{ route('perusahaan.lowongan.toggle', $job) }}" @if ($job->isOpen()) data-confirm="Tutup lowongan {{ $job->title }}? Lowongan tidak tampil lagi di Cari Lowongan." @endif>
                        @csrf
                        @method('PATCH')
                        <x-button type="submit" variant="outline" class="w-full">{{ $job->isOpen() ? 'Tutup lowongan' : 'Buka kembali' }}</x-button>
                    </form>
                    <x-button variant="ghost" :href="$pelamarUrl ?? '#'" :disabled="! $pelamarUrl" class="w-full">Lihat pelamar</x-button>
                </div>
            </aside>
        </div>
    </div>
@endsection
