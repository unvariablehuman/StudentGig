{{--
    Edit Profil — acuan Figma 33:551. Kiri: informasi pribadi + foto. Kanan: pengelola keahlian & pengalaman.
    Daftar keahlian/pengalaman tidak di-scroll di dalam kartu; tinggi mengikuti isi.
--}}
@extends('layouts.dashboard', ['role' => 'mahasiswa', 'active' => 'profil'])

@section('title', 'Edit profil')

@section('content')
    <div class="d-flex flex-column gap-4">
        <header class="d-flex flex-column gap-3 flex-md-row align-items-md-center justify-content-md-between">
            <div class="d-flex flex-column gap-1">
                <h1>Edit profil</h1>
                <p class="text-body-secondary">Perbarui data diri, keahlian, dan pengalamanmu.</p>
            </div>
            <div class="d-none gap-3 d-md-flex">
                <x-button variant="outline" :href="route('mahasiswa.profil')">Batal</x-button>
                <x-button type="submit" variant="secondary" form="profil-form">Simpan perubahan</x-button>
            </div>
        </header>

        <x-flash />

        <div class="row align-items-start g-4">
            {{-- Informasi pribadi --}}
            <div class="col-xl-6">
                <form id="profil-form" method="POST" action="{{ route('mahasiswa.profil.update') }}" enctype="multipart/form-data" novalidate class="card card-body gap-4 p-4">
                    @csrf
                    @method('PUT')
                    <h2 class="h5">Informasi pribadi</h2>

                    {{-- Foto profil --}}
                    <div class="d-flex flex-column gap-3">
                        <span class="small fw-semibold">Foto profil</span>
                        <div class="d-flex align-items-center gap-3">
                            <x-avatar size="lg" :initials="$student->initials()" :src="$profile?->photoUrl()" alt="Foto profil saat ini" />
                            <div class="d-flex min-w-0 flex-column gap-2">
                                {{-- Input file asli disembunyikan (teks bawaan browser berbahasa Inggris); diganti tombol + nama file. --}}
                                <div class="d-flex flex-wrap align-items-center gap-3">
                                    <input
                                        id="photo"
                                        name="photo"
                                        type="file"
                                        accept="image/jpeg,image/png,image/webp"
                                        class="visually-hidden"
                                        data-file-name="photo-name"
                                        @if ($errors->has('photo')) aria-invalid="true" aria-describedby="photo-error" @else aria-describedby="photo-hint" @endif
                                    >
                                    <label for="photo" class="btn btn-sm btn-outline-secondary">
                                        {{ $profile?->photo_path ? 'Ganti foto' : 'Pilih foto' }}
                                    </label>
                                    <span id="photo-name" class="min-w-0 text-truncate small text-body-secondary">Belum ada file dipilih</span>
                                </div>
                                @error('photo')
                                    <p id="photo-error" class="small fw-semibold text-danger">{{ $message }}</p>
                                @else
                                    <p id="photo-hint" class="small text-body-secondary">JPG, PNG, atau WebP, maksimal 2 MB.</p>
                                @enderror
                                @if ($profile?->photo_path)
                                    <label class="d-flex min-h-touch align-items-center gap-2 small">
                                        <input type="checkbox" name="remove_photo" value="1" class="form-check-input mt-0 flex-shrink-0" @checked(old('remove_photo'))>
                                        Hapus foto, pakai inisial
                                    </label>
                                @endif
                            </div>
                        </div>
                    </div>

                    <x-input name="name" label="Nama lengkap" :value="$student->name" autocomplete="name" required />
                    <div class="row row-cols-1 row-cols-md-2 g-3">
                        <x-input name="email" type="email" label="Email" :value="$student->email" autocomplete="email" required />
                        <x-input name="phone" type="tel" label="Nomor telepon" :value="$profile?->phone" placeholder="+62 812 3456 7890" autocomplete="tel" inputmode="tel" required />
                        <x-input name="university" label="Universitas" :value="$profile?->university" placeholder="Universitas Negeri Jakarta" />
                        <x-input name="major" label="Program studi" :value="$profile?->major" placeholder="Desain Komunikasi Visual" />
                        <x-input name="city" label="Domisili" :value="$profile?->city" placeholder="Jakarta, Indonesia" />
                        <x-input name="semester" type="number" label="Semester" :value="$profile?->semester" min="1" max="14" inputmode="numeric" />
                    </div>
                    <x-textarea name="bio" label="Tentang saya" :value="$profile?->bio" placeholder="Ceritakan singkat minat dan keahlianmu." hint="Maksimal 500 karakter." maxlength="500" />
                    <x-input name="portfolio_url" type="url" label="Tautan portofolio" :value="$profile?->portfolio_url" placeholder="https://behance.net/janedoe" />

                    <div class="d-flex flex-column gap-3 d-md-none">
                        <x-button type="submit" variant="secondary" class="w-100">Simpan perubahan</x-button>
                        <x-button variant="outline" :href="route('mahasiswa.profil')" class="w-100">Batal</x-button>
                    </div>
                </form>
            </div>

            <div class="col-xl-6 d-flex flex-column gap-4">
                {{-- Keahlian --}}
                <section class="card card-body gap-3 p-4">
                    <div class="d-flex flex-wrap align-items-center justify-content-between gap-3">
                        <h2 class="h5">Keahlian</h2>
                        <x-button variant="outline" :href="route('mahasiswa.keahlian.index')">+ Tambah keahlian</x-button>
                    </div>
                    @if ($student->skills->isNotEmpty())
                        <p class="small text-body-secondary">Klik × untuk menghapus keahlian.</p>
                        <ul class="list-unstyled d-flex flex-wrap gap-2">
                            @foreach ($student->skills as $skill)
                                <li>
                                    <x-skill-chip :skill="$skill" />
                                </li>
                            @endforeach
                        </ul>
                    @else
                        <p class="text-body-secondary">Belum ada keahlian. Tambahkan supaya perusahaan tahu kemampuanmu.</p>
                    @endif
                </section>

                {{-- Pengalaman --}}
                <section class="card card-body gap-3 p-4">
                    <div class="d-flex flex-wrap align-items-center justify-content-between gap-3">
                        <h2 class="h5">Pengalaman</h2>
                        <x-button variant="outline" :href="route('mahasiswa.pengalaman.create')">+ Tambah pengalaman</x-button>
                    </div>
                    <p class="small text-body-secondary">Kelola pengalaman organisasi, lomba, dan proyekmu.</p>
                    @if ($student->experiences->isNotEmpty())
                        <ul class="list-unstyled d-flex flex-column gap-3">
                            @foreach ($student->experiences as $experience)
                                <li class="d-flex flex-column gap-3 rounded-3 bg-light p-3 flex-sm-row align-items-sm-center justify-content-sm-between">
                                    <div class="min-w-0">
                                        <p class="fw-bold">{{ $experience->title }}</p>
                                        <p class="small fw-medium text-primary">{{ $experience->organization }}</p>
                                        <p class="small text-body-secondary">{{ $experience->metaLabel() }}</p>
                                    </div>
                                    <div class="d-flex flex-shrink-0 align-items-center gap-3">
                                        <x-button variant="ghost" :href="route('mahasiswa.pengalaman.edit', $experience->id)" class="px-0">Ubah</x-button>
                                        <form method="POST" action="{{ route('mahasiswa.pengalaman.destroy', $experience->id) }}" data-confirm="Hapus pengalaman {{ $experience->title }}?">
                                            @csrf
                                            @method('DELETE')
                                            <x-button type="submit" variant="ghost" class="px-0 text-danger">Hapus</x-button>
                                        </form>
                                    </div>
                                </li>
                            @endforeach
                        </ul>
                    @else
                        <p class="text-body-secondary">Belum ada pengalaman.</p>
                    @endif
                </section>
            </div>
        </div>
    </div>
@endsection
