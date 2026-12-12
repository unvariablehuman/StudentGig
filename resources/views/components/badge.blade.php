{{--
    Figma: Badge (11:68) — pill tinggi 30, min lebar 100, teks 11 bold.
    tone (semua dari token yang ada, kontras sudah dicek AA):
    - 'default' : soft + dark   (Figma: Part-time, Freelance, Remote, skill, Dibuka, Ditinjau)   5,82
    - 'accent'  : amber + ink   (status lamaran "Baru")                                          6,71
    - 'strong'  : dark + white  (status lamaran "Shortlist")                                     6,35
    - 'mint'    : mint + ink    (status lamaran "Wawancara")                                     6,39
    - 'aqua'    : aqua + ink    (status lamaran "Diterima")                                      9,06
    - 'closed'  : line + ink    (status lowongan "Ditutup", status lamaran "Tidak lanjut")       9,60
    - 'surface' : white + dark  (label peran di atas latar soft, mis. halaman Masuk/Daftar)       6,35
--}}
@props(['tone' => 'default'])

<span {{ $attributes->class([
    'badge rounded-pill flex-shrink-0',
    match ($tone) {
        'accent' => 'bg-warning text-body',
        'strong' => 'bg-primary text-white',
        'mint' => 'bg-info text-body',
        'aqua' => 'bg-info-subtle text-body',
        'closed' => 'bg-secondary-subtle text-body',
        'surface' => 'bg-white text-primary',
        default => 'bg-light text-primary',
    },
]) }}>{{ $slot }}</span>
