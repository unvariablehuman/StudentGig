{{--
    Tampilan profil perusahaan — dipakai di:
    - Profil perusahaan milik HR (Figma 11:112)      → viewer="owner"
    - Profil publik untuk mahasiswa (/perusahaan/{id}) → viewer="public" (tombol hubungi WhatsApp/email)

    Props: company (User role perusahaan, relasi perusahaanProfile sudah di-load), viewer, heading
    Kiri lebar  : Tentang perusahaan, Informasi perusahaan, + slot default (mis. daftar lowongan dibuka)
    Kanan sempit: Kontak + slot aside (mis. aksi HR)
--}}
@props(['company', 'viewer' => 'owner', 'heading' => 'h2'])

@php
    $profile = $company->perusahaanProfile;
    $isOwner = $viewer === 'owner';
    $wa = $profile?->whatsappNumber();
@endphp

<div {{ $attributes->class('d-flex flex-column gap-4') }}>
    {{-- Ringkasan --}}
    <section class="card card-body border-0 rounded-5 gap-4 bg-info-subtle p-4 flex-sm-row align-items-sm-center">
        <x-company-logo size="lg" :name="$company->name" :src="$profile?->logoUrl()" class="bg-white" />
        <div class="d-flex min-w-0 flex-column gap-1">
            <{{ $heading }} class="h1">{{ $company->name }}</{{ $heading }}>
            @if ($profile?->taglineLabel())
                <p>{{ $profile->taglineLabel() }}</p>
            @endif
            @if ($profile?->teamSizeLabel())
                <p class="small text-primary">Tim {{ $profile->teamSizeLabel() }}</p>
            @endif
        </div>
    </section>

    <div class="row align-items-start g-4">
        <div class="col-xl-8 d-flex flex-column gap-4">
            <section class="card card-body gap-3 p-4">
                <h3 class="h5">Tentang perusahaan</h3>
                @if ($profile?->description)
                    <p class="text-measure fs-6">{{ $profile->description }}</p>
                @else
                    <p class="text-body-secondary">{{ $isOwner ? 'Belum ada deskripsi. Ceritakan singkat tentang perusahaanmu di Edit profil.' : 'Perusahaan ini belum menambahkan deskripsi.' }}</p>
                @endif
            </section>

            {{-- Informasi perusahaan --}}
            <section class="card card-body gap-3 p-4">
                <h3 class="h5">Informasi perusahaan</h3>
                <dl class="row row-cols-1 row-cols-sm-2 g-3">
                    @foreach ([
                        'Bidang' => $profile?->industry,
                        'Ukuran tim' => $profile?->teamSizeLabel(),
                        'Alamat' => $profile?->address,
                        'Legalitas' => $profile?->nib ? 'NIB '.$profile->nib : null,
                    ] as $label => $value)
                        @if ($value)
                            <div class="d-flex flex-column gap-0">
                                <dt class="small text-body-secondary">{{ $label }}</dt>
                                <dd class="fw-semibold">{{ $value }}</dd>
                            </div>
                        @endif
                    @endforeach
                    @if ($profile?->website)
                        <div class="d-flex flex-column gap-0">
                            <dt class="small text-body-secondary">Website</dt>
                            <dd>
                                <a href="{{ $profile->website }}" target="_blank" rel="noopener" class="d-inline-flex mw-100 align-items-center gap-2 fw-semibold">
                                    <span class="text-truncate">{{ $profile->websiteLabel() }}</span>
                                    <x-icon name="arrow-up-right" />
                                </a>
                            </dd>
                        </div>
                    @endif
                </dl>
            </section>

            {{ $slot }}
        </div>

        <div class="col-xl-4 d-flex flex-column gap-4">
            {{-- Kontak --}}
            <section class="card card-body gap-3 p-4">
                <h3 class="h5">Kontak</h3>
                <dl class="d-flex flex-column gap-3">
                    <div class="d-flex flex-column gap-0">
                        <dt class="small text-body-secondary">Email</dt>
                        <dd class="text-truncate fw-semibold">{{ $profile?->contactEmail() ?? $company->email }}</dd>
                    </div>
                    @if ($profile?->phone)
                        <div class="d-flex flex-column gap-0">
                            <dt class="small text-body-secondary">WhatsApp</dt>
                            <dd class="fw-semibold">{{ $profile->phone }}</dd>
                        </div>
                    @endif
                </dl>

                @unless ($isOwner)
                    <div class="d-flex flex-column gap-2">
                        @if ($wa)
                            <x-button variant="secondary" :href="'https://wa.me/'.$wa" target="_blank" rel="noopener" class="w-100">Hubungi via WhatsApp</x-button>
                        @endif
                        <x-button variant="outline" :href="'mailto:'.($profile?->contactEmail() ?? $company->email)" class="w-100">Kirim email</x-button>
                    </div>
                @endunless
            </section>

            {{ $aside ?? '' }}
        </div>
    </div>
</div>
