{{--
    Figma: Filter / Checkbox (29:380). Checkbox asli, jadi bisa difokus & dibaca screen reader.

    Props: name (mis. "tipe[]"), value, label, checked
--}}
@props(['name', 'value', 'label', 'checked' => false])

<label {{ $attributes->class('form-check d-flex align-items-center gap-2 mb-0 py-2') }}>
    <input type="checkbox" name="{{ $name }}" value="{{ $value }}" @checked($checked) class="form-check-input mt-0" data-autosubmit>
    <span class="form-check-label fw-medium">{{ $label }}</span>
</label>
