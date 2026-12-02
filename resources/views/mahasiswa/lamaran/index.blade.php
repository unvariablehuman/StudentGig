{{--
    Lamaran saya — tidak ada di Figma. Mengikuti "Prinsip desain" & gaya tabel Lamaran terbaru di Dashboard:
    satu set kolom untuk judul & baris, tanpa scroll di dalam kartu, baris bertumpuk di HP.
--}}
@extends('layouts.dashboard', ['role' => 'mahasiswa', 'active' => 'lamaran'])

@section('title', 'Lamaran saya')

@php
    // Kolom: posisi & perusahaan (fleksibel) · status · tanggal · aksi.
    $columns = 'md:grid md:grid-cols-[minmax(0,1fr)_8rem_7rem_7rem] md:items-center md:gap-6';
    $tabLink = fn (?string $value) => route('mahasiswa.lamaran', array_filter(['status' => $value]));
    $tabList = ['' => ['Semua', $total]] + collect($tabs)->mapWithKeys(fn ($label, $key) => [$key => [$label, $counts[$key] ?? 0]])->all();
@endphp

@section('content')
    <div class="flex flex-col gap-6">
        <header class="flex flex-col gap-1">
            <h1 class="text-24 font-extrabold text-ink md:text-30">Lamaran saya</h1>
            <p class="text-15 text-muted">Pantau status semua lamaran yang sudah kamu kirim.</p>
        </header>

        <x-flash />
        @error('lamaran')
            <p role="alert" class="rounded-12 border border-danger bg-white p-4 text-15 font-semibold text-danger">{{ $message }}</p>
        @enderror

        {{-- Tab status --}}
        <nav aria-label="Filter status lamaran">
            <ul class="flex flex-wrap gap-2">
                @foreach ($tabList as $value => [$label, $count])
                    @php $active = ($status ?? '') === (string) $value; @endphp
                    <li>
                        <a
                            href="{{ $tabLink($value ?: null) }}"
                            @if ($active) aria-current="page" @endif
                            @class([
                                'inline-flex h-11 items-center gap-2 rounded-full border px-4 text-14 font-semibold',
                                'focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-dark',
                                'border-aqua bg-aqua text-ink' => $active,
                                'border-line bg-white text-ink hover:border-dark hover:bg-soft' => ! $active,
                            ])
                        >
                            {{ $label }}
                            <span @class(['rounded-full px-2 text-13', 'bg-white text-ink' => $active, 'bg-soft text-dark' => ! $active])>{{ $count }}</span>
                        </a>
                    </li>
                @endforeach
            </ul>
        </nav>

        <section class="flex flex-col rounded-16 bg-white p-6" aria-label="Daftar lamaran">
            @if ($total === 0)
                <div class="flex flex-col items-start gap-3 py-4">
                    <p class="text-16 font-bold text-ink">Belum ada lamaran</p>
                    <p class="text-15 text-muted">Cari lowongan yang cocok dengan jadwal kuliahmu, lalu kirim lamaran pertamamu.</p>
                    <x-button variant="secondary" :href="route('lowongan.index')" class="mt-1 w-full sm:w-auto">
                        Cari lowongan
                        <x-icon name="arrow-up-right" class="size-2.5 shrink-0" />
                    </x-button>
                </div>
            @elseif ($applications->isEmpty())
                <div class="flex flex-col items-start gap-1 py-4">
                    <p class="text-16 font-bold text-ink">Belum ada lamaran berstatus {{ $tabs[$status] }}</p>
                    <p class="text-15 text-muted">Lihat tab lain atau kembali ke semua lamaran.</p>
                </div>
            @else
                <div class="hidden border-b border-line pb-3 text-12 font-bold tracking-wide text-muted uppercase {{ $columns }}" aria-hidden="true">
                    <span>Posisi & perusahaan</span>
                    <span>Status</span>
                    <span>Tanggal</span>
                    <span class="text-right">Aksi</span>
                </div>

                <ul class="divide-y divide-line">
                    @foreach ($applications as $application)
                        <li class="flex flex-col gap-3 py-4 first:pt-0 md:first:pt-4 {{ $columns }}">
                            <div class="min-w-0">
                                <a href="{{ route('lowongan.show', $application->jobPosting) }}" class="block truncate rounded-8 text-16 font-bold text-ink hover:text-dark hover:underline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-dark">
                                    {{ $application->jobPosting->title }}
                                </a>
                                <p class="truncate text-14 text-muted">{{ $application->jobPosting->company->name }}</p>
                                {{-- HP: tanggal di bawah perusahaan, supaya badge & "Batalkan" muat sebaris. --}}
                                <p class="text-13 text-muted md:hidden">Dikirim {{ $application->created_at->translatedFormat('j M Y') }}</p>
                            </div>

                            <div class="flex items-center justify-between gap-4 md:contents">
                                <x-application-status :status="$application->status" side="mahasiswa" class="md:justify-self-start" />
                                <p class="hidden text-14 whitespace-nowrap text-muted md:block">
                                    <span class="sr-only">Dikirim </span>{{ $application->created_at->translatedFormat('j M Y') }}
                                </p>
                                <div class="md:justify-self-end">
                                    @if ($application->status === 'baru')
                                        <form method="POST" action="{{ route('mahasiswa.lamaran.destroy', $application->id) }}" data-confirm="Batalkan lamaran untuk {{ $application->jobPosting->title }}? Tindakan ini tidak bisa dibatalkan.">
                                            @csrf
                                            @method('DELETE')
                                            <x-button type="submit" variant="ghost" class="-mr-6 text-danger!">
                                                Batalkan<span class="sr-only"> lamaran {{ $application->jobPosting->title }}</span>
                                            </x-button>
                                        </form>
                                    @else
                                        <span class="sr-only">Tidak ada aksi</span>
                                    @endif
                                </div>
                            </div>
                        </li>
                    @endforeach
                </ul>

                <x-pagination :paginator="$applications" class="mt-4 border-t border-line pt-4" />
            @endif
        </section>
    </div>
@endsection
