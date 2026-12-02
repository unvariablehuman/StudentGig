{{--
    Buat & Ubah lowongan — acuan Figma 11:114. Satu form untuk keduanya ($job null = buat).
    Field mengikuti yang tampil di Detail Lowongan. "Simpan draft" Figma diganti pilihan status Dibuka/Ditutup.
--}}
@extends('layouts.dashboard', ['role' => 'perusahaan', 'active' => 'lowongan'])

@php
    $editing = (bool) $job;
    $status = old('status', $job?->status ?? 'dibuka');
@endphp

@section('title', $editing ? 'Ubah lowongan' : 'Buat lowongan')

@section('content')
    <div class="flex flex-col gap-6">
        <header class="flex flex-col gap-4 md:flex-row md:items-center md:justify-between">
            <div class="flex flex-col gap-1">
                <h1 class="text-24 font-extrabold text-ink md:text-30">{{ $editing ? 'Ubah lowongan' : 'Buat lowongan baru' }}</h1>
                <p class="text-15 text-muted">Peluang yang jelas membantu kamu menemukan kandidat yang tepat.</p>
            </div>
            <x-button variant="outline" :href="route('perusahaan.lowongan.index')" class="w-full md:w-auto">
                <x-icon name="arrow-left" class="h-2.5 w-3 shrink-0" />
                Kembali
            </x-button>
        </header>

        <div class="grid grid-cols-1 items-start gap-6 xl:grid-cols-[minmax(0,1fr)_22rem]">
            <form
                method="POST"
                action="{{ $editing ? route('perusahaan.lowongan.update', $job) : route('perusahaan.lowongan.store') }}"
                class="flex flex-col gap-8 rounded-16 border border-line bg-white p-6"
                novalidate
            >
                @csrf
                @if ($editing) @method('PUT') @endif

                {{-- 01 Informasi pekerjaan --}}
                <fieldset class="flex flex-col gap-5">
                    <legend class="mb-5 text-20 font-bold text-ink">01 · Informasi pekerjaan</legend>
                    <x-input name="title" label="Judul pekerjaan" :value="$job?->title" placeholder="Contoh: Junior UI/UX Designer" maxlength="100" required />

                    <div class="grid gap-5 md:grid-cols-2">
                        @foreach ([
                            'type' => ['Tipe pekerjaan', \App\Models\JobPosting::TYPES, 'part-time'],
                            'work_mode' => ['Sistem kerja', \App\Models\JobPosting::WORK_MODES, 'remote'],
                            'category' => ['Bidang', \App\Models\JobPosting::CATEGORIES, 'desain'],
                        ] as $field => [$fieldLabel, $options, $default])
                            <div class="flex flex-col gap-2">
                                <span class="text-14 font-semibold text-ink" aria-hidden="true">{{ $fieldLabel }}</span>
                                <x-dropdown :name="$field" :label="$fieldLabel" fill :options="$options" :selected="old($field, $job?->{$field} ?? $default)" />
                                @error($field)
                                    <p class="text-13 font-semibold text-danger">{{ $message }}</p>
                                @enderror
                            </div>
                        @endforeach
                        <x-input name="location" label="Lokasi" :value="$job?->location" placeholder="Jakarta" maxlength="100" required />
                    </div>

                    <div class="flex flex-col gap-3 rounded-12 bg-soft p-4">
                        <p class="text-14 font-semibold text-ink">Kompensasi</p>
                        <p class="-mt-2 text-13 text-muted">Isi gaji minimum saja untuk nominal tetap, atau minimum & maksimum untuk rentang. Kosongkan semua kalau dibicarakan langsung.</p>
                        <div class="grid gap-5 md:grid-cols-3">
                            <x-input name="salary_min" type="number" label="Gaji minimum (Rp)" :value="$job?->salary_min" placeholder="2500000" min="0" step="50000" inputmode="numeric" />
                            <x-input name="salary_max" type="number" label="Gaji maksimum (Rp)" :value="$job?->salary_max" placeholder="4000000" min="0" step="50000" inputmode="numeric" />
                            <div class="flex flex-col gap-2">
                                <span class="text-14 font-semibold text-ink" aria-hidden="true">Periode</span>
                                <x-dropdown name="salary_period" label="Periode gaji" fill :options="['' => 'Pilih periode'] + \App\Models\JobPosting::SALARY_PERIODS" :selected="old('salary_period', $job?->salary_period)" />
                                @error('salary_period')
                                    <p class="text-13 font-semibold text-danger">{{ $message }}</p>
                                @enderror
                            </div>
                        </div>
                    </div>

                    <x-input name="hours_per_week" label="Jam kerja" :value="$job?->hours_per_week" placeholder="Contoh: 15–20 jam / minggu" hint="Opsional. Tulis seperti yang ingin tampil di lowongan." maxlength="50" />
                </fieldset>

                {{-- 02 Deskripsi & persyaratan --}}
                <fieldset class="flex flex-col gap-5">
                    <legend class="mb-5 text-20 font-bold text-ink">02 · Deskripsi & persyaratan</legend>
                    <x-textarea name="description" label="Deskripsi pekerjaan" :value="$job?->description" placeholder="Jelaskan tujuan peran ini dan suasana kerjanya." maxlength="2000" required />
                    <x-textarea name="responsibilities" label="Tanggung jawab" :value="$job?->responsibilities" placeholder="Contoh: Membuat wireframe dan UI di Figma." hint="Satu poin per baris." maxlength="2000" />
                    <x-textarea name="requirements" label="Persyaratan kandidat" :value="$job?->requirements" placeholder="Contoh: Mahasiswa aktif DKV atau bidang terkait." hint="Satu poin per baris." maxlength="2000" />
                    <x-input name="skills" label="Keahlian yang dibutuhkan" :value="$job?->skills" placeholder="Figma, UI Design, UX Research" hint="Pisahkan dengan koma." maxlength="255" />
                </fieldset>

                {{-- 03 Status --}}
                <fieldset class="flex flex-col gap-3">
                    <legend class="mb-3 text-20 font-bold text-ink">03 · Status</legend>
                    <div class="grid gap-3 md:grid-cols-2">
                        @foreach (['dibuka' => ['Dibuka', 'Langsung tampil di Cari Lowongan dan bisa dilamar.'], 'ditutup' => ['Ditutup', 'Disimpan dulu, belum tampil ke mahasiswa.']] as $value => [$statusLabel, $statusHint])
                            <label class="flex cursor-pointer items-start gap-3 rounded-12 border border-line p-4 hover:border-dark has-[:checked]:border-dark has-[:checked]:bg-soft has-[:focus-visible]:outline-2 has-[:focus-visible]:outline-offset-2 has-[:focus-visible]:outline-dark">
                                <input type="radio" name="status" value="{{ $value }}" class="mt-1 size-4 accent-dark" @checked($status === $value)>
                                <span class="flex flex-col gap-0.5">
                                    <span class="text-15 font-bold text-ink">{{ $statusLabel }}</span>
                                    <span class="text-14 text-muted">{{ $statusHint }}</span>
                                </span>
                            </label>
                        @endforeach
                    </div>
                    @error('status')
                        <p class="text-13 font-semibold text-danger">{{ $message }}</p>
                    @enderror
                </fieldset>

                <div class="flex flex-col gap-3 border-t border-line pt-6 sm:flex-row">
                    <x-button type="submit" variant="secondary" class="w-full sm:w-auto">
                        {{ $editing ? 'Simpan perubahan' : 'Simpan lowongan' }}
                        <x-icon name="arrow-up-right" class="size-2.5 shrink-0" />
                    </x-button>
                    <x-button variant="outline" :href="route('perusahaan.lowongan.index')" class="w-full sm:w-auto">Batal</x-button>
                </div>
            </form>

            {{-- Tips (Figma "Recruitment tips") --}}
            <aside class="flex flex-col gap-4 rounded-16 bg-aqua p-6">
                <h2 class="text-20 font-bold text-ink">Lowongan yang baik mengundang talenta baik.</h2>
                <ol class="flex flex-col gap-3">
                    @foreach (['Gunakan judul posisi yang jelas.', 'Cantumkan kompensasi dan jam kerja.', 'Tulis skill yang benar-benar dibutuhkan.', 'Sediakan ruang belajar untuk mahasiswa.'] as $tip)
                        <li class="flex gap-3 text-15 text-ink">
                            <span class="w-6 shrink-0 font-bold text-dark">{{ str_pad($loop->iteration, 2, '0', STR_PAD_LEFT) }}</span>
                            {{ $tip }}
                        </li>
                    @endforeach
                </ol>
            </aside>
        </div>
    </div>
@endsection
