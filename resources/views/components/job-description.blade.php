{{--
    Isi deskripsi lowongan: tentang pekerjaan, yang akan dikerjakan, syarat, keahlian.
    Dipakai di Detail Lowongan (mahasiswa) dan pratinjau lowongan (HR).
    Prop: job (App\Models\JobPosting). Atribut lain (mis. class grid) diteruskan ke <article>.
--}}
@props(['job'])

<article {{ $attributes->class('flex flex-col gap-6 rounded-16 bg-white p-6 md:p-8') }}>
    <section class="flex flex-col gap-3">
        <h2 class="text-20 font-bold text-ink">Tentang pekerjaan ini</h2>
        @if ($job->description)
            <p class="max-w-170 text-16 text-ink">{{ $job->description }}</p>
        @else
            <p class="text-15 text-muted">Belum ada deskripsi untuk lowongan ini.</p>
        @endif
    </section>

    @foreach (['Yang akan kamu kerjakan' => $job->responsibilityList(), 'Kamu cocok jika...' => $job->requirementList()] as $heading => $items)
        @if (count($items))
            <section class="flex flex-col gap-3">
                <h3 class="text-16 font-bold text-ink">{{ $heading }}</h3>
                <ul class="flex max-w-170 list-disc flex-col gap-1.5 pl-5 text-16 text-ink marker:text-dark">
                    @foreach ($items as $item)
                        <li>{{ $item }}</li>
                    @endforeach
                </ul>
            </section>
        @endif
    @endforeach

    @if (count($job->skillList()))
        <section class="flex flex-col gap-3">
            <h3 class="text-16 font-bold text-ink">Keahlian yang dibutuhkan</h3>
            <div class="flex flex-wrap gap-2">
                @foreach ($job->skillList() as $skill)
                    <x-badge>{{ $skill }}</x-badge>
                @endforeach
            </div>
        </section>
    @endif
</article>
