{{-- Pesan sukses dari session('status'), mis. "Profil berhasil disimpan." --}}
@if (session('status'))
    <div role="status" {{ $attributes->class('flex items-center gap-3 rounded-12 border border-line bg-white p-4 text-15 text-ink') }}>
        <span class="flex size-6 shrink-0 items-center justify-center rounded-full bg-dark text-white">
            <x-icon name="check" class="size-3.5" />
        </span>
        {{ session('status') }}
    </div>
@endif
