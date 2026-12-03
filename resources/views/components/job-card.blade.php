{{--
    Figma: Job card (11:82) — kartu putih, border line, radius 16.
    compact: versi di Cari Lowongan (padding 16/24, jarak 8) — default versi komponen (padding 24, jarak 12).

    Props:
    - title, company, location, salary, posted (mis. "2 hari lalu")
    - href     : URL Detail Lowongan
    - tags     : array label badge (mis. ['Part-time', 'Remote'])
    - logo     : URL logo perusahaan (opsional); tanpa logo → monogram
    - monogram : huruf di kotak aqua, default huruf pertama nama perusahaan
--}}
@props([
    'title',
    'company',
    'location' => null,
    'salary' => null,
    'posted' => null,
    'href',
    'tags' => [],
    'logo' => null,
    'monogram' => null,
    'compact' => false,
])

<article {{ $attributes->class([
    'flex flex-col rounded-16 border border-line bg-white transition-colors hover:border-mint',
    'gap-2 px-6 py-4' => $compact,
    'gap-3 p-6' => ! $compact,
]) }}>
    <div class="flex items-center gap-3">
        @if ($logo)
            <img src="{{ $logo }}" alt="" class="size-10 shrink-0 rounded-12 bg-white object-contain">
        @else
            <span class="flex size-10 shrink-0 items-center justify-center rounded-12 bg-aqua text-20 font-extrabold text-ink" aria-hidden="true">
                {{ $monogram ?? mb_strtoupper(mb_substr($company, 0, 1)) }}
            </span>
        @endif
        <div class="min-w-0">
            <p class="truncate text-14 font-bold text-ink">{{ $company }}</p>
            @if ($location)
                <p class="truncate text-13 text-muted">{{ $location }}</p>
            @endif
        </div>
    </div>

    <h3 class="text-18 font-bold text-ink">{{ $title }}</h3>

    @if (count($tags))
        <div class="flex flex-wrap gap-2">
            @foreach ($tags as $tag)
                <x-badge>{{ $tag }}</x-badge>
            @endforeach
        </div>
    @endif

    @if ($salary)
        <p class="text-15 font-bold text-ink">{{ $salary }}</p>
    @endif

    <div class="mt-auto flex min-h-8 items-center justify-between gap-4">
        <p class="text-13 text-muted">{{ $posted }}</p>
        <a href="{{ $href }}" class="-my-3 inline-flex items-center gap-1 rounded-8 py-3 text-14 font-bold whitespace-nowrap text-dark hover:text-ink focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-dark">
            Lihat detail <x-icon name="arrow-up-right" class="size-2.5 shrink-0" />
            <span class="sr-only">{{ $title }} di {{ $company }}</span>
        </a>
    </div>
</article>
