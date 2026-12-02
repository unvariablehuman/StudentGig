{{--
    Edit Profil — acuan Figma 33:551. Kiri: informasi pribadi + foto. Kanan: pengelola keahlian & pengalaman.
    Daftar keahlian/pengalaman tidak di-scroll di dalam kartu; tinggi mengikuti isi.
--}}
@extends('layouts.dashboard', ['role' => 'mahasiswa', 'active' => 'profil'])

@section('title', 'Edit profil')

@section('content')
    <div class="flex flex-col gap-6">
        <header class="flex flex-col gap-4 md:flex-row md:items-center md:justify-between">
            <div class="flex flex-col gap-1">
                <h1 class="text-24 font-extrabold text-ink md:text-30">Edit profil</h1>
                <p class="text-15 text-muted">Perbarui data diri, keahlian, dan pengalamanmu.</p>
            </div>
            <div class="hidden gap-3 md:flex">
                <x-button variant="outline" :href="route('mahasiswa.profil')">Batal</x-button>
                <x-button type="submit" variant="secondary" form="profil-form">Simpan perubahan</x-button>
            </div>
        </header>

        <x-flash />

        <div class="grid grid-cols-1 items-start gap-6 xl:grid-cols-2">
            {{-- Informasi pribadi --}}
            <form id="profil-form" method="POST" action="{{ route('mahasiswa.profil.update') }}" enctype="multipart/form-data" novalidate class="flex flex-col gap-5 rounded-16 border border-line bg-white p-6">
                @csrf
                @method('PUT')
                <h2 class="text-20 font-bold text-ink">Informasi pribadi</h2>

                {{-- Foto profil --}}
                <div class="flex flex-col gap-3">
                    <span class="text-14 font-semibold text-ink">Foto profil</span>
                    <div class="flex items-center gap-4">
                        <x-avatar size="lg" :initials="$student->initials()" :src="$profile?->photoUrl()" alt="Foto profil saat ini" />
                        <div class="flex min-w-0 flex-col gap-2">
                            {{-- Input file asli disembunyikan (teks bawaan browser berbahasa Inggris); diganti tombol + nama file. --}}
                            <div class="flex flex-wrap items-center gap-3">
                                <input
                                    id="photo"
                                    name="photo"
                                    type="file"
                                    accept="image/jpeg,image/png,image/webp"
                                    class="peer sr-only"
                                    data-file-name="photo-name"
                                    @if ($errors->has('photo')) aria-invalid="true" aria-describedby="photo-error" @else aria-describedby="photo-hint" @endif
                                >
                                <label for="photo" class="inline-flex h-11 cursor-pointer items-center rounded-12 border border-line bg-white px-4 text-14 font-bold text-ink hover:bg-soft active:bg-line peer-focus-visible:outline-2 peer-focus-visible:outline-offset-2 peer-focus-visible:outline-dark">
                                    {{ $profile?->photo_path ? 'Ganti foto' : 'Pilih foto' }}
                                </label>
                                <span id="photo-name" class="min-w-0 truncate text-14 text-muted">Belum ada file dipilih</span>
                            </div>
                            @error('photo')
                                <p id="photo-error" class="text-13 font-semibold text-danger">{{ $message }}</p>
                            @else
                                <p id="photo-hint" class="text-13 text-muted">JPG, PNG, atau WebP, maksimal 2 MB.</p>
                            @enderror
                            @if ($profile?->photo_path)
                                <label class="flex min-h-11 cursor-pointer items-center gap-2 text-14 text-ink">
                                    <input type="checkbox" name="remove_photo" value="1" class="size-4 accent-dark" @checked(old('remove_photo'))>
                                    Hapus foto, pakai inisial
                                </label>
                            @endif
                        </div>
                    </div>
                </div>

                <x-input name="name" label="Nama lengkap" :value="$student->name" autocomplete="name" required />
                <div class="grid gap-5 md:grid-cols-2">
                    <x-input name="email" type="email" label="Email" :value="$student->email" autocomplete="email" required />
                    <x-input name="phone" type="tel" label="Nomor telepon" :value="$profile?->phone" placeholder="+62 812 3456 7890" autocomplete="tel" inputmode="tel" required />
                    <x-input name="university" label="Universitas" :value="$profile?->university" placeholder="Universitas Negeri Jakarta" />
                    <x-input name="major" label="Program studi" :value="$profile?->major" placeholder="Desain Komunikasi Visual" />
                    <x-input name="city" label="Domisili" :value="$profile?->city" placeholder="Jakarta, Indonesia" />
                    <x-input name="semester" type="number" label="Semester" :value="$profile?->semester" min="1" max="14" inputmode="numeric" />
                </div>
                <x-textarea name="bio" label="Tentang saya" :value="$profile?->bio" placeholder="Ceritakan singkat minat dan keahlianmu." hint="Maksimal 500 karakter." maxlength="500" />
                <x-input name="portfolio_url" type="url" label="Tautan portofolio" :value="$profile?->portfolio_url" placeholder="https://behance.net/janedoe" />

                <div class="flex flex-col gap-3 md:hidden">
                    <x-button type="submit" variant="secondary" class="w-full">Simpan perubahan</x-button>
                    <x-button variant="outline" :href="route('mahasiswa.profil')" class="w-full">Batal</x-button>
                </div>
            </form>

            <div class="flex flex-col gap-6">
                {{-- Keahlian --}}
                <section class="flex flex-col gap-4 rounded-16 border border-line bg-white p-6">
                    <div class="flex flex-wrap items-center justify-between gap-3">
                        <h2 class="text-20 font-bold text-ink">Keahlian</h2>
                        <x-button variant="outline" :href="route('mahasiswa.keahlian.index')">+ Tambah keahlian</x-button>
                    </div>
                    @if ($student->skills->isNotEmpty())
                        <p class="text-14 text-muted">Klik × untuk menghapus keahlian.</p>
                        <ul class="flex flex-wrap gap-2">
                            @foreach ($student->skills as $skill)
                                <li>
                                    <x-skill-chip :skill="$skill" />
                                </li>
                            @endforeach
                        </ul>
                    @else
                        <p class="text-15 text-muted">Belum ada keahlian. Tambahkan supaya perusahaan tahu kemampuanmu.</p>
                    @endif
                </section>

                {{-- Pengalaman --}}
                <section class="flex flex-col gap-4 rounded-16 border border-line bg-white p-6">
                    <div class="flex flex-wrap items-center justify-between gap-3">
                        <h2 class="text-20 font-bold text-ink">Pengalaman</h2>
                        <x-button variant="outline" :href="route('mahasiswa.pengalaman.create')">+ Tambah pengalaman</x-button>
                    </div>
                    <p class="text-14 text-muted">Kelola pengalaman organisasi, lomba, dan proyekmu.</p>
                    @if ($student->experiences->isNotEmpty())
                        <ul class="flex flex-col gap-3">
                            @foreach ($student->experiences as $experience)
                                <li class="flex flex-col gap-3 rounded-12 bg-soft p-4 sm:flex-row sm:items-center sm:justify-between">
                                    <div class="min-w-0">
                                        <p class="text-15 font-bold text-ink">{{ $experience->title }}</p>
                                        <p class="text-14 font-medium text-dark">{{ $experience->organization }}</p>
                                        <p class="text-13 text-muted">{{ $experience->metaLabel() }}</p>
                                    </div>
                                    {{-- -ml-6 di HP: teks tombol ghost sejajar dengan teks pengalaman di atasnya. --}}
                                    <div class="-ml-6 flex shrink-0 items-center gap-1 sm:ml-0">
                                        <x-button variant="ghost" :href="route('mahasiswa.pengalaman.edit', $experience->id)">Ubah</x-button>
                                        <form method="POST" action="{{ route('mahasiswa.pengalaman.destroy', $experience->id) }}" data-confirm="Hapus pengalaman {{ $experience->title }}?">
                                            @csrf
                                            @method('DELETE')
                                            <x-button type="submit" variant="ghost" class="text-danger!">Hapus</x-button>
                                        </form>
                                    </div>
                                </li>
                            @endforeach
                        </ul>
                    @else
                        <p class="text-15 text-muted">Belum ada pengalaman.</p>
                    @endif
                </section>
            </div>
        </div>
    </div>
@endsection
