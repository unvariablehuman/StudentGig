{{--
    Figma: Welcome / Mahasiswa / Spotlight (47:790) & Welcome / Perusahaan / Spotlight (47:1207).
    Panel ink 664×798, radius 32, padding 48, dengan mint spotlight 620px yang mengikuti kursor di grid 3×4.
    role: 'mahasiswa' | 'perusahaan'
--}}
@props(['role' => 'mahasiswa'])

@php
    $copy = $role === 'perusahaan'
        ? [
            'kicker' => 'StudentGig / For companies',
            'headline' => ['Talenta hari ini.', 'Tim hebat esok.'],
            'description' => 'Buka pintu untuk ide-ide segar dan temukan kandidat mahasiswa yang tepat.',
            'note' => ['Berikan kesempatan.', 'Temukan potensi.'],
        ]
        : [
            'kicker' => 'StudentGig / For students',
            'headline' => ['Mulai kecil.', 'Tumbuh besar.'],
            'description' => 'Pengalaman pertamamu bisa jadi awal dari sesuatu yang luar biasa.',
            'note' => ['Skill kamu punya tempat.'],
        ];
@endphp

<aside {{ $attributes->class('relative flex flex-col gap-6 overflow-hidden rounded-32 bg-ink p-12') }} data-spotlight>
    <img
        src="{{ asset('images/mint-spotlight.svg') }}"
        alt=""
        width="620"
        height="620"
        class="pointer-events-none absolute top-0 left-0 size-155 max-w-none opacity-0 transition-[opacity,transform] duration-160 ease-out motion-reduce:transition-none"
        data-spotlight-light
    >

    <p class="relative text-11 font-bold text-mint uppercase">{{ $copy['kicker'] }}</p>
    <p class="relative text-48 font-extrabold text-cream">
        @foreach ($copy['headline'] as $line)
            <span class="block">{{ $line }}</span>
        @endforeach
    </p>
    <p class="relative text-14 text-aqua">{{ $copy['description'] }}</p>

    <div class="relative flex min-h-48 flex-col gap-4 rounded-16 bg-mint p-8 text-ink">
        <p class="text-24 font-bold">
            @foreach ($copy['note'] as $line)
                <span class="block">{{ $line }}</span>
            @endforeach
        </p>
        <p class="text-14 font-medium">Fleksibel. Relevan. Penuh peluang.</p>
    </div>
</aside>
