{{--
    Kelola lowongan — tidak ada di Figma. Gaya tabel sama dengan Dashboard/Lamaran saya:
    judul kolom sejajar, baris dipisah garis tipis, tanpa scroll di dalam kartu, bertumpuk di HP.
    Aksi (Lihat, Lihat pelamar, Ubah, Tutup/Buka, Hapus) ada di bawah judul supaya kolom tidak sempit.
--}}
@extends('layouts.dashboard', ['role' => 'perusahaan', 'active' => 'lowongan'])

@section('title', 'Kelola lowongan')

@php
    $columns = 'md:grid md:grid-cols-[minmax(0,1fr)_7rem_6rem_7rem] md:items-start md:gap-6';
    $tabLink = fn (?string $value) => route('perusahaan.lowongan.index', array_filter(['status' => $value]));
    $tabList = [
        '' => ['Semua', $total],
        'dibuka' => ['Dibuka', $counts['dibuka'] ?? 0],
        'ditutup' => ['Ditutup', $counts['ditutup'] ?? 0],
    ];
    $action = 'inline-flex min-h-11 items-center rounded-8 text-14 font-bold focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-dark';
@endphp

@section('content')
    <div class="flex flex-col gap-6">
        <header class="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
            <div class="flex flex-col gap-1">
                <h1 class="text-24 font-extrabold text-ink md:text-30">Kelola lowongan</h1>
                <p class="text-15 text-muted">Pantau dan perbarui semua lowongan perusahaanmu.</p>
            </div>
            <x-button variant="secondary" :href="route('perusahaan.lowongan.create')" class="w-full sm:w-auto">+ Buat lowongan</x-button>
        </header>

        <x-flash />
        @error('jumlah_pelamar')
            <p role="alert" class="rounded-12 border border-danger bg-white p-4 text-15 font-semibold text-danger">{{ $message }}</p>
        @enderror

        <x-filter-tabs :tabs="$tabList" :active="$status" :url="$tabLink" label="Filter status lowongan" />

        <section class="flex flex-col rounded-16 bg-white p-6" aria-label="Daftar lowongan">
            @if ($total === 0)
                <div class="flex flex-col items-start gap-3 py-4">
                    <p class="text-16 font-bold text-ink">Belum ada lowongan</p>
                    <p class="text-15 text-muted">Buat lowongan pertama supaya mahasiswa bisa menemukan dan melamar ke perusahaanmu.</p>
                    <x-button variant="secondary" :href="route('perusahaan.lowongan.create')" class="mt-1 w-full sm:w-auto">+ Buat lowongan</x-button>
                </div>
            @elseif ($jobs->isEmpty())
                <div class="flex flex-col items-start gap-1 py-4">
                    <p class="text-16 font-bold text-ink">Belum ada lowongan berstatus {{ \App\Models\JobPosting::STATUSES[$status] }}</p>
                    <p class="text-15 text-muted">Lihat tab lain atau kembali ke semua lowongan.</p>
                </div>
            @else
                <div class="hidden border-b border-line pb-3 text-12 font-bold tracking-wide text-muted uppercase {{ $columns }}" aria-hidden="true">
                    <span>Lowongan</span>
                    <span>Status</span>
                    <span>Pelamar</span>
                    <span class="text-right">Diposting</span>
                </div>

                <ul class="divide-y divide-line">
                    @foreach ($jobs as $job)
                        <li class="flex flex-col gap-3 py-4 first:pt-0 md:first:pt-4 {{ $columns }}">
                            <div class="flex min-w-0 flex-col gap-1">
                                <a href="{{ route('perusahaan.lowongan.show', $job) }}" class="block truncate rounded-8 text-16 font-bold text-ink hover:text-dark hover:underline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-dark">
                                    {{ $job->title }}
                                </a>
                                <p class="text-14 text-muted">{{ $job->typeLabel() }} · {{ $job->workModeLabel() }} · {{ $job->location }}</p>
                                <p class="text-13 text-muted md:hidden">{{ $job->applications_count }} pelamar · diposting {{ $job->created_at->translatedFormat('j M Y') }}</p>

                                {{-- Aksi --}}
                                <div class="-my-1 flex flex-wrap items-center gap-x-5">
                                    <a href="{{ route('perusahaan.lowongan.show', $job) }}" class="{{ $action }} text-dark hover:text-ink">Lihat<span class="sr-only"> {{ $job->title }}</span></a>
                                    <a href="{{ route('perusahaan.pelamar.index', ['lowongan' => $job->id]) }}" class="{{ $action }} text-dark hover:text-ink">Lihat pelamar<span class="sr-only"> {{ $job->title }}</span></a>
                                    <a href="{{ route('perusahaan.lowongan.edit', $job) }}" class="{{ $action }} text-dark hover:text-ink">Ubah<span class="sr-only"> {{ $job->title }}</span></a>
                                    <form method="POST" action="{{ route('perusahaan.lowongan.toggle', $job) }}" @if ($job->isOpen()) data-confirm="Tutup lowongan {{ $job->title }}? Lowongan tidak tampil lagi di Cari Lowongan." @endif>
                                        @csrf
                                        @method('PATCH')
                                        <button type="submit" class="{{ $action }} text-dark hover:text-ink">
                                            {{ $job->isOpen() ? 'Tutup' : 'Buka kembali' }}<span class="sr-only"> {{ $job->title }}</span>
                                        </button>
                                    </form>
                                    <form method="POST" action="{{ route('perusahaan.lowongan.destroy', $job) }}" data-confirm="Hapus lowongan {{ $job->title }}? Tindakan ini tidak bisa dibatalkan.">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="{{ $action }} text-danger hover:underline">Hapus<span class="sr-only"> {{ $job->title }}</span></button>
                                    </form>
                                </div>
                            </div>

                            <div class="md:contents">
                                <x-job-status :status="$job->status" class="md:mt-0.5 md:justify-self-start" />
                                <p class="hidden pt-1 text-15 text-ink md:block">{{ $job->applications_count }}</p>
                                <p class="hidden pt-1 text-right text-14 whitespace-nowrap text-muted md:block">{{ $job->created_at->translatedFormat('j M Y') }}</p>
                            </div>
                        </li>
                    @endforeach
                </ul>

                <x-pagination :paginator="$jobs" class="mt-4 border-t border-line pt-4" />
            @endif
        </section>
    </div>
@endsection
