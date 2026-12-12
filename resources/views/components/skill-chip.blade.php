{{--
    Chip keahlian (Figma Profile / Selected skill 95:2079): nama (klik = ubah) + tombol × (hapus).
    Prop: skill (App\Models\Skill)
--}}
@props(['skill'])

<span {{ $attributes->class('skill-chip d-inline-flex align-items-center rounded-pill ps-3 small fw-semibold') }}>
    <a href="{{ route('mahasiswa.keahlian.edit', $skill->id) }}" class="rounded-pill py-1 link-body-emphasis" title="Ubah keahlian">
        {{ $skill->name }}
    </a>
    <form method="POST" action="{{ route('mahasiswa.keahlian.destroy', $skill->id) }}" class="d-flex">
        @csrf
        @method('DELETE')
        <button type="submit" class="btn btn-link rounded-circle p-0 ms-1 media media-sm" aria-label="Hapus keahlian {{ $skill->name }}">
            <x-icon name="close" />
        </button>
    </form>
</span>
