{{--
    Tab filter sederhana berupa link (dipakai di Lamaran saya & Kelola lowongan).
    Props:
    - tabs   : [nilai => [label, jumlah]]  — nilai '' = semua
    - active : nilai aktif (null/'' = semua)
    - url    : closure fn (?string $nilai) => string
    - label  : aria-label navigasi
--}}
@props(['tabs', 'active' => null, 'url', 'label' => 'Filter'])

<nav aria-label="{{ $label }}" {{ $attributes }}>
    <ul class="nav nav-pills gap-2">
        @foreach ($tabs as $value => [$text, $count])
            @php $isActive = (string) ($active ?? '') === (string) $value; @endphp
            <li class="nav-item">
                <a
                    href="{{ $url($value === '' ? null : (string) $value) }}"
                    @if ($isActive) aria-current="page" @endif
                    @class([
                        'nav-link d-inline-flex align-items-center gap-2 min-h-touch border',
                        'active' => $isActive,
                        'bg-white' => ! $isActive,
                    ])
                >
                    {{ $text }}
                    <span @class(['rounded-pill px-2 small', 'bg-white' => $isActive, 'bg-light text-primary' => ! $isActive])>{{ $count }}</span>
                </a>
            </li>
        @endforeach
    </ul>
</nav>
