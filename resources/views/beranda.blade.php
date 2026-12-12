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
    $container = 'container-fluid container-page px-3 px-md-4 px-xl-5';
    $textLink = 'fw-bold';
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
    <section class="pt-5 pb-4 pt-md-5 pb-md-5 {{ $container }}" aria-labelledby="judul-beranda">
        <div class="row align-items-center gx-4 gx-lg-5 gy-5">
            <div class="col-lg-7 d-flex flex-column align-items-start gap-4">
                <h1 id="judul-beranda" class="hero-title">
                    Kerja part-time yang pas dengan jadwal kuliahmu.
                </h1>
                <p class="text-measure fs-6 text-body-secondary">
                    Temukan lowongan part-time dan freelance dari perusahaan, UMKM, dan startup, lalu lamar langsung dengan profilmu.
                </p>

                @if ($user)
                    <div class="d-flex w-100 flex-column align-items-start gap-3">
                        <x-button variant="primary" :href="$dashboardUrl" class="w-100 w-sm-auto">
                            Buka dashboard
                            <x-icon name="arrow-right" />
                        </x-button>
                        <p class="text-body-secondary">Kamu masuk sebagai <span class="fw-semibold">{{ $user->name }}</span>.</p>
                    </div>
                @else
                    <div class="d-flex w-100 flex-column gap-3 w-sm-auto flex-sm-row">
                        <x-button variant="primary" :href="route('register.role', 'mahasiswa')" class="w-100 w-sm-auto">
                            Saya mahasiswa
                            <x-icon name="arrow-right" />
                        </x-button>
                        <x-button variant="outline" :href="route('register.role', 'perusahaan')" class="w-100 w-sm-auto">
                            Saya perusahaan
                        </x-button>
                    </div>

                    <p class="text-body-secondary">
                        Sudah punya akun? <a href="{{ route('pilih-peran') }}" class="d-inline-flex min-h-touch align-items-center {{ $textLink }}">Masuk</a>
                    </p>
                @endif

                @if ($openCount > 0 || $companyCount > 0)
                    <dl class="d-flex gap-5 border-top pt-4" aria-label="StudentGig dalam angka">
                        @if ($openCount > 0)
                            <div class="d-flex flex-column-reverse gap-1">
                                <dt class="small text-body-secondary">Lowongan dibuka</dt>
                                <dd class="h1">{{ number_format($openCount, 0, ',', '.') }}</dd>
                            </div>
                        @endif
                        @if ($companyCount > 0)
                            <div class="d-flex flex-column-reverse gap-1">
                                <dt class="small text-body-secondary">Perusahaan bergabung</dt>
                                <dd class="h1">{{ number_format($companyCount, 0, ',', '.') }}</dd>
                            </div>
                        @endif
                    </dl>
                @endif
            </div>

            {{-- Ilustrasi: unDraw "Working remotely" (lihat docs/kredit-aset.md). Disembunyikan di HP supaya hero tidak terlalu panjang. --}}
            <div class="col-lg-5 d-none d-md-block">
                <img
                    src="{{ asset('images/beranda-kerja-fleksibel.svg') }}"
                    alt=""
                    width="668"
                    height="531"
                    class="hero-image d-block mx-auto"
                >
            </div>
        </div>
    </section>
    </div>

    {{-- Lowongan terbaru (hanya yang berstatus Dibuka) --}}
    @if ($jobs->isNotEmpty())
        <section class="py-4 {{ $container }}" aria-labelledby="lowongan-terbaru">
            <div class="d-flex flex-column gap-1 flex-sm-row align-items-sm-end justify-content-sm-between">
                <div class="d-flex flex-column gap-1">
                    <h2 id="lowongan-terbaru" class="h2">Lowongan terbaru</h2>
                    <p class="text-body-secondary">
                        {{ $user ? 'Lowongan terbaru yang masih dibuka.' : 'Masuk sebagai mahasiswa untuk melihat detail dan melamar.' }}
                    </p>
                </div>
                @if ($user === null || $isMahasiswa)
                    <a href="{{ $isMahasiswa ? route('lowongan.index') : route('login.role', 'mahasiswa') }}" class="d-inline-flex min-h-touch flex-shrink-0 align-items-center gap-2 align-self-start small text-nowrap align-self-sm-auto {{ $textLink }}">
                        Lihat semua lowongan <x-icon name="arrow-right" />
                    </a>
                @endif
            </div>

            {{-- Tablet (2 kolom): kartu ketiga disembunyikan supaya tidak sendirian di baris kedua. --}}
            <div class="row row-cols-1 row-cols-md-2 row-cols-xl-3 g-3 mt-2">
                @foreach ($jobs as $job)
                    <div @class(['col', 'd-md-none d-xl-block' => $loop->iteration === 3])>
                        <x-job-card
                            :title="$job->title"
                            :company="$job->company->name"
                            :logo="$job->company->perusahaanProfile?->logoUrl()"
                            :location="$job->location.' · '.$job->workModeLabel()"
                            :tags="[$job->typeLabel(), $job->workModeLabel()]"
                            :salary="$job->salaryLabel()"
                            :posted="str_replace(' yang lalu', ' lalu', $job->created_at->diffForHumans())"
                            :href="$jobHref($job)"
                        />
                    </div>
                @endforeach
            </div>
        </section>
    @endif

    {{-- Untuk mahasiswa / untuk perusahaan --}}
    <section class="py-4 {{ $container }}" aria-label="Untuk mahasiswa dan perusahaan">
        <div class="row row-cols-1 row-cols-md-2 g-3">
            @foreach ($audiences as $audience)
                <div class="col">
                    <article class="card card-body align-items-start gap-3 p-4" aria-labelledby="{{ $audience['id'] }}">
                        <div class="d-flex flex-column gap-2">
                            <p class="small fw-bold text-primary">{{ $audience['label'] }}</p>
                            <h2 id="{{ $audience['id'] }}" class="h5">{{ $audience['title'] }}</h2>
                        </div>
                        <ul class="list-unstyled d-flex flex-column gap-3">
                            @foreach ($audience['points'] as $point)
                                <li class="d-flex align-items-start gap-3">
                                    <x-icon name="check" class="mt-1 text-primary" />
                                    <span>{{ $point }}</span>
                                </li>
                            @endforeach
                        </ul>
                        @if ($user === null)
                            <a href="{{ $audience['href'] }}" class="mt-auto d-inline-flex min-h-touch align-items-center gap-2 small {{ $textLink }}">
                                {{ $audience['cta'] }} <x-icon name="arrow-right" />
                            </a>
                        @endif
                    </article>
                </div>
            @endforeach
        </div>
    </section>

    {{-- Cara kerja --}}
    <section class="py-4 {{ $container }}" aria-labelledby="cara-kerja">
        <div class="card card-body border-0 gap-4 bg-info-subtle p-4">
            <div class="d-flex flex-column gap-1">
                <h2 id="cara-kerja" class="h2">Cara kerja</h2>
                <p>Dari membuat profil sampai dihubungi perusahaan.</p>
            </div>

            <ol class="list-unstyled row row-cols-1 row-cols-lg-3 g-3">
                @foreach ($steps as [$title, $description])
                    <li class="col">
                        <div class="d-flex flex-column gap-2 rounded-3 bg-white p-4 h-100">
                            <span class="small fw-bold text-primary">Langkah {{ $loop->iteration }}</span>
                            <p class="h5">{{ $title }}</p>
                            <p class="text-body-secondary">{{ $description }}</p>
                        </div>
                    </li>
                @endforeach
            </ol>
        </div>
    </section>

    {{-- SDG 8 --}}
    <div class="pt-4 pb-5 pb-md-5 {{ $container }}">
        <p class="text-measure border-top pt-4 small text-body-secondary">
            StudentGig mendukung SDG 8, pekerjaan layak dan pertumbuhan ekonomi: mahasiswa mendapat pengalaman kerja dan penghasilan tanpa harus meninggalkan kuliah.
        </p>
    </div>
@endsection

@section('footer')
    <x-footer />
@endsection
