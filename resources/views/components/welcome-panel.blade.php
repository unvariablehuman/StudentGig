{{--
    Figma: Welcome / Mahasiswa / Spotlight (47:790) & Welcome / Perusahaan / Spotlight (47:1207).
    Panel ink 664×798, radius 32, padding 48, dengan mint spotlight 620px yang mengikuti kursor di grid 3×4.
    role: 'mahasiswa' | 'perusahaan'
--}}
@props(['role' => 'mahasiswa'])

@php
    $copy = $role === 'perusahaan'
        ? [
            'kicker' => 'StudentGig / Untuk perusahaan',
            'headline' => ['Talenta hari ini.', 'Tim hebat esok.'],
            'description' => 'Buka pintu untuk ide-ide segar dan temukan kandidat mahasiswa yang tepat.',
            'note' => ['Berikan kesempatan.', 'Temukan potensi.'],
        ]
        : [
            'kicker' => 'StudentGig / Untuk mahasiswa',
            'headline' => ['Mulai kecil.', 'Tumbuh besar.'],
            'description' => 'Pengalaman pertamamu bisa jadi awal dari sesuatu yang luar biasa.',
            'note' => ['Skill kamu punya tempat.'],
        ];
@endphp

<aside {{ $attributes->class('position-relative d-flex flex-column gap-3 overflow-hidden rounded-5 bg-dark p-5') }} data-spotlight>
    <img
        src="{{ asset('images/mint-spotlight.svg') }}"
        alt=""
        width="620"
        height="620"
        class="spotlight position-absolute top-0 start-0 pe-none"
        data-spotlight-light
    >

    <p class="position-relative small fw-bold text-info text-uppercase">{{ $copy['kicker'] }}</p>
    <p class="position-relative h1 text-white">
        @foreach ($copy['headline'] as $line)
            <span class="d-block">{{ $line }}</span>
        @endforeach
    </p>
    <p class="position-relative text-info">{{ $copy['description'] }}</p>

    <div class="position-relative d-flex flex-column gap-2 mt-auto rounded-4 bg-info p-4">
        <p class="h5">
            @foreach ($copy['note'] as $line)
                <span class="d-block">{{ $line }}</span>
            @endforeach
        </p>
        <p class="fw-medium">Fleksibel. Relevan. Penuh peluang.</p>
    </div>
</aside>
