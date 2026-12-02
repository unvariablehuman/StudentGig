{{--
    Tambah / Ubah Pengalaman — acuan Figma 96:831. Satu form untuk tambah ($experience null) dan ubah.
    Mulai/Selesai memakai <input type="month">; "Masih berlangsung" mengosongkan & menonaktifkan Selesai.
--}}
@extends('layouts.dashboard', ['role' => 'mahasiswa', 'active' => 'profil'])

@php
    $editing = (bool) $experience;
    // Setelah validasi gagal pakai input sebelumnya; checkbox yang tidak dicentang memang tidak terkirim.
    $isCurrent = session()->hasOldInput() ? (bool) old('is_current') : ($editing && ! $experience->end_date);
@endphp

@section('title', $editing ? 'Ubah pengalaman' : 'Tambah pengalaman')

@section('content')
    <div class="flex flex-col gap-6">
        <header class="flex flex-col gap-4 md:flex-row md:items-center md:justify-between">
            <div class="flex flex-col gap-1">
                <h1 class="text-24 font-extrabold text-ink md:text-30">{{ $editing ? 'Ubah pengalaman' : 'Tambah pengalaman' }}</h1>
                <p class="text-15 text-muted">Ceritakan peranmu dalam organisasi, lomba, atau proyek.</p>
            </div>
            <x-button variant="outline" :href="route('mahasiswa.profil.edit')" class="w-full md:w-auto">
                <x-icon name="arrow-left" class="h-2.5 w-3 shrink-0" />
                Kembali ke Edit profil
            </x-button>
        </header>

        <div class="grid grid-cols-1 items-start gap-6 xl:grid-cols-[minmax(0,1fr)_22rem]">
            <form
                method="POST"
                action="{{ $editing ? route('mahasiswa.pengalaman.update', $experience->id) : route('mahasiswa.pengalaman.store') }}"
                class="flex flex-col gap-5 rounded-16 border border-line bg-white p-6"
                novalidate
            >
                @csrf
                @if ($editing) @method('PUT') @endif

                <h2 class="text-20 font-bold text-ink">Detail pengalaman</h2>

                <div class="grid gap-5 md:grid-cols-2">
                    <x-input name="title" label="Jabatan / peran" :value="$experience?->title" placeholder="Visual Designer" required />
                    <x-input name="organization" label="Organisasi / perusahaan" :value="$experience?->organization" placeholder="UX Design Challenge 2026" required />

                    <div class="flex flex-col gap-2">
                        <span class="text-14 font-semibold text-ink" aria-hidden="true">Jenis pengalaman</span>
                        <x-dropdown
                            name="type"
                            label="Jenis pengalaman"
                            block
                            :options="\App\Models\Experience::TYPES"
                            :selected="old('type', $experience?->type ?? 'organisasi')"
                        />
                        @error('type')
                            <p class="text-13 font-semibold text-danger">{{ $message }}</p>
                        @enderror
                    </div>
                    <x-input name="location" label="Lokasi" :value="$experience?->location" placeholder="Jakarta, Indonesia" />

                    <x-input name="start_date" type="month" label="Mulai" :value="$experience?->start_date?->format('Y-m')" required />
                    <div class="flex flex-col gap-2">
                        <x-input name="end_date" type="month" label="Selesai" :value="$experience?->end_date?->format('Y-m')" />
                        <label class="flex min-h-11 cursor-pointer items-center gap-2 text-14 text-ink">
                            <input type="checkbox" name="is_current" value="1" class="size-4 accent-dark" data-disables="end_date" @checked($isCurrent)>
                            Masih berlangsung
                        </label>
                    </div>
                </div>

                <x-textarea name="description" label="Deskripsi pengalaman" :value="$experience?->description" placeholder="Merancang konsep antarmuka, membuat prototipe, dan mempresentasikan solusi bersama tim." hint="Maksimal 500 karakter." maxlength="500" />
                <x-input name="link" type="url" label="Tautan proyek / portofolio (opsional)" :value="$experience?->link" placeholder="https://behance.net/janedoe/design-challenge" />

                <x-button type="submit" variant="secondary" class="w-full">
                    {{ $editing ? 'Simpan perubahan' : 'Tambahkan pengalaman' }}
                </x-button>
            </form>

            <div class="flex flex-col gap-6">
                <aside class="flex flex-col gap-3 rounded-16 bg-aqua p-6">
                    <h2 class="text-20 font-bold text-ink">Pengalamanmu punya cerita.</h2>
                    <p class="text-15 text-ink">Pengalaman organisasi, lomba, kepanitiaan, proyek kampus, dan kerja dapat kamu tambahkan di sini.</p>
                    <p class="text-15 text-ink">Setelah ditambahkan, pengalaman muncul di Edit profil. Kamu bisa mengubah atau menghapusnya kapan saja.</p>
                </aside>

                @if ($editing)
                    <form method="POST" action="{{ route('mahasiswa.pengalaman.destroy', $experience->id) }}" data-confirm="Hapus pengalaman {{ $experience->title }}?">
                        @csrf
                        @method('DELETE')
                        <x-button type="submit" variant="outline" class="w-full text-danger!">Hapus pengalaman ini</x-button>
                    </form>
                @endif
            </div>
        </div>
    </div>
@endsection
