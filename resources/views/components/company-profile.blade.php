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

<div {{ $attributes->class('flex flex-col gap-6') }}>
    {{-- Ringkasan --}}
    <section class="flex flex-col gap-5 rounded-24 bg-aqua p-6 sm:flex-row sm:items-center md:p-8">
        <x-company-logo size="lg" :name="$company->name" :src="$profile?->logoUrl()" class="bg-white!" />
        <div class="flex min-w-0 flex-col gap-1">
            <{{ $heading }} class="text-24 font-extrabold text-ink md:text-30">{{ $company->name }}</{{ $heading }}>
            @if ($profile?->taglineLabel())
                <p class="text-15 text-ink">{{ $profile->taglineLabel() }}</p>
            @endif
            @if ($profile?->teamSizeLabel())
                <p class="text-14 text-dark">Tim {{ $profile->teamSizeLabel() }}</p>
            @endif
        </div>
    </section>

    <div class="grid grid-cols-1 items-start gap-6 xl:grid-cols-[minmax(0,1fr)_22rem]">
        <div class="flex min-w-0 flex-col gap-6">
            <section class="flex flex-col gap-3 rounded-16 border border-line bg-white p-6">
                <h3 class="text-20 font-bold text-ink">Tentang perusahaan</h3>
                @if ($profile?->description)
                    <p class="max-w-170 text-16 text-ink">{{ $profile->description }}</p>
                @else
                    <p class="text-15 text-muted">{{ $isOwner ? 'Belum ada deskripsi. Ceritakan singkat tentang perusahaanmu di Edit profil.' : 'Perusahaan ini belum menambahkan deskripsi.' }}</p>
                @endif
            </section>

            {{-- Informasi perusahaan --}}
            <section class="flex flex-col gap-4 rounded-16 border border-line bg-white p-6">
                <h3 class="text-20 font-bold text-ink">Informasi perusahaan</h3>
                <dl class="grid gap-x-6 gap-y-4 sm:grid-cols-2">
                    @foreach ([
                        'Bidang' => $profile?->industry,
                        'Ukuran tim' => $profile?->teamSizeLabel(),
                        'Alamat' => $profile?->address,
                        'Legalitas' => $profile?->nib ? 'NIB '.$profile->nib : null,
                    ] as $label => $value)
                        @if ($value)
                            <div class="flex flex-col gap-0.5">
                                <dt class="text-13 text-muted">{{ $label }}</dt>
                                <dd class="text-15 font-semibold text-ink">{{ $value }}</dd>
                            </div>
                        @endif
                    @endforeach
                    @if ($profile?->website)
                        <div class="flex flex-col gap-0.5">
                            <dt class="text-13 text-muted">Website</dt>
                            <dd>
                                <a href="{{ $profile->website }}" target="_blank" rel="noopener" class="inline-flex max-w-full items-center gap-1.5 rounded-8 text-15 font-semibold text-dark hover:text-ink hover:underline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-dark">
                                    <span class="truncate">{{ $profile->websiteLabel() }}</span>
                                    <x-icon name="arrow-up-right" class="size-2.5 shrink-0" />
                                </a>
                            </dd>
                        </div>
                    @endif
                </dl>
            </section>

            {{ $slot }}
        </div>

        <div class="flex min-w-0 flex-col gap-6">
            {{-- Kontak --}}
            <section class="flex flex-col gap-4 rounded-16 border border-line bg-white p-6">
                <h3 class="text-20 font-bold text-ink">Kontak</h3>
                <dl class="flex flex-col gap-4">
                    <div class="flex flex-col gap-0.5">
                        <dt class="text-13 text-muted">Email</dt>
                        <dd class="truncate text-15 font-semibold text-ink">{{ $profile?->contactEmail() ?? $company->email }}</dd>
                    </div>
                    @if ($profile?->phone)
                        <div class="flex flex-col gap-0.5">
                            <dt class="text-13 text-muted">WhatsApp</dt>
                            <dd class="text-15 font-semibold text-ink">{{ $profile->phone }}</dd>
                        </div>
                    @endif
                </dl>

                @unless ($isOwner)
                    <div class="flex flex-col gap-2">
                        @if ($wa)
                            <x-button variant="secondary" :href="'https://wa.me/'.$wa" target="_blank" rel="noopener" class="w-full">Hubungi via WhatsApp</x-button>
                        @endif
                        <x-button variant="outline" :href="'mailto:'.($profile?->contactEmail() ?? $company->email)" class="w-full">Kirim email</x-button>
                    </div>
                @endunless
            </section>

            {{ $aside ?? '' }}
        </div>
    </div>
</div>
