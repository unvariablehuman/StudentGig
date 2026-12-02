{{-- Ubah keahlian (bagian dari CRUD keahlian; tidak ada frame khusus di Figma). --}}
@extends('layouts.dashboard', ['role' => 'mahasiswa', 'active' => 'profil'])

@section('title', 'Ubah keahlian')

@section('content')
    <div class="flex max-w-140 flex-col gap-6">
        <header class="flex flex-col gap-1">
            <h1 class="text-24 font-extrabold text-ink md:text-30">Ubah keahlian</h1>
            <p class="text-15 text-muted">Perbaiki nama keahlian yang tampil di profilmu.</p>
        </header>

        <form method="POST" action="{{ route('mahasiswa.keahlian.update', $skill->id) }}" class="flex flex-col gap-5 rounded-16 border border-line bg-white p-6" novalidate>
            @csrf
            @method('PUT')
            <x-input name="name" label="Nama keahlian" :value="$skill->name" maxlength="50" required autofocus />
            <div class="flex flex-col gap-3 sm:flex-row">
                <x-button type="submit" variant="secondary" class="w-full sm:w-auto">Simpan perubahan</x-button>
                <x-button variant="outline" :href="route('mahasiswa.keahlian.index')" class="w-full sm:w-auto">Batal</x-button>
            </div>
        </form>

        <form method="POST" action="{{ route('mahasiswa.keahlian.destroy', $skill->id) }}" data-confirm="Hapus keahlian {{ $skill->name }}?">
            @csrf
            @method('DELETE')
            <x-button type="submit" variant="ghost" class="-ml-6 text-danger!">Hapus keahlian ini</x-button>
        </form>
    </div>
@endsection
