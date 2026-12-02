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
    <ul class="flex flex-wrap gap-2">
        @foreach ($tabs as $value => [$text, $count])
            @php $isActive = (string) ($active ?? '') === (string) $value; @endphp
            <li>
                <a
                    href="{{ $url($value === '' ? null : (string) $value) }}"
                    @if ($isActive) aria-current="page" @endif
                    @class([
                        'inline-flex h-11 items-center gap-2 rounded-full border px-4 text-14 font-semibold',
                        'focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-dark',
                        'border-aqua bg-aqua text-ink' => $isActive,
                        'border-line bg-white text-ink hover:border-dark hover:bg-soft' => ! $isActive,
                    ])
                >
                    {{ $text }}
                    <span @class(['rounded-full px-2 text-13', 'bg-white text-ink' => $isActive, 'bg-soft text-dark' => ! $isActive])>{{ $count }}</span>
                </a>
            </li>
        @endforeach
    </ul>
</nav>
