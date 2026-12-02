{{--
    Tambah Keahlian — acuan Figma 96:792. Klik saran → langsung masuk ke "Keahlian saya".
    Tambahan dari Figma: kolom "Keahlian lain" untuk keahlian di luar daftar saran.
--}}
@extends('layouts.dashboard', ['role' => 'mahasiswa', 'active' => 'profil'])

@section('title', 'Tambah keahlian')

@section('content')
    <div class="flex flex-col gap-6">
        <header class="flex flex-col gap-4 md:flex-row md:items-center md:justify-between">
            <div class="flex flex-col gap-1">
                <h1 class="text-24 font-extrabold text-ink md:text-30">Tambah keahlian</h1>
                <p class="text-15 text-muted">Klik keahlian yang kamu kuasai. Pilihan langsung masuk ke daftar profil.</p>
            </div>
            <x-button variant="outline" :href="route('mahasiswa.profil.edit')" class="w-full md:w-auto">
                <x-icon name="arrow-left" class="h-2.5 w-3 shrink-0" />
                Kembali ke Edit profil
            </x-button>
        </header>

        <x-flash />

        <div class="grid grid-cols-1 items-start gap-6 xl:grid-cols-[minmax(0,1fr)_22rem]">
            <section class="flex flex-col gap-5 rounded-16 border border-line bg-white p-6">
                <div class="flex flex-col gap-1">
                    <h2 class="text-20 font-bold text-ink">Pilih keahlianmu</h2>
                    <p class="text-14 text-muted">Kamu bisa memilih lebih dari satu keahlian.</p>
                </div>

                @if (count($suggestions))
                    <ul class="grid gap-3 sm:grid-cols-2 lg:grid-cols-3">
                        @foreach ($suggestions as $suggestion)
                            <li>
                                <form method="POST" action="{{ route('mahasiswa.keahlian.store') }}">
                                    @csrf
                                    <input type="hidden" name="name" value="{{ $suggestion }}">
                                    <button type="submit" class="flex w-full flex-col items-start gap-1 rounded-12 border border-line bg-white p-4 text-left hover:border-dark hover:bg-soft active:bg-line focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-dark">
                                        <span class="text-15 font-bold text-ink">{{ $suggestion }}</span>
                                        <span class="text-13 font-medium text-dark">+ Tambahkan keahlian</span>
                                    </button>
                                </form>
                            </li>
                        @endforeach
                    </ul>
                @else
                    <p class="text-15 text-muted">Semua saran keahlian sudah ada di profilmu.</p>
                @endif

                <form method="POST" action="{{ route('mahasiswa.keahlian.store') }}" class="flex flex-col gap-3 border-t border-line pt-5" novalidate>
                    @csrf
                    <x-input name="name" label="Keahlian lain" placeholder="Contoh: Canva" hint="Tidak ada di daftar? Tulis sendiri." maxlength="50" />
                    <x-button type="submit" variant="secondary" class="w-full sm:w-auto sm:self-start">Tambahkan</x-button>
                </form>
            </section>

            {{-- Keahlian saya --}}
            <section class="flex flex-col gap-4 rounded-16 bg-aqua p-6" aria-labelledby="keahlian-saya">
                <div class="flex flex-col gap-1">
                    <h2 id="keahlian-saya" class="text-20 font-bold text-ink">Keahlian saya</h2>
                    <p class="text-14 text-ink">Klik nama untuk mengubah, klik × untuk menghapus.</p>
                </div>
                @if ($skills->isNotEmpty())
                    <ul class="flex flex-wrap gap-2">
                        @foreach ($skills as $skill)
                            <li><x-skill-chip :skill="$skill" class="bg-white" /></li>
                        @endforeach
                    </ul>
                @else
                    <p class="text-15 text-ink">Belum ada keahlian yang dipilih.</p>
                @endif
                <x-button variant="secondary" :href="route('mahasiswa.profil.edit')" class="mt-2 w-full">Selesai</x-button>
            </section>
        </div>
    </div>
@endsection
