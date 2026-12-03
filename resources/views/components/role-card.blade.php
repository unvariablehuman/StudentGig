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
    'group flex flex-col gap-4 rounded-16 border border-line bg-white p-6 transition-colors duration-180 ease-out motion-reduce:transition-none md:p-8',
    'hover:bg-aqua focus-within:bg-aqua' => ! $company,
    'hover:bg-mint focus-within:bg-mint' => $company,
])>
    <p class="text-12 font-bold tracking-wide text-dark uppercase transition-colors duration-180 group-hover:text-ink group-focus-within:text-ink">{{ $eyebrow }}</p>
    <h2 class="text-20 font-bold text-ink">{{ $title }}</h2>
    <p class="text-15 text-muted transition-colors duration-180 group-hover:text-ink group-focus-within:text-ink">{{ $description }}</p>

    @if (count($tags))
        <div class="flex flex-wrap gap-2">
            @foreach ($tags as $tag)
                <x-badge>{{ $tag }}</x-badge>
            @endforeach
        </div>
    @endif

    <x-button :variant="$company ? 'secondary' : 'primary'" :href="$href" class="mt-2 w-full">
        {{ $cta }}
        <x-icon name="arrow-up-right" class="size-2.5 shrink-0" />
    </x-button>
</article>
