{{--
    Figma: Badge (11:68) — pill tinggi 30, min lebar 100, teks 11 bold.
    tone (semua dari token yang ada, kontras sudah dicek AA):
    - 'default' : soft + dark   (Figma: Part-time, Freelance, Remote, skill, Dibuka, Ditinjau)   5,82
    - 'accent'  : amber + ink   (status lamaran "Baru")                                          6,71
    - 'strong'  : dark + white  (status lamaran "Shortlist")                                     6,35
    - 'mint'    : mint + ink    (status lamaran "Wawancara")                                     6,39
    - 'aqua'    : aqua + ink    (status lamaran "Diterima")                                      9,06
    - 'closed'  : line + ink    (status lowongan "Ditutup", status lamaran "Tidak lanjut")       9,60
--}}
@props(['tone' => 'default'])

<span {{ $attributes->class([
    'inline-flex h-7.5 min-w-25 shrink-0 items-center justify-center rounded-full px-3 text-12 font-bold whitespace-nowrap md:text-11',
    match ($tone) {
        'accent' => 'bg-amber text-ink',
        'strong' => 'bg-dark text-white',
        'mint' => 'bg-mint text-ink',
        'aqua' => 'bg-aqua text-ink',
        'closed' => 'bg-line text-ink',
        default => 'bg-soft text-dark',
    },
]) }}>{{ $slot }}</span>
