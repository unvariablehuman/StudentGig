{{--
    Isi deskripsi lowongan: tentang pekerjaan, yang akan dikerjakan, syarat, keahlian.
    Dipakai di Detail Lowongan (mahasiswa) dan pratinjau lowongan (HR).
    Prop: job (App\Models\JobPosting). Atribut lain (mis. class grid) diteruskan ke <article>.
--}}
@props(['job'])

<article {{ $attributes->class('card card-body border-0 gap-4 p-4') }}>
    <section class="d-flex flex-column gap-3">
        <h2 class="h5">Tentang pekerjaan ini</h2>
        @if ($job->description)
            <p class="text-measure fs-6">{{ $job->description }}</p>
        @else
            <p class="text-body-secondary">Belum ada deskripsi untuk lowongan ini.</p>
        @endif
    </section>

    @foreach (['Yang akan kamu kerjakan' => $job->responsibilityList(), 'Kamu cocok jika...' => $job->requirementList()] as $heading => $items)
        @if (count($items))
            <section class="d-flex flex-column gap-3">
                <h3 class="fs-6 fw-bold">{{ $heading }}</h3>
                <ul class="text-measure ps-4 fs-6">
                    @foreach ($items as $item)
                        <li>{{ $item }}</li>
                    @endforeach
                </ul>
            </section>
        @endif
    @endforeach

    @if (count($job->skillList()))
        <section class="d-flex flex-column gap-3">
            <h3 class="fs-6 fw-bold">Keahlian yang dibutuhkan</h3>
            <div class="d-flex flex-wrap gap-2">
                @foreach ($job->skillList() as $skill)
                    <x-badge>{{ $skill }}</x-badge>
                @endforeach
            </div>
        </section>
    @endif
</article>
