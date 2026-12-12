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
    <div class="d-flex flex-column gap-4">
        <nav aria-label="Breadcrumb" class="d-flex min-w-0 align-items-center gap-2 small">
            <a href="{{ route('perusahaan.pelamar.index', ['lowongan' => $job->id]) }}" class="d-inline-flex flex-shrink-0 align-items-center gap-2 py-2 fw-bold">
                <x-icon name="arrow-left" />
                Kelola pelamar
            </a>
            <span class="text-body-secondary" aria-hidden="true">/</span>
            <span class="text-truncate text-body-secondary" aria-current="page">{{ $student->name }}</span>
        </nav>

        <header class="d-flex flex-column gap-1">
            <h1>Profil pelamar</h1>
            <p class="text-body-secondary">Kenali keahlian, pengalaman, dan karya {{ $student->name }}.</p>
        </header>

        <x-flash />

        {{-- Info lamaran + ubah status --}}
        <section class="card card-body gap-4 p-4 flex-lg-row align-items-lg-end justify-content-lg-between" aria-label="Lamaran">
            <div class="d-flex min-w-0 flex-column gap-1">
                <p class="small text-body-secondary">Melamar untuk</p>
                <a href="{{ route('perusahaan.lowongan.show', $job) }}" class="text-truncate h5 link-body-emphasis">{{ $job->title }}</a>
                <div class="mt-2 d-flex flex-wrap align-items-center gap-3">
                    <x-application-status :status="$application->status" />
                    <span class="small text-body-secondary">Dikirim {{ $application->created_at->translatedFormat('j M Y') }}</span>
                </div>
            </div>

            <form
                method="POST"
                action="{{ route('perusahaan.pelamar.status', $application) }}"
                class="col-lg-5 d-flex flex-column"
                data-confirm-field="status"
                data-confirm-values="{{ json_encode($application->statusConfirmations()) }}"
            >
                @csrf
                @method('PATCH')
                <span class="form-label" aria-hidden="true">Status lamaran</span>
                <div class="d-flex flex-column gap-3 flex-sm-row">
                    <div class="flex-sm-fill">
                        <x-dropdown name="status" label="Status lamaran" fill :options="$labels" :selected="old('status', $application->status)" />
                    </div>
                    <x-button type="submit" variant="outline" class="w-100 flex-shrink-0 w-sm-auto">Simpan status</x-button>
                </div>
                @error('status')
                    <p class="invalid-feedback d-block fw-semibold">{{ $message }}</p>
                @enderror
            </form>
        </section>

        <x-student-profile :student="$student" viewer="hr" />
    </div>
@endsection
