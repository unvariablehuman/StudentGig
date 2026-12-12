{{-- Pesan sukses dari session('status'), mis. "Profil berhasil disimpan." --}}
@if (session('status'))
    <div role="status" {{ $attributes->class('alert alert-success d-flex align-items-center gap-3') }}>
        <span class="media media-xs rounded-circle bg-primary text-white">
            <x-icon name="check" />
        </span>
        {{ session('status') }}
    </div>
@endif
