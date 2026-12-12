{{-- Ubah keahlian (bagian dari CRUD keahlian; tidak ada frame khusus di Figma). --}}
@extends('layouts.dashboard', ['role' => 'mahasiswa', 'active' => 'profil'])

@section('title', 'Ubah keahlian')

@section('content')
    <div class="col-lg-9 col-xl-7 d-flex flex-column gap-4">
        <header class="d-flex flex-column gap-1">
            <h1>Ubah keahlian</h1>
            <p class="text-body-secondary">Perbaiki nama keahlian yang tampil di profilmu.</p>
        </header>

        <form method="POST" action="{{ route('mahasiswa.keahlian.update', $skill->id) }}" class="card card-body gap-4 p-4" novalidate>
            @csrf
            @method('PUT')
            <x-input name="name" label="Nama keahlian" :value="$skill->name" maxlength="50" required autofocus />
            <div class="d-flex flex-column gap-3 flex-sm-row">
                <x-button type="submit" variant="secondary" class="w-100 w-sm-auto">Simpan perubahan</x-button>
                <x-button variant="outline" :href="route('mahasiswa.keahlian.index')" class="w-100 w-sm-auto">Batal</x-button>
            </div>
        </form>

        <form method="POST" action="{{ route('mahasiswa.keahlian.destroy', $skill->id) }}" data-confirm="Hapus keahlian {{ $skill->name }}?">
            @csrf
            @method('DELETE')
            <x-button type="submit" variant="ghost" class="px-0 text-danger">Hapus keahlian ini</x-button>
        </form>
    </div>
@endsection
