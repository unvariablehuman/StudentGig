{{--
    Figma: Filter / Checkbox (29:380) — kotak 20px radius 8; dicentang = bg dark + ikon centang putih.
    Checkbox asli (bisa difokus & dibaca screen reader), tampilannya diganti lewat peer.

    Props: name (mis. "tipe[]"), value, label, checked
--}}
@props(['name', 'value', 'label', 'checked' => false])

<label {{ $attributes->class('group flex min-h-11 cursor-pointer items-center gap-3 lg:min-h-8') }}>
    <input type="checkbox" name="{{ $name }}" value="{{ $value }}" @checked($checked) class="peer sr-only" data-autosubmit>
    <span class="flex size-5 shrink-0 items-center justify-center rounded-8 border border-line bg-white text-white group-hover:border-dark peer-checked:border-dark peer-checked:bg-dark peer-focus-visible:outline-2 peer-focus-visible:outline-offset-2 peer-focus-visible:outline-dark">
        <x-icon name="check" class="size-3.5 opacity-0 group-has-[:checked]:opacity-100" />
    </span>
    <span class="text-14 font-medium text-ink lg:text-12">{{ $label }}</span>
</label>
