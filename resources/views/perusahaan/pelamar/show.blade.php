{{--
    Profil Pelamar (HR) — acuan Figma 33:435. Isi profil memakai komponen student-profile (viewer="hr",
    sama dengan Profil Mahasiswa) ditambah kartu lamaran: lowongan, tanggal, status, dan ubah status.
    Tombol hubungi via WhatsApp/email ada di kartu Kontak komponen tersebut.
--}}
@extends('layouts.dashboard', ['role' => 'perusahaan', 'active' => 'pelamar'])

@section('title', 'Profil pelamar · '.$student->name)

@php
    $labels = \App\Models\Application::LABELS_PERUSAHAAN;
    $job = $application->jobPosting;
@endphp

@section('content')
    <div class="flex flex-col gap-6">
        <nav aria-label="Breadcrumb" class="flex min-w-0 items-center gap-2 text-14">
            <a href="{{ route('perusahaan.pelamar.index', ['lowongan' => $job->id]) }}" class="inline-flex shrink-0 items-center gap-1.5 rounded-8 py-3 font-bold text-dark hover:text-ink focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-dark">
                <x-icon name="arrow-left" class="h-2.5 w-3 shrink-0" />
                Kelola pelamar
            </a>
            <span class="text-muted" aria-hidden="true">/</span>
            <span class="truncate text-muted" aria-current="page">{{ $student->name }}</span>
        </nav>

        <header class="flex flex-col gap-1">
            <h1 class="text-24 font-extrabold text-ink md:text-30">Profil pelamar</h1>
            <p class="text-15 text-muted">Kenali keahlian, pengalaman, dan karya {{ $student->name }}.</p>
        </header>

        <x-flash />

        {{-- Info lamaran + ubah status --}}
        <section class="flex flex-col gap-5 rounded-16 border border-line bg-white p-6 lg:flex-row lg:items-end lg:justify-between lg:gap-8" aria-label="Lamaran">
            <div class="flex min-w-0 flex-col gap-1">
                <p class="text-13 text-muted">Melamar untuk</p>
                <a href="{{ route('perusahaan.lowongan.show', $job) }}" class="truncate rounded-8 text-18 font-bold text-ink hover:text-dark hover:underline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-dark">{{ $job->title }}</a>
                <div class="mt-2 flex flex-wrap items-center gap-3">
                    <x-application-status :status="$application->status" />
                    <span class="text-14 text-muted">Dikirim {{ $application->created_at->translatedFormat('j M Y') }}</span>
                </div>
            </div>

            <form
                method="POST"
                action="{{ route('perusahaan.pelamar.status', $application) }}"
                class="flex flex-col gap-2 lg:w-104 lg:shrink-0"
                data-confirm-field="status"
                data-confirm-values="{{ json_encode($application->statusConfirmations()) }}"
            >
                @csrf
                @method('PATCH')
                <span class="text-14 font-semibold text-ink" aria-hidden="true">Status lamaran</span>
                <div class="flex flex-col gap-3 sm:flex-row">
                    <div class="sm:flex-1">
                        <x-dropdown name="status" label="Status lamaran" fill :options="$labels" :selected="old('status', $application->status)" />
                    </div>
                    <x-button type="submit" variant="outline" class="w-full shrink-0 sm:w-auto">Simpan status</x-button>
                </div>
                @error('status')
                    <p class="text-13 font-semibold text-danger">{{ $message }}</p>
                @enderror
            </form>
        </section>

        <x-student-profile :student="$student" viewer="hr" />
    </div>
@endsection
