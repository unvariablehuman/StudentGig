{{--
    Figma: Role card / Mahasiswa (70:713) & / Perusahaan (70:738).
    Default putih (Figma: transparan; diubah karena latar halaman publik kini soft); saat hover (atau fokus keyboard di dalamnya) terisi warna:
    mahasiswa = aqua, perusahaan = mint (+ border line). Transisi 180ms ease-out seperti Figma.
    Teks muted/dark berubah ke ink saat terisi supaya tetap lolos WCAG AA (bukan dari Figma).

    Props: role ('mahasiswa'|'perusahaan'), eyebrow, title, description, tags (array), cta, href
--}}
@props(['role', 'eyebrow', 'title', 'description', 'tags' => [], 'cta', 'href'])

@php
    $company = $role === 'perusahaan';
@endphp

<article @class([
    'card card-body role-card h-100 gap-3 p-4',
    'role-card-perusahaan' => $company,
])>
    <p class="small fw-bold text-primary text-uppercase">{{ $eyebrow }}</p>
    <h2 class="h5">{{ $title }}</h2>
    <p class="text-body-secondary">{{ $description }}</p>

    @if (count($tags))
        <div class="d-flex flex-wrap gap-2">
            @foreach ($tags as $tag)
                <x-badge>{{ $tag }}</x-badge>
            @endforeach
        </div>
    @endif

    <x-button :variant="$company ? 'secondary' : 'primary'" :href="$href" class="mt-auto w-100">
        {{ $cta }}
        <x-icon name="arrow-up-right" />
    </x-button>
</article>
