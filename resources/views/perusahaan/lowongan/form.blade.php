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
    <div class="d-flex flex-column gap-4">
        <header class="d-flex flex-column gap-3 flex-md-row align-items-md-center justify-content-md-between">
            <div class="d-flex flex-column gap-1">
                <h1>{{ $editing ? 'Ubah lowongan' : 'Buat lowongan baru' }}</h1>
                <p class="text-body-secondary">Peluang yang jelas membantu kamu menemukan kandidat yang tepat.</p>
            </div>
            <x-button variant="outline" :href="route('perusahaan.lowongan.index')" class="w-100 w-md-auto">
                <x-icon name="arrow-left" />
                Kembali
            </x-button>
        </header>

        <div class="row align-items-start g-4">
            <div class="col-xl-8">
                <form
                    method="POST"
                    action="{{ $editing ? route('perusahaan.lowongan.update', $job) : route('perusahaan.lowongan.store') }}"
                    class="card card-body gap-4 p-4"
                    novalidate
                >
                    @csrf
                    @if ($editing) @method('PUT') @endif

                    {{-- 01 Informasi pekerjaan --}}
                    <fieldset class="d-flex flex-column gap-4">
                        <legend class="h5">01 · Informasi pekerjaan</legend>
                        <x-input name="title" label="Judul pekerjaan" :value="$job?->title" placeholder="Contoh: Junior UI/UX Designer" maxlength="100" required />

                        <div class="row row-cols-1 row-cols-md-2 g-3">
                            @foreach ([
                                'type' => ['Tipe pekerjaan', \App\Models\JobPosting::TYPES, 'part-time'],
                                'work_mode' => ['Sistem kerja', \App\Models\JobPosting::WORK_MODES, 'remote'],
                                'category' => ['Bidang', \App\Models\JobPosting::CATEGORIES, 'desain'],
                            ] as $field => [$fieldLabel, $options, $default])
                                <div>
                                    <span class="form-label d-block" aria-hidden="true">{{ $fieldLabel }}</span>
                                    <x-dropdown :name="$field" :label="$fieldLabel" fill :options="$options" :selected="old($field, $job?->{$field} ?? $default)" />
                                    @error($field)
                                        <p class="invalid-feedback d-block fw-semibold">{{ $message }}</p>
                                    @enderror
                                </div>
                            @endforeach
                            <x-input name="location" label="Lokasi" :value="$job?->location" placeholder="Jakarta" maxlength="100" required />
                        </div>

                        <div class="d-flex flex-column gap-3 rounded-3 bg-light p-3">
                            <p class="small fw-semibold">Kompensasi</p>
                            <p class="small text-body-secondary">Isi gaji minimum saja untuk nominal tetap, atau minimum & maksimum untuk rentang. Kosongkan semua kalau dibicarakan langsung.</p>
                            <div class="row row-cols-1 row-cols-md-3 g-3">
                                <x-input name="salary_min" type="number" label="Gaji minimum (Rp)" :value="$job?->salary_min" placeholder="2500000" min="0" step="50000" inputmode="numeric" />
                                <x-input name="salary_max" type="number" label="Gaji maksimum (Rp)" :value="$job?->salary_max" placeholder="4000000" min="0" step="50000" inputmode="numeric" />
                                <div>
                                    <span class="form-label d-block" aria-hidden="true">Periode</span>
                                    <x-dropdown name="salary_period" label="Periode gaji" fill :options="['' => 'Pilih periode'] + \App\Models\JobPosting::SALARY_PERIODS" :selected="old('salary_period', $job?->salary_period)" />
                                    @error('salary_period')
                                        <p class="invalid-feedback d-block fw-semibold">{{ $message }}</p>
                                    @enderror
                                </div>
                            </div>
                        </div>

                        <x-input name="hours_per_week" label="Jam kerja" :value="$job?->hours_per_week" placeholder="Contoh: 15–20 jam / minggu" hint="Opsional. Tulis seperti yang ingin tampil di lowongan." maxlength="50" />
                    </fieldset>

                    {{-- 02 Deskripsi & persyaratan --}}
                    <fieldset class="d-flex flex-column gap-4">
                        <legend class="h5">02 · Deskripsi & persyaratan</legend>
                        <x-textarea name="description" label="Deskripsi pekerjaan" :value="$job?->description" placeholder="Jelaskan tujuan peran ini dan suasana kerjanya." maxlength="2000" required />
                        <x-textarea name="responsibilities" label="Tanggung jawab" :value="$job?->responsibilities" placeholder="Contoh: Membuat wireframe dan UI di Figma." hint="Satu poin per baris." maxlength="2000" />
                        <x-textarea name="requirements" label="Persyaratan kandidat" :value="$job?->requirements" placeholder="Contoh: Mahasiswa aktif DKV atau bidang terkait." hint="Satu poin per baris." maxlength="2000" />
                        <x-input name="skills" label="Keahlian yang dibutuhkan" :value="$job?->skills" placeholder="Figma, UI Design, UX Research" hint="Pisahkan dengan koma." maxlength="255" />
                    </fieldset>

                    {{-- 03 Status --}}
                    <fieldset class="d-flex flex-column gap-3">
                        <legend class="h5">03 · Status</legend>
                        <div class="row row-cols-1 row-cols-md-2 g-3">
                            @foreach (['dibuka' => ['Dibuka', 'Langsung tampil di Cari Lowongan dan bisa dilamar.'], 'ditutup' => ['Ditutup', 'Disimpan dulu, belum tampil ke mahasiswa.']] as $value => [$statusLabel, $statusHint])
                                <div class="col">
                                    <label class="option-card d-flex align-items-start gap-3 h-100 rounded-3 border p-3">
                                        <input type="radio" name="status" value="{{ $value }}" class="form-check-input mt-1 flex-shrink-0" @checked($status === $value)>
                                        <span class="d-flex flex-column gap-0">
                                            <span class="fw-bold">{{ $statusLabel }}</span>
                                            <span class="small text-body-secondary">{{ $statusHint }}</span>
                                        </span>
                                    </label>
                                </div>
                            @endforeach
                        </div>
                        @error('status')
                            <p class="invalid-feedback d-block fw-semibold">{{ $message }}</p>
                        @enderror
                    </fieldset>

                    <div class="d-flex flex-column gap-3 border-top pt-4 flex-sm-row">
                        <x-button type="submit" variant="secondary" class="w-100 w-sm-auto">
                            {{ $editing ? 'Simpan perubahan' : 'Simpan lowongan' }}
                            <x-icon name="arrow-up-right" />
                        </x-button>
                        <x-button variant="outline" :href="route('perusahaan.lowongan.index')" class="w-100 w-sm-auto">Batal</x-button>
                    </div>
                </form>
            </div>

            {{-- Tips (Figma "Recruitment tips") --}}
            <div class="col-xl-4">
                <aside class="card card-body border-0 gap-3 bg-info-subtle p-4">
                    <h2 class="h5">Lowongan yang baik mengundang talenta baik.</h2>
                    <ol class="list-unstyled d-flex flex-column gap-3">
                        @foreach (['Gunakan judul posisi yang jelas.', 'Cantumkan kompensasi dan jam kerja.', 'Tulis skill yang benar-benar dibutuhkan.', 'Sediakan ruang belajar untuk mahasiswa.'] as $tip)
                            <li class="d-flex gap-3">
                                <span class="flex-shrink-0 fw-bold text-primary">{{ str_pad($loop->iteration, 2, '0', STR_PAD_LEFT) }}</span>
                                {{ $tip }}
                            </li>
                        @endforeach
                    </ol>
                </aside>
            </div>
        </div>
    </div>
@endsection
