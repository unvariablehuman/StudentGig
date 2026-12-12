{{-- Edit Profil Perusahaan (tidak ada frame khusus di Figma; mengikuti gaya Edit profil mahasiswa). --}}
@extends('layouts.dashboard', ['role' => 'perusahaan', 'active' => 'profil'])

@section('title', 'Edit profil perusahaan')

@section('content')
    <div class="d-flex flex-column gap-4">
        <header class="d-flex flex-column gap-3 flex-md-row align-items-md-center justify-content-md-between">
            <div class="d-flex flex-column gap-1">
                <h1>Edit profil perusahaan</h1>
                <p class="text-body-secondary">Data ini tampil di profil publik yang dilihat mahasiswa.</p>
            </div>
            <div class="d-none gap-3 d-md-flex">
                <x-button variant="outline" :href="route('perusahaan.profil')">Batal</x-button>
                <x-button type="submit" variant="secondary" form="profil-perusahaan-form">Simpan perubahan</x-button>
            </div>
        </header>

        <form id="profil-perusahaan-form" method="POST" action="{{ route('perusahaan.profil.update') }}" enctype="multipart/form-data" novalidate class="row align-items-start g-4">
            @csrf
            @method('PUT')

            {{-- Identitas --}}
            <div class="col-xl-6">
                <section class="card card-body gap-4 p-4">
                    <h2 class="h5">Identitas perusahaan</h2>

                    <div class="d-flex flex-column gap-3">
                        <span class="small fw-semibold">Logo</span>
                        <div class="d-flex align-items-center gap-3">
                            <x-company-logo size="lg" :name="$company->name" :src="$profile->logoUrl()" />
                            <div class="d-flex min-w-0 flex-column gap-2">
                                <div class="d-flex flex-wrap align-items-center gap-3">
                                    <input
                                        id="logo"
                                        name="logo"
                                        type="file"
                                        accept="image/jpeg,image/png,image/webp"
                                        class="visually-hidden"
                                        data-file-name="logo-name"
                                        @if ($errors->has('logo')) aria-invalid="true" aria-describedby="logo-error" @else aria-describedby="logo-hint" @endif
                                    >
                                    <label for="logo" class="btn btn-sm btn-outline-secondary">
                                        {{ $profile->logo_path ? 'Ganti logo' : 'Pilih logo' }}
                                    </label>
                                    <span id="logo-name" class="min-w-0 text-truncate small text-body-secondary">Belum ada file dipilih</span>
                                </div>
                                @error('logo')
                                    <p id="logo-error" class="small fw-semibold text-danger">{{ $message }}</p>
                                @else
                                    <p id="logo-hint" class="small text-body-secondary">JPG, PNG, atau WebP, maksimal 2 MB.</p>
                                @enderror
                                @if ($profile->logo_path)
                                    <label class="d-flex min-h-touch align-items-center gap-2 small">
                                        <input type="checkbox" name="remove_logo" value="1" class="form-check-input mt-0 flex-shrink-0" @checked(old('remove_logo'))>
                                        Hapus logo, pakai inisial
                                    </label>
                                @endif
                            </div>
                        </div>
                    </div>

                    <x-input name="name" label="Nama perusahaan" :value="$company->name" autocomplete="organization" required />
                    <div class="row row-cols-1 row-cols-md-2 g-3">
                        <x-input name="industry" label="Bidang perusahaan" :value="$profile->industry" placeholder="Desain & teknologi" required />
                        <div>
                            <span class="form-label d-block" aria-hidden="true">Ukuran tim</span>
                            <x-dropdown
                                name="team_size"
                                label="Ukuran tim"
                                fill
                                :options="['' => 'Pilih ukuran tim'] + \App\Models\PerusahaanProfile::TEAM_SIZES"
                                :selected="old('team_size', $profile->team_size)"
                            />
                            @error('team_size')
                                <p class="invalid-feedback d-block fw-semibold">{{ $message }}</p>
                            @enderror
                        </div>
                    </div>
                    <x-input name="nib" label="Legalitas perusahaan (NIB)" :value="$profile->nib" placeholder="Nomor NIB / izin usaha" required />
                    <x-textarea name="description" label="Tentang perusahaan" :value="$profile->description" placeholder="Ceritakan singkat apa yang dikerjakan perusahaanmu dan budaya timnya." hint="Maksimal 1000 karakter." maxlength="1000" />
                </section>
            </div>

            {{-- Lokasi & kontak --}}
            <div class="col-xl-6">
                <section class="card card-body gap-4 p-4">
                    <h2 class="h5">Lokasi & kontak</h2>
                    <x-input name="address" label="Alamat perusahaan" :value="$profile->address" placeholder="Jl. Kreatif No. 12, Jakarta Selatan" autocomplete="street-address" required />
                    <x-input name="city" label="Kota" :value="$profile->city" placeholder="Jakarta" />
                    <div class="row row-cols-1 row-cols-md-2 g-3">
                        <x-input name="contact_email" type="email" label="Email kontak" :value="$profile->contact_email" :placeholder="$company->email" hint="Kosongkan untuk memakai email akun." />
                        <x-input name="phone" type="tel" label="Nomor WhatsApp" :value="$profile->phone" placeholder="+62 812 3456 7890" inputmode="tel" required />
                    </div>
                    <x-input name="website" type="url" label="Website" :value="$profile->website" placeholder="https://kreasistudio.id" />

                    <div class="d-flex flex-column gap-3 d-md-none">
                        <x-button type="submit" variant="secondary" class="w-100">Simpan perubahan</x-button>
                        <x-button variant="outline" :href="route('perusahaan.profil')" class="w-100">Batal</x-button>
                    </div>
                </section>
            </div>
        </form>
    </div>
@endsection
