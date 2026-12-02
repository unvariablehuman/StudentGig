{{-- Edit Profil Perusahaan (tidak ada frame khusus di Figma; mengikuti gaya Edit profil mahasiswa). --}}
@extends('layouts.dashboard', ['role' => 'perusahaan', 'active' => 'profil'])

@section('title', 'Edit profil perusahaan')

@section('content')
    <div class="flex flex-col gap-6">
        <header class="flex flex-col gap-4 md:flex-row md:items-center md:justify-between">
            <div class="flex flex-col gap-1">
                <h1 class="text-24 font-extrabold text-ink md:text-30">Edit profil perusahaan</h1>
                <p class="text-15 text-muted">Data ini tampil di profil publik yang dilihat mahasiswa.</p>
            </div>
            <div class="hidden gap-3 md:flex">
                <x-button variant="outline" :href="route('perusahaan.profil')">Batal</x-button>
                <x-button type="submit" variant="secondary" form="profil-perusahaan-form">Simpan perubahan</x-button>
            </div>
        </header>

        <form id="profil-perusahaan-form" method="POST" action="{{ route('perusahaan.profil.update') }}" enctype="multipart/form-data" novalidate class="grid grid-cols-1 items-start gap-6 xl:grid-cols-2">
            @csrf
            @method('PUT')

            {{-- Identitas --}}
            <section class="flex flex-col gap-5 rounded-16 border border-line bg-white p-6">
                <h2 class="text-20 font-bold text-ink">Identitas perusahaan</h2>

                <div class="flex flex-col gap-3">
                    <span class="text-14 font-semibold text-ink">Logo</span>
                    <div class="flex items-center gap-4">
                        <x-company-logo size="lg" :name="$company->name" :src="$profile->logoUrl()" />
                        <div class="flex min-w-0 flex-col gap-2">
                            <div class="flex flex-wrap items-center gap-3">
                                <input
                                    id="logo"
                                    name="logo"
                                    type="file"
                                    accept="image/jpeg,image/png,image/webp"
                                    class="peer sr-only"
                                    data-file-name="logo-name"
                                    @if ($errors->has('logo')) aria-invalid="true" aria-describedby="logo-error" @else aria-describedby="logo-hint" @endif
                                >
                                <label for="logo" class="inline-flex h-11 cursor-pointer items-center rounded-12 border border-line bg-white px-4 text-14 font-bold text-ink hover:bg-soft active:bg-line peer-focus-visible:outline-2 peer-focus-visible:outline-offset-2 peer-focus-visible:outline-dark">
                                    {{ $profile->logo_path ? 'Ganti logo' : 'Pilih logo' }}
                                </label>
                                <span id="logo-name" class="min-w-0 truncate text-14 text-muted">Belum ada file dipilih</span>
                            </div>
                            @error('logo')
                                <p id="logo-error" class="text-13 font-semibold text-danger">{{ $message }}</p>
                            @else
                                <p id="logo-hint" class="text-13 text-muted">JPG, PNG, atau WebP, maksimal 2 MB.</p>
                            @enderror
                            @if ($profile->logo_path)
                                <label class="flex min-h-11 cursor-pointer items-center gap-2 text-14 text-ink">
                                    <input type="checkbox" name="remove_logo" value="1" class="size-4 accent-dark" @checked(old('remove_logo'))>
                                    Hapus logo, pakai inisial
                                </label>
                            @endif
                        </div>
                    </div>
                </div>

                <x-input name="name" label="Nama perusahaan" :value="$company->name" autocomplete="organization" required />
                <div class="grid gap-5 md:grid-cols-2">
                    <x-input name="industry" label="Bidang perusahaan" :value="$profile->industry" placeholder="Desain & teknologi" required />
                    <div class="flex flex-col gap-2">
                        <span class="text-14 font-semibold text-ink" aria-hidden="true">Ukuran tim</span>
                        <x-dropdown
                            name="team_size"
                            label="Ukuran tim"
                            fill
                            :options="['' => 'Pilih ukuran tim'] + \App\Models\PerusahaanProfile::TEAM_SIZES"
                            :selected="old('team_size', $profile->team_size)"
                        />
                        @error('team_size')
                            <p class="text-13 font-semibold text-danger">{{ $message }}</p>
                        @enderror
                    </div>
                </div>
                <x-input name="nib" label="Legalitas perusahaan (NIB)" :value="$profile->nib" placeholder="Nomor NIB / izin usaha" required />
                <x-textarea name="description" label="Tentang perusahaan" :value="$profile->description" placeholder="Ceritakan singkat apa yang dikerjakan perusahaanmu dan budaya timnya." hint="Maksimal 1000 karakter." maxlength="1000" />
            </section>

            {{-- Lokasi & kontak --}}
            <section class="flex flex-col gap-5 rounded-16 border border-line bg-white p-6">
                <h2 class="text-20 font-bold text-ink">Lokasi & kontak</h2>
                <x-input name="address" label="Alamat perusahaan" :value="$profile->address" placeholder="Jl. Kreatif No. 12, Jakarta Selatan" autocomplete="street-address" required />
                <x-input name="city" label="Kota" :value="$profile->city" placeholder="Jakarta" />
                <div class="grid gap-5 md:grid-cols-2">
                    <x-input name="contact_email" type="email" label="Email kontak" :value="$profile->contact_email" :placeholder="$company->email" hint="Kosongkan untuk memakai email akun." />
                    <x-input name="phone" type="tel" label="Nomor WhatsApp" :value="$profile->phone" placeholder="+62 812 3456 7890" inputmode="tel" required />
                </div>
                <x-input name="website" type="url" label="Website" :value="$profile->website" placeholder="https://kreasistudio.id" />

                <div class="flex flex-col gap-3 md:hidden">
                    <x-button type="submit" variant="secondary" class="w-full">Simpan perubahan</x-button>
                    <x-button variant="outline" :href="route('perusahaan.profil')" class="w-full">Batal</x-button>
                </div>
            </section>
        </form>
    </div>
@endsection
