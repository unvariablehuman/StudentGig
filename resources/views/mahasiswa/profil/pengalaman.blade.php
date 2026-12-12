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
    <div class="d-flex flex-column gap-4">
        <header class="d-flex flex-column gap-3 flex-md-row align-items-md-center justify-content-md-between">
            <div class="d-flex flex-column gap-1">
                <h1>{{ $editing ? 'Ubah pengalaman' : 'Tambah pengalaman' }}</h1>
                <p class="text-body-secondary">Ceritakan peranmu dalam organisasi, lomba, atau proyek.</p>
            </div>
            <x-button variant="outline" :href="route('mahasiswa.profil.edit')" class="w-100 w-md-auto">
                <x-icon name="arrow-left" />
                Kembali ke Edit profil
            </x-button>
        </header>

        <div class="row align-items-start g-4">
            <div class="col-xl-8">
                <form
                    method="POST"
                    action="{{ $editing ? route('mahasiswa.pengalaman.update', $experience->id) : route('mahasiswa.pengalaman.store') }}"
                    class="card card-body gap-4 p-4"
                    novalidate
                >
                    @csrf
                    @if ($editing) @method('PUT') @endif

                    <h2 class="h5">Detail pengalaman</h2>

                    <div class="row row-cols-1 row-cols-md-2 g-3">
                        <x-input name="title" label="Jabatan / peran" :value="$experience?->title" placeholder="Visual Designer" required />
                        <x-input name="organization" label="Organisasi / perusahaan" :value="$experience?->organization" placeholder="UX Design Challenge 2026" required />

                        <div>
                            <span class="form-label d-block" aria-hidden="true">Jenis pengalaman</span>
                            <x-dropdown
                                name="type"
                                label="Jenis pengalaman"
                                fill
                                :options="\App\Models\Experience::TYPES"
                                :selected="old('type', $experience?->type ?? 'organisasi')"
                            />
                            @error('type')
                                <p class="invalid-feedback d-block fw-semibold">{{ $message }}</p>
                            @enderror
                        </div>
                        <x-input name="location" label="Lokasi" :value="$experience?->location" placeholder="Jakarta, Indonesia" />

                        <x-input name="start_date" type="month" label="Mulai" :value="$experience?->start_date?->format('Y-m')" required />
                        <div class="d-flex flex-column gap-2">
                            <x-input name="end_date" type="month" label="Selesai" :value="$experience?->end_date?->format('Y-m')" />
                            <label class="d-flex min-h-touch align-items-center gap-2 small">
                                <input type="checkbox" name="is_current" value="1" class="form-check-input mt-0 flex-shrink-0" data-disables="end_date" @checked($isCurrent)>
                                Masih berlangsung
                            </label>
                        </div>
                    </div>

                    <x-textarea name="description" label="Deskripsi pengalaman" :value="$experience?->description" placeholder="Merancang konsep antarmuka, membuat prototipe, dan mempresentasikan solusi bersama tim." hint="Maksimal 500 karakter." maxlength="500" />
                    <x-input name="link" type="url" label="Tautan proyek / portofolio (opsional)" :value="$experience?->link" placeholder="https://behance.net/janedoe/design-challenge" />

                    <x-button type="submit" variant="secondary" class="w-100">
                        {{ $editing ? 'Simpan perubahan' : 'Tambahkan pengalaman' }}
                    </x-button>
                </form>
            </div>

            <div class="col-xl-4 d-flex flex-column gap-4">
                <aside class="card card-body border-0 gap-3 bg-info-subtle p-4">
                    <h2 class="h5">Pengalamanmu punya cerita.</h2>
                    <p>Pengalaman organisasi, lomba, kepanitiaan, proyek kampus, dan kerja dapat kamu tambahkan di sini.</p>
                    <p>Setelah ditambahkan, pengalaman muncul di Edit profil. Kamu bisa mengubah atau menghapusnya kapan saja.</p>
                </aside>

                @if ($editing)
                    <form method="POST" action="{{ route('mahasiswa.pengalaman.destroy', $experience->id) }}" data-confirm="Hapus pengalaman {{ $experience->title }}?">
                        @csrf
                        @method('DELETE')
                        <x-button type="submit" variant="outline" class="w-100 text-danger">Hapus pengalaman ini</x-button>
                    </form>
                @endif
            </div>
        </div>
    </div>
@endsection
