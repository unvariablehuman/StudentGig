{{--
    Profil perusahaan versi publik untuk mahasiswa (tidak ada frame khusus; memakai <x-company-profile viewer="public">).
    Berisi info perusahaan, kontak langsung (WhatsApp/email), dan lowongan yang masih dibuka.
--}}
@extends('layouts.dashboard', ['role' => 'mahasiswa', 'active' => 'lowongan'])

@section('title', $company->name)

@section('content')
    <div class="flex flex-col gap-6">
        <nav aria-label="Breadcrumb" class="flex min-w-0 items-center gap-2 text-14">
            <a href="{{ route('lowongan.index') }}" class="inline-flex shrink-0 items-center gap-1.5 rounded-8 py-3 font-bold text-dark hover:text-ink focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-dark">
                <x-icon name="arrow-left" class="h-2.5 w-3 shrink-0" />
                Cari lowongan
            </a>
            <span class="text-muted" aria-hidden="true">/</span>
            <span class="truncate text-muted" aria-current="page">{{ $company->name }}</span>
        </nav>

        <x-company-profile :company="$company" viewer="public" heading="h1">
            <section class="flex flex-col gap-4 rounded-16 border border-line bg-white p-6">
                <h2 class="text-20 font-bold text-ink">Lowongan dibuka <span class="text-muted">({{ $jobs->count() }})</span></h2>
                @if ($jobs->isNotEmpty())
                    {{-- Kolom otomatis: 2 kolom hanya kalau tiap kartu bisa selebar minimal 18rem. --}}
                    <div class="grid grid-cols-[repeat(auto-fill,minmax(min(18rem,100%),1fr))] gap-4">
                        @foreach ($jobs as $job)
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
                        @endforeach
                    </div>
                @else
                    <p class="text-15 text-muted">Belum ada lowongan yang dibuka saat ini.</p>
                @endif
            </section>
        </x-company-profile>
    </div>
@endsection
