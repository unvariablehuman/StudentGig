{{--
    Tambah Keahlian — acuan Figma 96:792. Klik saran → langsung masuk ke "Keahlian saya".
    Tambahan dari Figma: kolom "Keahlian lain" untuk keahlian di luar daftar saran.
--}}
@extends('layouts.dashboard', ['role' => 'mahasiswa', 'active' => 'profil'])

@section('title', 'Tambah keahlian')

@section('content')
    <div class="d-flex flex-column gap-4">
        <header class="d-flex flex-column gap-3 flex-md-row align-items-md-center justify-content-md-between">
            <div class="d-flex flex-column gap-1">
                <h1>Tambah keahlian</h1>
                <p class="text-body-secondary">Klik keahlian yang kamu kuasai. Pilihan langsung masuk ke daftar profil.</p>
            </div>
            <x-button variant="outline" :href="route('mahasiswa.profil.edit')" class="w-100 w-md-auto">
                <x-icon name="arrow-left" />
                Kembali ke Edit profil
            </x-button>
        </header>

        <x-flash />

        <div class="row align-items-start g-4">
            <div class="col-xl-8">
                <section class="card card-body gap-4 p-4">
                    <div class="d-flex flex-column gap-1">
                        <h2 class="h5">Pilih keahlianmu</h2>
                        <p class="small text-body-secondary">Kamu bisa memilih lebih dari satu keahlian.</p>
                    </div>

                    @if (count($suggestions))
                        <ul class="list-unstyled row row-cols-1 row-cols-sm-2 row-cols-lg-3 g-2">
                            @foreach ($suggestions as $suggestion)
                                <li>
                                    <form method="POST" action="{{ route('mahasiswa.keahlian.store') }}">
                                        @csrf
                                        <input type="hidden" name="name" value="{{ $suggestion }}">
                                        <button type="submit" class="btn btn-outline-secondary flex-column align-items-start gap-1 w-100 p-3 text-start">
                                            <span class="fw-bold">{{ $suggestion }}</span>
                                            <span class="small fw-medium text-primary">+ Tambahkan keahlian</span>
                                        </button>
                                    </form>
                                </li>
                            @endforeach
                        </ul>
                    @else
                        <p class="text-body-secondary">Semua saran keahlian sudah ada di profilmu.</p>
                    @endif

                    <form method="POST" action="{{ route('mahasiswa.keahlian.store') }}" class="d-flex flex-column gap-3 border-top pt-4" novalidate>
                        @csrf
                        <x-input name="name" label="Keahlian lain" placeholder="Contoh: Canva" hint="Tidak ada di daftar? Tulis sendiri." maxlength="50" />
                        <x-button type="submit" variant="secondary" class="w-100 w-sm-auto align-self-sm-start">Tambahkan</x-button>
                    </form>
                </section>
            </div>

            {{-- Keahlian saya --}}
            <div class="col-xl-4">
                <section class="card card-body border-0 gap-3 bg-info-subtle p-4" aria-labelledby="keahlian-saya">
                    <div class="d-flex flex-column gap-1">
                        <h2 id="keahlian-saya" class="h5">Keahlian saya</h2>
                        <p class="small">Klik nama untuk mengubah, klik × untuk menghapus.</p>
                    </div>
                    @if ($skills->isNotEmpty())
                        <ul class="list-unstyled d-flex flex-wrap gap-2">
                            @foreach ($skills as $skill)
                                <li><x-skill-chip :skill="$skill" class="bg-white" /></li>
                            @endforeach
                        </ul>
                    @else
                        <p>Belum ada keahlian yang dipilih.</p>
                    @endif
                    <x-button variant="secondary" :href="route('mahasiswa.profil.edit')" class="mt-2 w-100">Selesai</x-button>
                </section>
            </div>
        </div>
    </div>
@endsection
