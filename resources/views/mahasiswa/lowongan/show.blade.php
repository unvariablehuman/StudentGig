{{--
    Detail Lowongan — acuan Figma 11:109, mengikuti "Prinsip desain" di CLAUDE.md.
    Satu blok gelap saja (kartu Lamar & hubungi). Kontak langsung ke perusahaan lewat wa.me / mailto
    (tidak ada chat internal). Info perusahaan singkat untuk kredibilitas.
    Urutan di HP: ringkasan → lamar & hubungi → deskripsi → perusahaan.
--}}
@extends('layouts.dashboard', ['role' => 'mahasiswa', 'active' => 'lowongan'])

@section('title', $job->title)

@php
    [$salaryAmount, $salaryPeriod] = array_pad(explode(' / ', (string) $job->salaryLabel()), 2, null);
    $compensationNote = collect([$salaryPeriod ? 'per '.$salaryPeriod : null, $job->hours_per_week])->filter()->implode(' · ');
    $companyProfileUrl = Route::has('perusahaan.publik') ? route('perusahaan.publik', $job->company) : null;
    $posted = str_replace(' yang lalu', ' lalu', $job->created_at->diffForHumans());
@endphp

@section('content')
    <div class="flex flex-col gap-6">
        {{-- Breadcrumb --}}
        <nav aria-label="Breadcrumb" class="flex min-w-0 items-center gap-2 text-14">
            <a href="{{ route('lowongan.index') }}" class="inline-flex shrink-0 items-center gap-1.5 rounded-8 py-3 font-bold text-dark hover:text-ink focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-dark">
                <x-icon name="arrow-left" class="h-2.5 w-3 shrink-0" />
                Cari lowongan
            </a>
            <span class="text-muted" aria-hidden="true">/</span>
            <span class="truncate text-muted" aria-current="page">{{ $job->title }}</span>
        </nav>

        @if (session('status'))
            <div role="status" class="flex items-center gap-3 rounded-12 border border-line bg-white p-4 text-15 text-ink">
                <span class="flex size-6 shrink-0 items-center justify-center rounded-full bg-dark text-white">
                    <x-icon name="check" class="size-3.5" />
                </span>
                {{ session('status') }}
            </div>
        @endif

        {{-- Ringkasan --}}
        <section class="flex flex-col gap-5 rounded-24 bg-white p-6 md:p-8">
            <div class="flex items-start gap-4">
                <span class="flex size-12 shrink-0 items-center justify-center rounded-12 bg-aqua text-20 font-extrabold text-ink" aria-hidden="true">
                    {{ mb_strtoupper(mb_substr($job->company->name, 0, 1)) }}
                </span>
                <div class="flex min-w-0 flex-col gap-1">
                    <h1 class="text-24 font-extrabold text-ink md:text-30">{{ $job->title }}</h1>
                    <p class="text-15 text-muted">{{ $job->company->name }} · {{ $job->location }}</p>
                </div>
            </div>
            <div class="flex flex-wrap items-center gap-2">
                <x-job-status :status="$job->status" />
                <x-badge>{{ $job->typeLabel() }}</x-badge>
                <x-badge>{{ $job->workModeLabel() }}</x-badge>
                <span class="ml-1 text-13 text-muted">Diposting {{ $posted }}</span>
            </div>
        </section>

        <div class="grid grid-cols-1 items-start gap-6 xl:grid-cols-[minmax(0,1fr)_28rem] xl:grid-rows-[auto_1fr] xl:gap-8">
            {{-- Lamar & hubungi (satu-satunya blok gelap) --}}
            <section class="flex flex-col gap-4 rounded-16 bg-ink p-6 md:p-8 xl:col-start-2 xl:row-start-1" aria-labelledby="lamar-heading">
                <h2 id="lamar-heading" class="text-13 font-medium text-mint">Kompensasi</h2>
                @if ($salaryAmount)
                    <div class="flex flex-col gap-1">
                        <p class="text-24 font-extrabold text-white">{{ $salaryAmount }}</p>
                        @if ($compensationNote)
                            <p class="text-14 text-aqua">{{ $compensationNote }}</p>
                        @endif
                    </div>
                @else
                    <p class="text-15 text-aqua">Kompensasi dibicarakan langsung dengan perusahaan.</p>
                @endif

                <div class="mt-2 flex flex-col gap-3">
                    @if ($application)
                        <div class="flex flex-wrap items-center justify-between gap-3 rounded-12 bg-white p-4">
                            <p class="text-15 font-semibold text-ink">Kamu sudah melamar</p>
                            <x-application-status :status="$application->status" side="mahasiswa" />
                        </div>
                    @elseif (! $job->isOpen())
                        <p class="rounded-12 bg-white p-4 text-15 font-semibold text-ink">Lowongan ini sudah ditutup.</p>
                    @else
                        <form method="POST" action="{{ route('lowongan.lamar', $job) }}">
                            @csrf
                            <x-button type="submit" variant="primary" class="w-full">
                                Lamar sekarang
                                <x-icon name="arrow-up-right" class="size-2.5 shrink-0" />
                            </x-button>
                        </form>
                        <p class="text-13 text-aqua">Lengkapi skill dan portofolio di profilmu sebelum melamar.</p>
                    @endif

                    @error('lowongan')
                        <p class="text-14 font-semibold text-white" role="alert">{{ $message }}</p>
                    @enderror
                </div>

                <div class="mt-2 flex flex-col gap-3 border-t border-white/15 pt-5">
                    <p class="text-15 font-semibold text-white">Ingin bertanya dulu?</p>
                    @if ($contact['whatsapp'])
                        <x-button variant="outline" :href="$contact['whatsapp']" target="_blank" rel="noopener" class="w-full">
                            Hubungi via WhatsApp
                        </x-button>
                    @endif
                    <x-button variant="outline" :href="$contact['email']" class="w-full">Kirim email</x-button>
                </div>
            </section>

            {{-- Deskripsi --}}
            <article class="flex flex-col gap-6 rounded-16 bg-white p-6 md:p-8 xl:col-start-1 xl:row-span-2 xl:row-start-1">
                <section class="flex flex-col gap-3">
                    <h2 class="text-20 font-bold text-ink">Tentang pekerjaan ini</h2>
                    <p class="max-w-170 text-16 text-muted">{{ $job->description ?? 'Belum ada deskripsi untuk lowongan ini.' }}</p>
                </section>

                @foreach (['Yang akan kamu kerjakan' => $job->responsibilityList(), 'Kamu cocok jika...' => $job->requirementList()] as $heading => $items)
                    @if (count($items))
                        <section class="flex flex-col gap-3">
                            <h3 class="text-16 font-bold text-ink">{{ $heading }}</h3>
                            <ul class="flex max-w-170 list-disc flex-col gap-1.5 pl-5 text-16 text-muted marker:text-dark">
                                @foreach ($items as $item)
                                    <li>{{ $item }}</li>
                                @endforeach
                            </ul>
                        </section>
                    @endif
                @endforeach

                @if (count($job->skillList()))
                    <section class="flex flex-col gap-3">
                        <h3 class="text-16 font-bold text-ink">Keahlian yang dibutuhkan</h3>
                        <div class="flex flex-wrap gap-2">
                            @foreach ($job->skillList() as $skill)
                                <x-badge>{{ $skill }}</x-badge>
                            @endforeach
                        </div>
                    </section>
                @endif
            </article>

            {{-- Tentang perusahaan (kredibilitas) --}}
            <section class="flex flex-col gap-4 rounded-16 bg-white p-6 xl:col-start-2 xl:row-start-2" aria-labelledby="perusahaan-heading">
                <h2 id="perusahaan-heading" class="text-12 font-bold tracking-wide text-muted uppercase">Tentang perusahaan</h2>
                <div class="flex items-center gap-3">
                    <span class="flex size-10 shrink-0 items-center justify-center rounded-12 bg-aqua text-16 font-extrabold text-ink" aria-hidden="true">
                        {{ mb_strtoupper(mb_substr($job->company->name, 0, 1)) }}
                    </span>
                    <p class="min-w-0 text-16 font-bold text-ink">{{ $job->company->name }}</p>
                </div>

                @if ($profile)
                    <dl class="grid grid-cols-[6rem_minmax(0,1fr)] gap-x-4 gap-y-2 text-14">
                        <dt class="text-muted">Bidang</dt>
                        <dd class="text-ink">{{ $profile->industry }}</dd>
                        <dt class="text-muted">Alamat</dt>
                        <dd class="text-ink">{{ $profile->address }}</dd>
                        <dt class="text-muted">Legalitas</dt>
                        <dd class="text-ink">NIB {{ $profile->nib }}</dd>
                    </dl>
                @endif

                @if ($companyProfileUrl)
                    <a href="{{ $companyProfileUrl }}" class="inline-flex items-center gap-1.5 self-start rounded-8 py-3 text-14 font-bold text-dark hover:text-ink focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-dark">
                        Lihat profil perusahaan <x-icon name="arrow-right" class="h-2.5 w-3 shrink-0" />
                    </a>
                @else
                    {{-- SEMENTARA: halaman profil perusahaan untuk mahasiswa belum dibuat. --}}
                    <span aria-disabled="true" title="Halaman ini belum tersedia" class="inline-flex cursor-not-allowed items-center gap-1.5 self-start py-3 text-14 font-bold text-muted">
                        Lihat profil perusahaan <x-icon name="arrow-right" class="h-2.5 w-3 shrink-0" />
                    </span>
                @endif
            </section>
        </div>
    </div>
@endsection
