{{--
    Lamaran saya — tidak ada di Figma. Mengikuti "Prinsip desain" & gaya tabel Lamaran terbaru di Dashboard:
    satu set kolom untuk judul & baris, tanpa scroll di dalam kartu, baris bertumpuk di HP.
--}}
@extends('layouts.dashboard', ['role' => 'mahasiswa', 'active' => 'lamaran'])

@section('title', 'Lamaran saya')

@php
    $tabLink = fn (?string $value) => route('mahasiswa.lamaran', array_filter(['status' => $value]));
    $tabList = ['' => ['Semua', $total]] + collect($tabs)->mapWithKeys(fn ($label, $key) => [$key => [$label, $counts[$key] ?? 0]])->all();
@endphp

@section('content')
    <div class="d-flex flex-column gap-4">
        <header class="d-flex flex-column gap-1">
            <h1>Lamaran saya</h1>
            <p class="text-body-secondary">Pantau status semua lamaran yang sudah kamu kirim.</p>
        </header>

        <x-flash />
        @error('lamaran')
            <p role="alert" class="rounded-3 border border-danger bg-white p-3 fw-semibold text-danger">{{ $message }}</p>
        @enderror

        {{-- Tab status --}}
        <x-filter-tabs :tabs="$tabList" :active="$status" :url="$tabLink" label="Filter status lamaran" />

        <section class="card card-body border-0 p-4" aria-label="Daftar lamaran">
            @if ($total === 0)
                <div class="d-flex flex-column align-items-start gap-3 py-3">
                    <p class="fs-6 fw-bold">Belum ada lamaran</p>
                    <p class="text-body-secondary">Cari lowongan yang cocok dengan jadwal kuliahmu, lalu kirim lamaran pertamamu.</p>
                    <x-button variant="secondary" :href="route('lowongan.index')" class="mt-1 w-100 w-sm-auto">
                        Cari lowongan
                        <x-icon name="arrow-up-right" />
                    </x-button>
                </div>
            @elseif ($applications->isEmpty())
                <div class="d-flex flex-column align-items-start gap-1 py-3">
                    <p class="fs-6 fw-bold">Belum ada lamaran berstatus {{ $tabs[$status] }}</p>
                    <p class="text-body-secondary">Lihat tab lain atau kembali ke semua lamaran.</p>
                </div>
            @else
                <div class="row gx-3 d-none d-md-flex border-bottom pb-2 small fw-bold text-body-secondary text-uppercase" aria-hidden="true">
                    <span class="col-md-5">Posisi & perusahaan</span>
                    <span class="col-md-3">Status</span>
                    <span class="col-md-2">Tanggal</span>
                    <span class="col-md-2 text-end">Aksi</span>
                </div>

                <ul class="list-unstyled list-rows">
                    @foreach ($applications as $application)
                        <li class="row gx-3 row-gap-2 align-items-center py-3">
                            <div class="col-md-5">
                                <a href="{{ route('lowongan.show', $application->jobPosting) }}" class="d-block text-truncate fs-6 fw-bold link-body-emphasis">
                                    {{ $application->jobPosting->title }}
                                </a>
                                <p class="text-truncate small text-body-secondary">{{ $application->jobPosting->company->name }}</p>
                                {{-- HP: tanggal di bawah perusahaan, supaya badge & "Batalkan" muat sebaris. --}}
                                <p class="small text-body-secondary d-md-none">Dikirim {{ $application->created_at->translatedFormat('j M Y') }}</p>
                            </div>

                            <div class="col-6 col-md-3">
                                <x-application-status :status="$application->status" side="mahasiswa" />
                            </div>
                            <p class="col-md-2 d-none d-md-block small text-nowrap text-body-secondary">
                                <span class="visually-hidden">Dikirim </span>{{ $application->created_at->translatedFormat('j M Y') }}
                            </p>
                            <div class="col-6 col-md-2 text-end">
                                @if ($application->status === 'baru')
                                    <form method="POST" action="{{ route('mahasiswa.lamaran.destroy', $application->id) }}" data-confirm="Batalkan lamaran untuk {{ $application->jobPosting->title }}? Tindakan ini tidak bisa dibatalkan.">
                                        @csrf
                                        @method('DELETE')
                                        <x-button type="submit" variant="ghost" class="px-0 text-danger">
                                            Batalkan<span class="visually-hidden"> lamaran {{ $application->jobPosting->title }}</span>
                                        </x-button>
                                    </form>
                                @else
                                    <span class="visually-hidden">Tidak ada aksi</span>
                                @endif
                            </div>
                        </li>
                    @endforeach
                </ul>

                <x-pagination :paginator="$applications" class="mt-3 border-top pt-3" />
            @endif
        </section>
    </div>
@endsection
