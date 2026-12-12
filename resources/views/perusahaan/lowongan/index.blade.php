{{--
    Kelola lowongan — tidak ada di Figma. Gaya tabel sama dengan Dashboard/Lamaran saya:
    judul kolom sejajar, baris dipisah garis tipis, tanpa scroll di dalam kartu, bertumpuk di HP.
    Aksi (Lihat, Lihat pelamar, Ubah, Tutup/Buka, Hapus) ada di bawah judul supaya kolom tidak sempit.
--}}
@extends('layouts.dashboard', ['role' => 'perusahaan', 'active' => 'lowongan'])

@section('title', 'Kelola lowongan')

@php
    $tabLink = fn (?string $value) => route('perusahaan.lowongan.index', array_filter(['status' => $value]));
    $tabList = [
        '' => ['Semua', $total],
        'dibuka' => ['Dibuka', $counts['dibuka'] ?? 0],
        'ditutup' => ['Ditutup', $counts['ditutup'] ?? 0],
    ];
    $action = 'btn btn-link min-h-touch p-0 small';
@endphp

@section('content')
    <div class="d-flex flex-column gap-4">
        <header class="d-flex flex-column gap-3 flex-sm-row align-items-sm-center justify-content-sm-between">
            <div class="d-flex flex-column gap-1">
                <h1>Kelola lowongan</h1>
                <p class="text-body-secondary">Pantau dan perbarui semua lowongan perusahaanmu.</p>
            </div>
            <x-button variant="secondary" :href="route('perusahaan.lowongan.create')" class="w-100 w-sm-auto">+ Buat lowongan</x-button>
        </header>

        <x-flash />
        @error('jumlah_pelamar')
            <p role="alert" class="rounded-3 border border-danger bg-white p-3 fw-semibold text-danger">{{ $message }}</p>
        @enderror

        <x-filter-tabs :tabs="$tabList" :active="$status" :url="$tabLink" label="Filter status lowongan" />

        <section class="card card-body border-0 p-4" aria-label="Daftar lowongan">
            @if ($total === 0)
                <div class="d-flex flex-column align-items-start gap-3 py-3">
                    <p class="fs-6 fw-bold">Belum ada lowongan</p>
                    <p class="text-body-secondary">Buat lowongan pertama supaya mahasiswa bisa menemukan dan melamar ke perusahaanmu.</p>
                    <x-button variant="secondary" :href="route('perusahaan.lowongan.create')" class="mt-1 w-100 w-sm-auto">+ Buat lowongan</x-button>
                </div>
            @elseif ($jobs->isEmpty())
                <div class="d-flex flex-column align-items-start gap-1 py-3">
                    <p class="fs-6 fw-bold">Belum ada lowongan berstatus {{ \App\Models\JobPosting::STATUSES[$status] }}</p>
                    <p class="text-body-secondary">Lihat tab lain atau kembali ke semua lowongan.</p>
                </div>
            @else
                <div class="row gx-3 d-none d-md-flex border-bottom pb-2 small fw-bold text-body-secondary text-uppercase" aria-hidden="true">
                    <span class="col-md-5">Lowongan</span>
                    <span class="col-md-3">Status</span>
                    <span class="col-md-2">Pelamar</span>
                    <span class="col-md-2 text-end">Diposting</span>
                </div>

                <ul class="list-unstyled list-rows">
                    @foreach ($jobs as $job)
                        <li class="row gx-3 row-gap-2 py-3">
                            <div class="col-md-5 d-flex flex-column gap-1">
                                <a href="{{ route('perusahaan.lowongan.show', $job) }}" class="d-block text-truncate fs-6 fw-bold link-body-emphasis">
                                    {{ $job->title }}
                                </a>
                                <p class="small text-body-secondary">{{ $job->typeLabel() }} · {{ $job->workModeLabel() }} · {{ $job->location }}</p>
                                <p class="small text-body-secondary d-md-none">{{ $job->applications_count }} pelamar · diposting {{ $job->created_at->translatedFormat('j M Y') }}</p>

                                {{-- Aksi --}}
                                <div class="d-flex flex-wrap align-items-center column-gap-4">
                                    <a href="{{ route('perusahaan.lowongan.show', $job) }}" class="{{ $action }}">Lihat<span class="visually-hidden"> {{ $job->title }}</span></a>
                                    <a href="{{ route('perusahaan.pelamar.index', ['lowongan' => $job->id]) }}" class="{{ $action }}">Lihat pelamar<span class="visually-hidden"> {{ $job->title }}</span></a>
                                    <a href="{{ route('perusahaan.lowongan.edit', $job) }}" class="{{ $action }}">Ubah<span class="visually-hidden"> {{ $job->title }}</span></a>
                                    <form method="POST" action="{{ route('perusahaan.lowongan.toggle', $job) }}" @if ($job->isOpen()) data-confirm="Tutup lowongan {{ $job->title }}? Lowongan tidak tampil lagi di Cari Lowongan." @endif>
                                        @csrf
                                        @method('PATCH')
                                        <button type="submit" class="{{ $action }}">
                                            {{ $job->isOpen() ? 'Tutup' : 'Buka kembali' }}<span class="visually-hidden"> {{ $job->title }}</span>
                                        </button>
                                    </form>
                                    <form method="POST" action="{{ route('perusahaan.lowongan.destroy', $job) }}" data-confirm="Hapus lowongan {{ $job->title }}? Tindakan ini tidak bisa dibatalkan.">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="text-danger {{ $action }}">Hapus<span class="visually-hidden"> {{ $job->title }}</span></button>
                                    </form>
                                </div>
                            </div>

                            <div class="col-md-3">
                                <x-job-status :status="$job->status" />
                            </div>
                            <p class="col-md-2 d-none d-md-block">{{ $job->applications_count }}</p>
                            <p class="col-md-2 d-none d-md-block small text-end text-nowrap text-body-secondary">{{ $job->created_at->translatedFormat('j M Y') }}</p>
                        </li>
                    @endforeach
                </ul>

                <x-pagination :paginator="$jobs" class="mt-3 border-top pt-3" />
            @endif
        </section>
    </div>
@endsection
