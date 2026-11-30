{{--
    Figma: Job card (11:82) — kartu putih, border line, radius 16.
    compact: versi di Cari Lowongan (padding 16/24, jarak 8) — default versi komponen (padding 24, jarak 12).

    Props:
    - title, company, location, salary, posted (mis. "2 hari lalu")
    - href     : URL detail; null = "Lihat detail" nonaktif (halaman detail belum ada)
    - tags     : array label badge (mis. ['Part-time', 'Remote'])
    - monogram : huruf di kotak aqua, default huruf pertama nama perusahaan
--}}
@props([
    'title',
    'company',
    'location' => null,
    'salary' => null,
    'posted' => null,
    'href' => null,
    'tags' => [],
    'monogram' => null,
    'compact' => false,
])

<article {{ $attributes->class([
    'flex flex-col rounded-16 border border-line bg-white transition-colors hover:border-mint',
    'gap-2 px-6 py-4' => $compact,
    'gap-3 p-6' => ! $compact,
]) }}>
    <div class="flex items-center gap-3">
        <span class="flex size-10 shrink-0 items-center justify-center rounded-12 bg-aqua text-20 font-extrabold text-ink" aria-hidden="true">
            {{ $monogram ?? mb_strtoupper(mb_substr($company, 0, 1)) }}
        </span>
        <div class="min-w-0">
            <p class="truncate text-13 font-bold text-ink">{{ $company }}</p>
            @if ($location)
                <p class="truncate text-12 text-muted md:text-11">{{ $location }}</p>
            @endif
        </div>
    </div>

    <h3 class="text-18 font-bold text-ink md:text-19">{{ $title }}</h3>

    @if (count($tags))
        <div class="flex flex-wrap gap-2">
            @foreach ($tags as $tag)
                <x-badge>{{ $tag }}</x-badge>
            @endforeach
        </div>
    @endif

    @if ($salary)
        <p class="text-14 font-bold text-ink">{{ $salary }}</p>
    @endif

    <div class="mt-auto flex min-h-8 items-center justify-between gap-4">
        <p class="text-12 text-muted md:text-11">{{ $posted }}</p>
        @if ($href)
            <a href="{{ $href }}" class="-my-3 inline-flex items-center gap-1 rounded-8 py-3 text-12 font-bold whitespace-nowrap text-dark hover:text-ink focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-dark">
                Lihat detail <x-icon name="arrow-up-right" class="size-2.5 shrink-0" />
                <span class="sr-only">{{ $title }} di {{ $company }}</span>
            </a>
        @else
            {{-- SEMENTARA: halaman Detail Lowongan belum dibuat. --}}
            <span aria-disabled="true" title="Halaman ini belum tersedia" class="inline-flex cursor-not-allowed items-center gap-1 text-12 font-bold whitespace-nowrap text-muted">
                Lihat detail <x-icon name="arrow-up-right" class="size-2.5 shrink-0" />
            </span>
        @endif
    </div>
</article>
