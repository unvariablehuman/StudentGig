{{--
    Beranda. Acuan Figma Beranda (1:2) hanya logo + tombol "Masuk / Daftar";
    dikembangkan jadi landing page singkat dengan isi nyata dari database:
    hero + ilustrasi + angka, 3 lowongan dibuka terbaru (x-job-card), untuk mahasiswa/perusahaan,
    cara kerja, dan catatan SDG 8. Satu-satunya blok berwarna: "Cara kerja" (aqua).
    Terbuka untuk tamu dan user yang sudah login (tombol "Buka dashboard" menggantikan tombol peran).
--}}
@extends('layouts.public')

@section('title', 'Kerja part-time untuk mahasiswa')

@php
    $container = 'mx-auto w-full max-w-page px-5 md:px-8 xl:px-16';
    $textLink = 'rounded-8 font-bold text-dark underline-offset-4 hover:text-ink hover:underline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-dark';
    $isMahasiswa = $user?->role === 'mahasiswa';

    // Tamu belum bisa membuka detail lowongan → halaman masuk mahasiswa. Mahasiswa → detail. HR → dashboard-nya.
    $jobHref = fn ($job) => match (true) {
        $user === null => route('login.role', 'mahasiswa'),
        $isMahasiswa => route('lowongan.show', $job),
        default => $dashboardUrl,
    };

    $audiences = [
        [
            'id' => 'untuk-mahasiswa',
            'label' => 'Untuk mahasiswa',
            'title' => 'Kerja yang muat di sela jadwal kuliah.',
            'points' => [
                'Saring lowongan part-time, freelance, remote, atau hybrid.',
                'Tampilkan keahlian, pengalaman, dan portofolio di satu profil.',
                'Pantau status lamaran dari Terkirim sampai Diterima.',
            ],
            'cta' => 'Daftar sebagai mahasiswa',
            'href' => route('register.role', 'mahasiswa'),
        ],
        [
            'id' => 'untuk-perusahaan',
            'label' => 'Untuk perusahaan',
            'title' => 'Rekrut mahasiswa untuk proyek dan kerja paruh waktu.',
            'points' => [
                'Buka, ubah, dan tutup lowongan kapan saja.',
                'Saring pelamar per lowongan dan ubah status lamarannya.',
                'Hubungi kandidat langsung lewat WhatsApp atau email.',
            ],
            'cta' => 'Daftar sebagai perusahaan',
            'href' => route('register.role', 'perusahaan'),
        ],
    ];

    $steps = [
        ['Lengkapi profil', 'Isi pendidikan, keahlian, pengalaman, dan portofolio supaya perusahaan tahu apa yang bisa kamu kerjakan.'],
        ['Lamar lowongan', 'Saring lowongan menurut jenis kerja, sistem kerja, bidang, dan lokasi, lalu lamar dari halaman detailnya.'],
        ['Dihubungi perusahaan', 'Pantau status lamaranmu. Perusahaan yang tertarik menghubungi kamu langsung lewat WhatsApp atau email.'],
    ];
@endphp

@section('navbar')
    <x-navbar :home="route('beranda')" />
@endsection

