{{--
    Kelola Pelamar — acuan Figma 11:115, disederhanakan sesuai prinsip desain proyek:
    satu daftar pelamar (tanpa panel kandidat terpilih di kanan; detailnya di Profil Pelamar),
    filter status berupa tab dengan jumlah, ubah status langsung dari tiap baris.
--}}
@extends('layouts.dashboard', ['role' => 'perusahaan', 'active' => 'pelamar'])

@section('title', 'Kelola pelamar')

@php
    $labels = \App\Models\Application::LABELS_PERUSAHAAN;
    $keep = array_filter(['lowongan' => $filters['lowongan'] ?? null, 'q' => $filters['q'] ?? null]);
    $tabLink = fn (?string $value) => route('perusahaan.pelamar.index', $keep + array_filter(['status' => $value]));
    $tabList = ['' => ['Semua', $total]] + collect($labels)->mapWithKeys(fn ($label, $key) => [$key => [$label, $counts[$key] ?? 0]])->all();
    $hasFilter = $keep !== [] || $status;
@endphp

@section('content')
    <div class="d-flex flex-column gap-4">
        <header class="d-flex flex-column gap-1">
            <h1>Kenali kandidat terbaikmu.</h1>
            <p class="text-body-secondary">Tinjau profil, jelajahi karya, lalu hubungi kandidat yang cocok.</p>
        </header>

        <x-flash />
        @error('status')
            <p role="alert" class="rounded-3 border border-danger bg-white p-3 fw-semibold text-danger">{{ $message }}</p>
        @enderror
        @error('lowongan')
            <p role="alert" class="rounded-3 border border-danger bg-white p-3 fw-semibold text-danger">{{ $message }}</p>
        @enderror

        {{-- Filter lowongan & cari nama --}}
        <form method="GET" action="{{ route('perusahaan.pelamar.index') }}" class="card card-body border-0 gap-2 p-2 flex-md-row align-items-md-center" data-filter-form>
            @if ($status)
                <input type="hidden" name="status" value="{{ $status }}">
            @endif
            <x-dropdown
                name="lowongan"
                label="Filter lowongan"
                block
                :options="['' => 'Semua lowongan'] + $jobOptions"
                :selected="$filters['lowongan'] ?? ''"
                data-autosubmit
            />
            <label class="d-flex min-w-0 flex-fill align-items-center gap-3 rounded-3 px-2">
                <x-icon name="search" class="text-primary" />
                <span class="visually-hidden">Cari nama kandidat</span>
                <input
                    type="search"
                    name="q"
                    value="{{ $filters['q'] ?? '' }}"
                    placeholder="Cari nama kandidat"
                    maxlength="100"
                    class="form-control border-0 bg-transparent px-0"
                >
            </label>
            <x-button type="submit" variant="secondary" class="w-100 flex-shrink-0 w-md-auto">Cari</x-button>
        </form>

        <x-filter-tabs :tabs="$tabList" :active="$status" :url="$tabLink" label="Filter status lamaran" />

        <section class="card card-body border-0 p-4" aria-label="Daftar pelamar">
            @if (! $hasApplicants)
                <div class="d-flex flex-column align-items-start gap-3 py-3">
                    <p class="fs-6 fw-bold">Belum ada pelamar</p>
                    <p class="text-body-secondary">Pelamar akan muncul di sini setelah mahasiswa melamar lowongan perusahaanmu.</p>
                    <x-button variant="outline" :href="route('perusahaan.lowongan.index')" class="mt-1 w-100 w-sm-auto">Lihat lowongan saya</x-button>
                </div>
            @elseif ($applications->isEmpty())
                <div class="d-flex flex-column align-items-start gap-1 py-3">
                    <p class="fs-6 fw-bold">Tidak ada pelamar yang cocok</p>
                    <p class="text-body-secondary">Coba pilih lowongan atau status lain, atau ubah nama yang dicari.</p>
                    @if ($hasFilter)
                        <a href="{{ route('perusahaan.pelamar.index') }}" class="mt-1 d-inline-flex min-h-touch align-items-center small fw-bold">Hapus semua filter</a>
                    @endif
                </div>
            @else
                <div class="row gx-3 d-none d-xl-flex border-bottom pb-2 small fw-bold text-body-secondary text-uppercase" aria-hidden="true">
                    <span class="col-xl-4">Pelamar</span>
                    <span class="col-xl-3">Lowongan</span>
                    <span class="col-xl-2">Status</span>
                    <span class="col-xl-3 text-end">Ubah status</span>
                </div>

                <ul class="list-unstyled list-rows">
                    @foreach ($applications as $application)
                        @php
                            $student = $application->student;
                            $profile = $student->mahasiswaProfile;
                            $education = collect([$profile?->major, $profile?->university])->filter()->join(' · ');
                        @endphp
                        <li class="row gx-3 row-gap-2 align-items-center py-3">
                            {{-- Pelamar --}}
                            <div class="col-xl-4 d-flex align-items-center gap-2">
                                <x-avatar :initials="$student->initials()" :src="$profile?->photoUrl()" :alt="'Foto profil '.$student->name" />
                                <div class="min-w-0">
                                    <a href="{{ route('perusahaan.pelamar.show', $application) }}" class="d-block text-truncate fs-6 fw-bold link-body-emphasis">
                                        {{ $student->name }}<span class="visually-hidden">, lihat profil pelamar</span>
                                    </a>
                                    <p class="small text-body-secondary">{{ $education !== '' ? $education : 'Data pendidikan belum diisi' }}</p>
                                </div>
                            </div>

                            {{-- Lowongan & tanggal --}}
                            <div class="col-xl-3">
                                <p class="text-truncate small fw-semibold"><span class="visually-hidden-xl">Melamar </span>{{ $application->jobPosting->title }}</p>
                                <p class="small text-body-secondary">Dikirim {{ $application->created_at->translatedFormat('j M Y') }}</p>
                            </div>

                            <div class="col-auto col-xl-2">
                                <x-application-status :status="$application->status" />
                            </div>

                            {{--
                                Ubah status: langsung tersimpan saat dipilih (data-autosubmit), kecuali Diterima / Tidak lanjut
                                yang minta konfirmasi dulu (data-confirm-values). Tanpa JS: select biasa + tombol Simpan.
                            --}}
                            <form
                                method="POST"
                                action="{{ route('perusahaan.pelamar.status', $application) }}"
                                class="col-auto col-xl-3 ms-auto d-flex align-items-center justify-content-end gap-2"
                                data-filter-form
                                data-confirm-field="status"
                                data-confirm-values="{{ json_encode($application->statusConfirmations()) }}"
                                data-confirm-reset=""
                            >
                                @csrf
                                @method('PATCH')
                                <x-dropdown
                                    name="status"
                                    :id="'status-'.$application->id"
                                    :label="'Ubah status lamaran '.$student->name"
                                    align="right"
                                    :options="['' => 'Ubah status'] + collect($labels)->except($application->status)->all()"
                                    selected=""
                                    data-autosubmit
                                />
                                <noscript><x-button type="submit" variant="outline" class="btn-sm">Simpan</x-button></noscript>
                            </form>
                        </li>
                    @endforeach
                </ul>

                <x-pagination :paginator="$applications" class="mt-3 border-top pt-3" />
            @endif
        </section>
    </div>
@endsection
