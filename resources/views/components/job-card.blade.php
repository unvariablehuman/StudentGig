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
    'card card-body job-card h-100 gap-2',
    'px-4 py-3' => $compact,
    'p-4' => ! $compact,
]) }}>
    <div class="d-flex align-items-center gap-3">
        @if ($logo)
            <img src="{{ $logo }}" alt="" class="media media-sm rounded-3 bg-white object-fit-contain">
        @else
            <span class="media media-sm rounded-3 bg-info-subtle fs-5 fw-extrabold" aria-hidden="true">
                {{ $monogram ?? mb_strtoupper(mb_substr($company, 0, 1)) }}
            </span>
        @endif
        <div class="min-w-0">
            <p class="text-truncate fw-bold">{{ $company }}</p>
            @if ($location)
                <p class="text-truncate small text-body-secondary">{{ $location }}</p>
            @endif
        </div>
    </div>

    <h3 class="h5">{{ $title }}</h3>

    @if (count($tags))
        <div class="d-flex flex-wrap gap-2">
            @foreach ($tags as $tag)
                <x-badge>{{ $tag }}</x-badge>
            @endforeach
        </div>
    @endif

    @if ($salary)
        <p class="fw-bold">{{ $salary }}</p>
    @endif

    <div class="d-flex align-items-center justify-content-between gap-3 mt-auto">
        <p class="small text-body-secondary">{{ $posted }}</p>
        <a href="{{ $href }}" class="d-inline-flex align-items-center gap-1 min-h-touch fw-bold text-nowrap">
            Lihat detail <x-icon name="arrow-up-right" />
            <span class="visually-hidden">{{ $title }} di {{ $company }}</span>
        </a>
    </div>
</article>
