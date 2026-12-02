{{--
    Dropdown custom berbentuk pill (bukan dari Figma; menggantikan teks "… ⌄").
    Pola WAI-ARIA "select-only combobox": tombol role="combobox" + daftar role="listbox".
    Chevron berputar saat terbuka. Nilai dikirim lewat input hidden, jadi tetap bagian dari <form>.
    Perilaku (buka/tutup, keyboard, klik di luar) ada di resources/js/app.js → initDropdown().

    Props:
    - name, options (['value' => 'Label']), selected
    - prefix : teks kecil di depan (mis. "Urutkan:")
    - label  : label untuk screen reader
    - block  : true = lebar penuh di mobile (mis. bar pencarian)
    - fill   : true = selalu selebar kolomnya (untuk field di dalam form)
    - align  : 'left' | 'right' (posisi daftar)
    - id     : dasar id elemen (default dari name); wajib unik kalau ada beberapa dropdown dengan name yang sama
    Atribut lain (mis. data-autosubmit) diteruskan ke input hidden.

    Tanpa JavaScript: dropdown custom disembunyikan (data-js-only, lihat layouts/base) dan diganti <select> biasa
    di dalam noscript. Select ini ada SETELAH input hidden dengan name yang sama, jadi nilainya yang dipakai PHP.
--}}
@props(['name', 'options' => [], 'selected' => null, 'prefix' => null, 'label' => null, 'block' => false, 'fill' => false, 'align' => 'left', 'id' => null])

@php
    $id = 'dropdown-'.($id ?? $name);
    $selectedKey = array_key_exists((string) $selected, $options) ? (string) $selected : (string) array_key_first($options);
    $accessibleLabel = $label ?? rtrim((string) $prefix, ':');
@endphp

<div @class(['relative', 'w-full' => $fill, 'w-full md:w-auto' => $block && ! $fill, 'inline-block' => ! $block && ! $fill]) data-dropdown data-js-only>
    <input type="hidden" name="{{ $name }}" value="{{ $selectedKey }}" {{ $attributes }}>

    <span id="{{ $id }}-label" class="sr-only">{{ $accessibleLabel }}</span>

    <button
        type="button"
        id="{{ $id }}-button"
        role="combobox"
        aria-haspopup="listbox"
        aria-expanded="false"
        aria-controls="{{ $id }}-list"
        aria-labelledby="{{ $id }}-label {{ $id }}-button"
        @class([
            'group inline-flex items-center gap-1.5 border border-line bg-white text-14',
            'hover:border-dark hover:bg-soft aria-expanded:border-dark aria-expanded:bg-soft',
            'focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-dark',
            // Di form: tinggi & sudut sama dengan komponen input. Di luar form: pill.
            'h-12 w-full rounded-8 px-3 text-16 md:text-15' => $fill,
            'h-11 rounded-full px-4' => ! $fill,
            'w-full md:w-auto' => $block && ! $fill,
        ])
        data-dropdown-button
    >
        @if ($prefix)
            <span class="shrink-0 text-muted" aria-hidden="true">{{ $prefix }}</span>
        @endif
        <span @class(['min-w-0 flex-1 truncate text-left text-ink', 'font-semibold md:flex-none' => ! $fill]) data-dropdown-value>{{ $options[$selectedKey] ?? '' }}</span>
        <x-icon name="chevron-down" class="size-3.5 shrink-0 text-dark transition-transform duration-160 group-aria-expanded:rotate-180 motion-reduce:transition-none" />
    </button>

    <ul
        id="{{ $id }}-list"
        role="listbox"
        aria-labelledby="{{ $id }}-label"
        tabindex="-1"
        @class([
            'absolute z-30 mt-2 hidden max-h-72 min-w-full overflow-y-auto rounded-16 border border-line bg-white p-1.5',
            'left-0' => $align === 'left',
            'right-0' => $align === 'right',
        ])
        data-dropdown-list
    >
        @foreach ($options as $value => $text)
            <li
                id="{{ $id }}-option-{{ $loop->index }}"
                role="option"
                aria-selected="{{ (string) $value === $selectedKey ? 'true' : 'false' }}"
                data-value="{{ $value }}"
                class="group flex cursor-pointer items-center justify-between gap-4 rounded-12 px-3 py-2.5 text-14 whitespace-nowrap text-ink hover:bg-soft data-active:bg-soft aria-selected:font-semibold"
            >
                <span>{{ $text }}</span>
                <x-icon name="check" class="size-3.5 shrink-0 text-dark invisible group-aria-selected:visible" />
            </li>
        @endforeach
    </ul>
</div>

<noscript>
    <label for="{{ $id }}-native" class="sr-only">{{ $accessibleLabel }}</label>
    <select
        id="{{ $id }}-native"
        name="{{ $name }}"
        @class([
            'border border-line bg-white text-ink focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-dark',
            'h-12 w-full rounded-8 px-3 text-16 md:text-15' => $fill,
            'h-11 rounded-full px-4 text-16 md:text-14' => ! $fill,
            'w-full md:w-auto' => $block && ! $fill,
        ])
    >
        @foreach ($options as $value => $text)
            <option value="{{ $value }}" @selected((string) $value === $selectedKey)>{{ $prefix ? $prefix.' ' : '' }}{{ $text }}</option>
        @endforeach
    </select>
</noscript>
