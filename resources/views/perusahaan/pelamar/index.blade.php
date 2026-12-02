{{--
    Kelola Pelamar — acuan Figma 11:115, disederhanakan sesuai "Prinsip desain" di CLAUDE.md:
    satu daftar pelamar (tanpa panel kandidat terpilih di kanan; detailnya di Profil Pelamar),
    filter status berupa tab dengan jumlah, ubah status langsung dari tiap baris.
--}}
@extends('layouts.dashboard', ['role' => 'perusahaan', 'active' => 'pelamar'])

@section('title', 'Kelola pelamar')

@php
    $labels = \App\Models\Application::LABELS_PERUSAHAAN;
    $columns = 'xl:grid xl:grid-cols-[minmax(0,1.2fr)_minmax(0,1fr)_7rem_11rem] xl:items-center xl:gap-6';
    $keep = array_filter(['lowongan' => $filters['lowongan'] ?? null, 'q' => $filters['q'] ?? null]);
    $tabLink = fn (?string $value) => route('perusahaan.pelamar.index', $keep + array_filter(['status' => $value]));
    $tabList = ['' => ['Semua', $total]] + collect($labels)->mapWithKeys(fn ($label, $key) => [$key => [$label, $counts[$key] ?? 0]])->all();
    $hasFilter = $keep !== [] || $status;
@endphp

@section('content')
    <div class="flex flex-col gap-6">
        <header class="flex flex-col gap-1">
            <h1 class="text-24 font-extrabold text-ink md:text-30">Kenali kandidat terbaikmu.</h1>
            <p class="text-15 text-muted">Tinjau profil, jelajahi karya, lalu hubungi kandidat yang cocok.</p>
        </header>

        <x-flash />
        @error('status')
            <p role="alert" class="rounded-12 border border-danger bg-white p-4 text-15 font-semibold text-danger">{{ $message }}</p>
        @enderror
        @error('lowongan')
            <p role="alert" class="rounded-12 border border-danger bg-white p-4 text-15 font-semibold text-danger">{{ $message }}</p>
        @enderror

        {{-- Filter lowongan & cari nama --}}
        <form method="GET" action="{{ route('perusahaan.pelamar.index') }}" class="flex flex-col gap-2 rounded-16 bg-white p-2 md:flex-row md:items-center md:gap-4" data-filter-form>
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
            <label class="flex min-w-0 flex-1 items-center gap-3 rounded-12 px-3 focus-within:outline-2 focus-within:outline-dark">
                <x-icon name="search" class="size-5 shrink-0 text-dark" />
                <span class="sr-only">Cari nama kandidat</span>
                <input
                    type="search"
                    name="q"
                    value="{{ $filters['q'] ?? '' }}"
                    placeholder="Cari nama kandidat"
                    maxlength="100"
                    class="h-12 min-w-0 flex-1 bg-transparent text-16 text-ink placeholder:text-muted focus:outline-none md:text-14"
                >
            </label>
            <x-button type="submit" variant="secondary" class="w-full shrink-0 md:w-auto">Cari</x-button>
        </form>

        <x-filter-tabs :tabs="$tabList" :active="$status" :url="$tabLink" label="Filter status lamaran" />

        <section class="flex flex-col rounded-16 bg-white p-6" aria-label="Daftar pelamar">
            @if (! $hasApplicants)
                <div class="flex flex-col items-start gap-3 py-4">
                    <p class="text-16 font-bold text-ink">Belum ada pelamar</p>
                    <p class="text-15 text-muted">Pelamar akan muncul di sini setelah mahasiswa melamar lowongan perusahaanmu.</p>
                    <x-button variant="outline" :href="route('perusahaan.lowongan.index')" class="mt-1 w-full sm:w-auto">Lihat lowongan saya</x-button>
                </div>
            @elseif ($applications->isEmpty())
                <div class="flex flex-col items-start gap-1 py-4">
                    <p class="text-16 font-bold text-ink">Tidak ada pelamar yang cocok</p>
                    <p class="text-15 text-muted">Coba pilih lowongan atau status lain, atau ubah nama yang dicari.</p>
                    @if ($hasFilter)
                        <a href="{{ route('perusahaan.pelamar.index') }}" class="mt-1 inline-flex min-h-11 items-center rounded-8 text-14 font-bold text-dark hover:text-ink focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-dark">Hapus semua filter</a>
                    @endif
                </div>
            @else
                <div class="hidden border-b border-line pb-3 text-12 font-bold tracking-wide text-muted uppercase {{ $columns }}" aria-hidden="true">
                    <span>Pelamar</span>
                    <span>Lowongan</span>
                    <span>Status</span>
                    <span class="text-right">Ubah status</span>
                </div>

                <ul class="divide-y divide-line">
                    @foreach ($applications as $application)
                        @php
                            $student = $application->student;
                            $profile = $student->mahasiswaProfile;
                            $education = collect([$profile?->major, $profile?->university])->filter()->join(' · ');
                        @endphp
                        <li class="flex flex-col gap-3 py-5 first:pt-0 xl:first:pt-5 {{ $columns }}">
                            {{-- Pelamar --}}
                            <div class="flex min-w-0 items-center gap-3">
                                <x-avatar :initials="$student->initials()" :src="$profile?->photoUrl()" :alt="'Foto profil '.$student->name" />
                                <div class="min-w-0">
                                    <a href="{{ route('perusahaan.pelamar.show', $application) }}" class="block truncate rounded-8 text-16 font-bold text-ink hover:text-dark hover:underline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-dark">
                                        {{ $student->name }}<span class="sr-only">, lihat profil pelamar</span>
                                    </a>
                                    <p class="text-14 text-muted">{{ $education !== '' ? $education : 'Data pendidikan belum diisi' }}</p>
                                </div>
                            </div>

                            {{-- Lowongan & tanggal (HP: sejajar dengan teks nama) --}}
                            <div class="min-w-0 pl-14 xl:pl-0">
                                <p class="truncate text-14 font-semibold text-ink"><span class="xl:sr-only">Melamar </span>{{ $application->jobPosting->title }}</p>
                                <p class="text-13 text-muted">Dikirim {{ $application->created_at->translatedFormat('j M Y') }}</p>
                            </div>

                            <div class="flex flex-wrap items-center justify-between gap-3 xl:contents">
                                <x-application-status :status="$application->status" class="xl:justify-self-start" />

                                {{--
                                    Ubah status: langsung tersimpan saat dipilih (data-autosubmit), kecuali Diterima / Tidak lanjut
                                    yang minta konfirmasi dulu (data-confirm-values). Tanpa JS: select biasa + tombol Simpan.
                                --}}
                                <form
                                    method="POST"
                                    action="{{ route('perusahaan.pelamar.status', $application) }}"
                                    class="flex items-center gap-2 xl:justify-self-end"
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
                                    <noscript><x-button type="submit" variant="outline" class="h-11!">Simpan</x-button></noscript>
                                </form>
                            </div>
                        </li>
                    @endforeach
                </ul>

                <x-pagination :paginator="$applications" class="mt-4 border-t border-line pt-4" />
            @endif
        </section>
    </div>
@endsection
