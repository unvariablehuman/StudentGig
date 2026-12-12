{{--
    Tampilan profil mahasiswa — dipakai ulang di:
    - Profil saya (mahasiswa, Figma 11:111)            → viewer="self"
    - Profil Pelamar milik HR (Figma 33:435, nanti)    → viewer="hr" (muncul tombol hubungi via WhatsApp/email)

    Props:
    - student : User (role mahasiswa) dengan relasi mahasiswaProfile, skills, experiences sudah di-load
    - viewer  : 'self' | 'hr'
    - heading : level heading untuk nama ('h1' kalau profil adalah judul halaman, default 'h2')
--}}
@props(['student', 'viewer' => 'self', 'heading' => 'h2'])

@php
    $profile = $student->mahasiswaProfile;
    $isSelf = $viewer === 'self';

    $waNumber = $profile?->phone ? preg_replace('/\D/', '', $profile->phone) : null;
    $waNumber = $waNumber && str_starts_with($waNumber, '0') ? '62'.substr($waNumber, 1) : $waNumber;
@endphp

<div {{ $attributes->class('d-flex flex-column gap-4') }}>
    {{-- Ringkasan --}}
    <section class="card card-body border-0 rounded-5 gap-4 bg-info-subtle p-4 flex-sm-row align-items-sm-center">
        {{-- Latar putih: avatar aqua di atas kartu aqua tidak akan terlihat. --}}
        <x-avatar size="lg" :initials="$student->initials()" :src="$profile?->photoUrl()" :alt="'Foto profil '.$student->name" class="bg-white" />
        <div class="d-flex min-w-0 flex-column gap-1">
            <{{ $heading }} class="h1">{{ $student->name }}</{{ $heading }}>
            @if ($profile?->educationLabel())
                <p>{{ $profile->educationLabel() }}</p>
            @endif
            @if ($profile?->city)
                <p class="small text-primary">{{ $profile->city }}</p>
            @endif
        </div>
    </section>

    {{--
        Kiri lebar: Tentang saya, Pengalaman. Kanan sempit: Keahlian, Kontak, Portofolio.
        Di bawah xl urutannya: Tentang → Keahlian → Pengalaman → Kontak → Portofolio.
    --}}
    <div class="profile-columns">
        <div>
            {{-- Tentang saya --}}
            <section class="card card-body order-1 gap-3 p-4">
                <h3 class="h5">Tentang saya</h3>
                @if ($profile?->bio)
                    <p class="text-measure fs-6">{{ $profile->bio }}</p>
                @else
                    <p class="text-body-secondary">{{ $isSelf ? 'Belum ada cerita tentang dirimu. Tambahkan di Edit profil.' : 'Belum ada deskripsi.' }}</p>
                @endif
            </section>

            {{-- Pengalaman: semua ditampilkan sebagai daftar (tanpa carousel) --}}
            <section class="card card-body order-3 p-4">
                <h3 class="h5">Pengalaman</h3>
                @if ($student->experiences->isNotEmpty())
                    <ul class="list-unstyled mt-2 list-rows">
                        @foreach ($student->experiences as $experience)
                            <li class="d-flex flex-column gap-1 py-3">
                                <p class="fs-6 fw-bold">{{ $experience->title }} · {{ $experience->organization }}</p>
                                <p class="small fw-medium text-primary">
                                    {{ $experience->metaLabel() }}@if ($experience->location) · {{ $experience->location }}@endif
                                </p>
                                @if ($experience->description)
                                    <p class="mt-1 text-measure">{{ $experience->description }}</p>
                                @endif
                                @if ($experience->link)
                                    <a href="{{ $experience->link }}" target="_blank" rel="noopener" class="mt-1 d-inline-flex align-items-center gap-2 align-self-start py-2 small fw-bold">
                                        Lihat proyek <x-icon name="arrow-up-right" />
                                    </a>
                                @endif
                            </li>
                        @endforeach
                    </ul>
                @else
                    <p class="mt-3 text-body-secondary">{{ $isSelf ? 'Belum ada pengalaman.' : 'Belum menambahkan pengalaman.' }}</p>
                @endif
            </section>
        </div>

        <div>
            {{-- Keahlian --}}
            <section class="card card-body order-2 gap-3 p-4">
                <h3 class="h5">Keahlian</h3>
                @if ($student->skills->isNotEmpty())
                    <ul class="list-unstyled d-flex flex-wrap gap-2">
                        @foreach ($student->skills as $skill)
                            <li><x-badge>{{ $skill->name }}</x-badge></li>
                        @endforeach
                    </ul>
                @else
                    <p class="text-body-secondary">{{ $isSelf ? 'Belum ada keahlian.' : 'Belum menambahkan keahlian.' }}</p>
                @endif
            </section>

            {{-- Kontak --}}
            <section class="card card-body order-4 gap-3 p-4">
                <h3 class="h5">Kontak</h3>
                <dl class="row row-gap-2 small">
                    <dt class="col-4 text-body-secondary">Email</dt>
                    <dd class="col-8 text-truncate">{{ $student->email }}</dd>
                    @if ($profile?->phone)
                        <dt class="col-4 text-body-secondary">Telepon</dt>
                        <dd class="col-8">{{ $profile->phone }}</dd>
                    @endif
                </dl>

                @unless ($isSelf)
                    <div class="mt-1 d-flex flex-column gap-2">
                        @if ($waNumber)
                            <x-button variant="secondary" :href="'https://wa.me/'.$waNumber" target="_blank" rel="noopener" class="w-100">Hubungi via WhatsApp</x-button>
                        @endif
                        <x-button variant="outline" :href="'mailto:'.$student->email" class="w-100">Kirim email</x-button>
                    </div>
                @endunless
            </section>

            {{-- Portofolio --}}
            <section class="card card-body order-5 gap-2 p-4">
                <h3 class="h5">Portofolio</h3>
                @if ($profile?->portfolio_url)
                    <a href="{{ $profile->portfolio_url }}" target="_blank" rel="noopener" class="d-inline-flex mw-100 align-items-center gap-2 align-self-start py-2 fw-bold">
                        <span class="text-truncate">{{ $profile->portfolioLabel() }}</span>
                        <x-icon name="arrow-up-right" />
                    </a>
                @else
                    <p class="text-body-secondary">{{ $isSelf ? 'Belum ada tautan portofolio.' : 'Belum menambahkan portofolio.' }}</p>
                @endif
            </section>
        </div>
    </div>
</div>
