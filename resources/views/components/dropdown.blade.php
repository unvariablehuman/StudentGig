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

<div @class(['dropdown', 'w-100' => $fill, 'w-100 w-md-auto min-w-0' => $block && ! $fill, 'd-inline-block' => ! $block && ! $fill]) data-dropdown data-js-only>
    <input type="hidden" name="{{ $name }}" value="{{ $selectedKey }}" {{ $attributes }}>

    <span id="{{ $id }}-label" class="visually-hidden">{{ $accessibleLabel }}</span>

    <button
        type="button"
        id="{{ $id }}-button"
        role="combobox"
        aria-haspopup="listbox"
        aria-expanded="false"
        aria-controls="{{ $id }}-list"
        aria-labelledby="{{ $id }}-label {{ $id }}-button"
        @class([
            // Di form: tinggi & sudut sama dengan komponen input. Di luar form: pill.
            'form-control d-flex align-items-center gap-2 text-start' => $fill,
            'btn btn-sm btn-outline-secondary rounded-pill' => ! $fill,
            'w-100 w-md-auto' => $block && ! $fill,
        ])
        data-dropdown-button
    >
        @if ($prefix)
            <span class="fw-normal text-body-secondary" aria-hidden="true">{{ $prefix }}</span>
        @endif
        <span @class(['flex-fill text-truncate text-start', 'fw-semibold' => ! $fill]) data-dropdown-value>{{ $options[$selectedKey] ?? '' }}</span>
        <x-icon name="chevron-down" class="text-primary" />
    </button>

    <ul
        id="{{ $id }}-list"
        role="listbox"
        aria-labelledby="{{ $id }}-label"
        tabindex="-1"
        @class([
            'dropdown-menu mt-2',
            'end-0' => $align === 'right',
        ])
        data-dropdown-list
    >
        @foreach ($options as $value => $text)
            <li
                id="{{ $id }}-option-{{ $loop->index }}"
                role="option"
                aria-selected="{{ (string) $value === $selectedKey ? 'true' : 'false' }}"
                data-value="{{ $value }}"
                class="dropdown-item d-flex align-items-center justify-content-between gap-3"
            >
                <span>{{ $text }}</span>
                <x-icon name="check" class="text-primary" />
            </li>
        @endforeach
    </ul>
</div>

<noscript>
    <label for="{{ $id }}-native" class="visually-hidden">{{ $accessibleLabel }}</label>
    <select
        id="{{ $id }}-native"
        name="{{ $name }}"
        @class([
            'form-select',
            'rounded-pill w-auto' => ! $fill && ! $block,
            'rounded-pill w-md-auto' => $block && ! $fill,
        ])
    >
        @foreach ($options as $value => $text)
            <option value="{{ $value }}" @selected((string) $value === $selectedKey)>{{ $prefix ? $prefix.' ' : '' }}{{ $text }}</option>
        @endforeach
    </select>
</noscript>
