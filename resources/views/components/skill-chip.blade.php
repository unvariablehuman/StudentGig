{{--
    Chip keahlian (Figma Profile / Selected skill 95:2079): nama (klik = ubah) + tombol × (hapus).
    Prop: skill (App\Models\Skill)
--}}
@props(['skill'])

<span {{ $attributes->class('inline-flex h-9 items-center rounded-full bg-aqua pl-3 text-14 font-semibold text-ink') }}>
    <a href="{{ route('mahasiswa.keahlian.edit', $skill->id) }}" class="rounded-full py-1 hover:underline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-dark" title="Ubah keahlian">
        {{ $skill->name }}
    </a>
    <form method="POST" action="{{ route('mahasiswa.keahlian.destroy', $skill->id) }}" class="contents">
        @csrf
        @method('DELETE')
        <button type="submit" class="ml-1 flex size-9 items-center justify-center rounded-full text-dark hover:bg-mint focus-visible:outline-2 focus-visible:outline-offset-[-2px] focus-visible:outline-dark" aria-label="Hapus keahlian {{ $skill->name }}">
            <x-icon name="close" class="size-2.5" />
        </button>
    </form>
</span>
