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

<div {{ $attributes->class('flex flex-col gap-6') }}>
    {{-- Ringkasan --}}
    <section class="flex flex-col gap-5 rounded-24 bg-aqua p-6 sm:flex-row sm:items-center md:p-8">
        {{-- Latar putih: avatar aqua di atas kartu aqua tidak akan terlihat. --}}
        <x-avatar size="lg" :initials="$student->initials()" :src="$profile?->photoUrl()" :alt="'Foto profil '.$student->name" class="bg-white!" />
        <div class="flex min-w-0 flex-col gap-1">
            <{{ $heading }} class="text-24 font-extrabold text-ink md:text-30">{{ $student->name }}</{{ $heading }}>
            @if ($profile?->educationLabel())
                <p class="text-15 text-ink">{{ $profile->educationLabel() }}</p>
            @endif
            @if ($profile?->city)
                <p class="text-14 text-dark">{{ $profile->city }}</p>
            @endif
        </div>
    </section>

    {{--
        Kiri lebar: Tentang saya, Pengalaman. Kanan sempit: Keahlian, Kontak, Portofolio.
        Di bawah xl kolom "dilebur" (display: contents) supaya urutannya: Tentang → Keahlian → Pengalaman → Kontak → Portofolio.
    --}}
    <div class="flex flex-col gap-6 xl:grid xl:grid-cols-[minmax(0,1fr)_22rem] xl:items-start">
        <div class="contents xl:flex xl:min-w-0 xl:flex-col xl:gap-6">
            {{-- Tentang saya --}}
            <section class="order-1 flex flex-col gap-3 rounded-16 border border-line bg-white p-6">
                <h3 class="text-20 font-bold text-ink">Tentang saya</h3>
                @if ($profile?->bio)
                    <p class="max-w-170 text-16 text-ink">{{ $profile->bio }}</p>
                @else
                    <p class="text-15 text-muted">{{ $isSelf ? 'Belum ada cerita tentang dirimu. Tambahkan di Edit profil.' : 'Belum ada deskripsi.' }}</p>
                @endif
            </section>

            {{-- Pengalaman: semua ditampilkan sebagai daftar (tanpa carousel) --}}
            <section class="order-3 flex flex-col rounded-16 border border-line bg-white p-6">
                <h3 class="text-20 font-bold text-ink">Pengalaman</h3>
                @if ($student->experiences->isNotEmpty())
                    <ul class="mt-2 divide-y divide-line">
                        @foreach ($student->experiences as $experience)
                            <li class="flex flex-col gap-1 py-4 last:pb-0">
                                <p class="text-16 font-bold text-ink">{{ $experience->title }} · {{ $experience->organization }}</p>
                                <p class="text-14 font-medium text-dark">
                                    {{ $experience->metaLabel() }}@if ($experience->location) · {{ $experience->location }}@endif
                                </p>
                                @if ($experience->description)
                                    <p class="mt-1 max-w-170 text-15 text-ink">{{ $experience->description }}</p>
                                @endif
                                @if ($experience->link)
                                    <a href="{{ $experience->link }}" target="_blank" rel="noopener" class="mt-1 inline-flex items-center gap-1.5 self-start rounded-8 py-2 text-14 font-bold text-dark hover:text-ink focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-dark">
                                        Lihat proyek <x-icon name="arrow-up-right" class="size-2.5 shrink-0" />
                                    </a>
                                @endif
                            </li>
                        @endforeach
                    </ul>
                @else
                    <p class="mt-3 text-15 text-muted">{{ $isSelf ? 'Belum ada pengalaman.' : 'Belum menambahkan pengalaman.' }}</p>
                @endif
            </section>
        </div>

        <div class="contents xl:flex xl:min-w-0 xl:flex-col xl:gap-6">
            {{-- Keahlian --}}
            <section class="order-2 flex flex-col gap-3 rounded-16 border border-line bg-white p-6">
                <h3 class="text-20 font-bold text-ink">Keahlian</h3>
                @if ($student->skills->isNotEmpty())
                    <ul class="flex flex-wrap gap-2">
                        @foreach ($student->skills as $skill)
                            <li><x-badge>{{ $skill->name }}</x-badge></li>
                        @endforeach
                    </ul>
                @else
                    <p class="text-15 text-muted">{{ $isSelf ? 'Belum ada keahlian.' : 'Belum menambahkan keahlian.' }}</p>
                @endif
            </section>

            {{-- Kontak --}}
            <section class="order-4 flex flex-col gap-3 rounded-16 border border-line bg-white p-6">
                <h3 class="text-20 font-bold text-ink">Kontak</h3>
                <dl class="grid grid-cols-[5rem_minmax(0,1fr)] gap-x-4 gap-y-2 text-14">
                    <dt class="text-muted">Email</dt>
                    <dd class="truncate text-ink">{{ $student->email }}</dd>
                    @if ($profile?->phone)
                        <dt class="text-muted">Telepon</dt>
                        <dd class="text-ink">{{ $profile->phone }}</dd>
                    @endif
                </dl>

                @unless ($isSelf)
                    <div class="mt-1 flex flex-col gap-2">
                        @if ($waNumber)
                            <x-button variant="secondary" :href="'https://wa.me/'.$waNumber" target="_blank" rel="noopener" class="w-full">Hubungi via WhatsApp</x-button>
                        @endif
                        <x-button variant="outline" :href="'mailto:'.$student->email" class="w-full">Kirim email</x-button>
                    </div>
                @endunless
            </section>

            {{-- Portofolio --}}
            <section class="order-5 flex flex-col gap-2 rounded-16 border border-line bg-white p-6">
                <h3 class="text-20 font-bold text-ink">Portofolio</h3>
                @if ($profile?->portfolio_url)
                    <a href="{{ $profile->portfolio_url }}" target="_blank" rel="noopener" class="inline-flex max-w-full items-center gap-2 self-start rounded-8 py-3 text-15 font-bold text-dark hover:text-ink hover:underline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-dark">
                        <span class="truncate">{{ $profile->portfolioLabel() }}</span>
                        <x-icon name="arrow-up-right" class="size-2.5 shrink-0" />
                    </a>
                @else
                    <p class="text-15 text-muted">{{ $isSelf ? 'Belum ada tautan portofolio.' : 'Belum menambahkan portofolio.' }}</p>
                @endif
            </section>
        </div>
    </div>
</div>