@section('content')
    {{-- Hero. Latar: pola grid tipis ala tabel jadwal kuliah (.hero-grid di app.css), selebar layar. --}}
    <div class="hero-grid">
    <section class="{{ $container }} pt-10 pb-6 md:pt-12 md:pb-10" aria-labelledby="judul-beranda">
        <div class="grid items-center gap-10 lg:grid-cols-[minmax(0,1fr)_minmax(0,0.8fr)] xl:gap-16">
            <div class="flex min-w-0 flex-col items-start gap-6">
                <h1 id="judul-beranda" class="max-w-180 text-30 font-extrabold text-ink md:text-48">
                    Kerja part-time yang pas dengan jadwal kuliahmu.
                </h1>
                <p class="max-w-150 text-16 text-muted md:text-18">
                    Temukan lowongan part-time dan freelance dari perusahaan, UMKM, dan startup, lalu lamar langsung dengan profilmu.
                </p>

                @if ($user)
                    <div class="flex w-full flex-col items-start gap-3">
                        <x-button variant="primary" :href="$dashboardUrl" class="w-full sm:w-auto">
                            Buka dashboard
                            <x-icon name="arrow-right" class="h-2.5 w-3 shrink-0" />
                        </x-button>
                        <p class="text-15 text-muted">Kamu masuk sebagai <span class="font-semibold text-ink">{{ $user->name }}</span>.</p>
                    </div>
                @else
                    <div class="flex w-full flex-col gap-3 sm:w-auto sm:flex-row">
                        <x-button variant="primary" :href="route('register.role', 'mahasiswa')" class="w-full sm:w-auto">
                            Saya mahasiswa
                            <x-icon name="arrow-right" class="h-2.5 w-3 shrink-0" />
                        </x-button>
                        <x-button variant="outline" :href="route('register.role', 'perusahaan')" class="w-full sm:w-auto">
                            Saya perusahaan
                        </x-button>
                    </div>

                    <p class="-mt-2 text-15 text-muted">
                        Sudah punya akun? <a href="{{ route('pilih-peran') }}" class="{{ $textLink }} inline-flex min-h-11 items-center">Masuk</a>
                    </p>
                @endif

                @if ($openCount > 0 || $companyCount > 0)
                    <dl class="flex gap-10 border-t border-line pt-6" aria-label="StudentGig dalam angka">
                        @if ($openCount > 0)
                            <div class="flex flex-col-reverse gap-1">
                                <dt class="text-14 text-muted">Lowongan dibuka</dt>
                                <dd class="text-30 font-extrabold text-ink">{{ number_format($openCount, 0, ',', '.') }}</dd>
                            </div>
                        @endif
                        @if ($companyCount > 0)
                            <div class="flex flex-col-reverse gap-1">
                                <dt class="text-14 text-muted">Perusahaan bergabung</dt>
                                <dd class="text-30 font-extrabold text-ink">{{ number_format($companyCount, 0, ',', '.') }}</dd>
                            </div>
                        @endif
                    </dl>
                @endif
            </div>

            {{-- Ilustrasi: unDraw "Working remotely" (lihat docs/kredit-aset.md). Disembunyikan di HP supaya hero tidak terlalu panjang. --}}
            <img
                src="{{ asset('images/beranda-kerja-fleksibel.svg') }}"
                alt=""
                width="668"
                height="531"
                class="hidden h-auto w-full max-w-110 justify-self-center md:block lg:w-4/5 lg:max-w-none"
            >
        </div>
    </section>
    </div>

    {{-- Lowongan terbaru (hanya yang berstatus Dibuka) --}}
    @if ($jobs->isNotEmpty())
        <section class="{{ $container }} py-6 md:py-10" aria-labelledby="lowongan-terbaru">
            <div class="flex flex-col gap-1 sm:flex-row sm:items-end sm:justify-between sm:gap-6">
                <div class="flex flex-col gap-1">
                    <h2 id="lowongan-terbaru" class="text-24 font-extrabold text-ink">Lowongan terbaru</h2>
                    <p class="text-15 text-muted">
                        {{ $user ? 'Lowongan terbaru yang masih dibuka.' : 'Masuk sebagai mahasiswa untuk melihat detail dan melamar.' }}
                    </p>
                </div>
                @if ($user === null || $isMahasiswa)
                    <a href="{{ $isMahasiswa ? route('lowongan.index') : route('login.role', 'mahasiswa') }}" class="{{ $textLink }} inline-flex min-h-11 shrink-0 items-center gap-1.5 self-start text-14 whitespace-nowrap sm:self-auto">
                        Lihat semua lowongan <x-icon name="arrow-right" class="h-2.5 w-3 shrink-0" />
                    </a>
                @endif
            </div>

            {{-- Tablet (2 kolom): kartu ketiga disembunyikan supaya tidak sendirian di baris kedua. --}}
            <div class="mt-6 grid gap-4 md:grid-cols-2 xl:grid-cols-3 xl:gap-6">
                @foreach ($jobs as $job)
                    <x-job-card
                        :title="$job->title"
                        :company="$job->company->name"
                        :logo="$job->company->perusahaanProfile?->logoUrl()"
                        :location="$job->location.' · '.$job->workModeLabel()"
                        :tags="[$job->typeLabel(), $job->workModeLabel()]"
                        :salary="$job->salaryLabel()"
                        :posted="str_replace(' yang lalu', ' lalu', $job->created_at->diffForHumans())"
                        :href="$jobHref($job)"
                        :class="$loop->iteration === 3 ? 'md:hidden xl:flex' : ''"
                    />
                @endforeach
            </div>
        </section>
    @endif

    {{-- Untuk mahasiswa / untuk perusahaan --}}
    <section class="{{ $container }} py-6 md:py-10" aria-label="Untuk mahasiswa dan perusahaan">
        <div class="grid gap-4 md:grid-cols-2 xl:gap-6">
            @foreach ($audiences as $audience)
                <article class="flex flex-col items-start gap-4 rounded-16 border border-line bg-white p-6 md:p-8" aria-labelledby="{{ $audience['id'] }}">
                    <div class="flex flex-col gap-2">
                        <p class="text-13 font-bold text-dark">{{ $audience['label'] }}</p>
                        <h2 id="{{ $audience['id'] }}" class="text-20 font-bold text-ink">{{ $audience['title'] }}</h2>
                    </div>
                    <ul class="flex flex-col gap-3">
                        @foreach ($audience['points'] as $point)
                            <li class="flex items-start gap-3 text-15 text-ink">
                                <x-icon name="check" class="mt-1 size-3.5 shrink-0 text-dark" />
                                <span>{{ $point }}</span>
                            </li>
                        @endforeach
                    </ul>
                    @if ($user === null)
                        <a href="{{ $audience['href'] }}" class="{{ $textLink }} mt-auto inline-flex min-h-11 items-center gap-1.5 text-14">
                            {{ $audience['cta'] }} <x-icon name="arrow-right" class="h-2.5 w-3 shrink-0" />
                        </a>
                    @endif
                </article>
            @endforeach
        </div>
    </section>

    {{-- Cara kerja --}}
    <section class="{{ $container }} py-6 md:py-10" aria-labelledby="cara-kerja">
        <div class="flex flex-col gap-6 rounded-16 bg-aqua p-6 md:p-8">
            <div class="flex flex-col gap-1">
                <h2 id="cara-kerja" class="text-24 font-extrabold text-ink">Cara kerja</h2>
                <p class="text-15 text-ink">Dari membuat profil sampai dihubungi perusahaan.</p>
            </div>

            <ol class="grid gap-4 lg:grid-cols-3">
                @foreach ($steps as [$title, $description])
                    <li class="flex flex-col gap-2 rounded-12 bg-white p-5">
                        <span class="text-13 font-bold text-dark">Langkah {{ $loop->iteration }}</span>
                        <p class="text-18 font-bold text-ink">{{ $title }}</p>
                        <p class="text-15 text-muted">{{ $description }}</p>
                    </li>
                @endforeach
            </ol>
        </div>
    </section>

    {{-- SDG 8 --}}
    <div class="{{ $container }} pt-6 pb-10 md:pb-12">
        <p class="max-w-170 border-t border-line pt-6 text-14 text-muted">
            StudentGig mendukung SDG 8, pekerjaan layak dan pertumbuhan ekonomi: mahasiswa mendapat pengalaman kerja dan penghasilan tanpa harus meninggalkan kuliah.
        </p>
    </div>
@endsection

@section('footer')
    <x-footer />
@endsection
