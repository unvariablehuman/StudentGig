import 'bootstrap';
import './bootstrap';

/*
 * Toggle panel sederhana (menu navbar mobile & drawer sidebar), tanpa animasi.
 * Pemakaian: <button data-toggle="id-target">. Tambah data-toggle-close untuk tombol yang hanya menutup.
 * Untuk target "sidebar", overlay #sidebar-overlay ikut dibuka/ditutup.
 */
function setOpen(id, open) {
    const target = document.getElementById(id);
    if (!target) return;

    target.classList.toggle('d-none', !open);
    target.classList.toggle('d-flex', open);
    if (id === 'sidebar') {
        document.getElementById('sidebar-overlay')?.classList.toggle('d-none', !open);
    }

    document
        .querySelectorAll(`[data-toggle="${id}"][aria-expanded]`)
        .forEach((btn) => btn.setAttribute('aria-expanded', String(open)));
}

document.addEventListener('click', (event) => {
    const trigger = event.target.closest('[data-toggle]');
    if (!trigger) return;

    const id = trigger.dataset.toggle;
    const target = document.getElementById(id);
    if (!target) return;

    const isOpen = !target.classList.contains('d-none');
    setOpen(id, trigger.hasAttribute('data-toggle-close') ? false : !isOpen);
});

/*
 * Beranda: "Mint spotlight" (Figma Beranda / Spotlight 51:826).
 * Area dibagi grid 3 kolom × 4 baris; spotlight 900px berpindah ke tengah sel yang ditunjuk kursor
 * (transisi 160ms), dan hilang saat kursor keluar. Hanya untuk mouse, bukan sentuhan.
 */
document.querySelectorAll('[data-spotlight]').forEach((area) => {
    const light = area.querySelector('[data-spotlight-light]');
    if (!light) return;
    const half = light.offsetWidth / 2 || 450;

    // Posisi awal (Off): di tengah area, seperti varian Position=Off di Figma.
    const center = () => {
        light.style.transform = `translate(${area.clientWidth / 2 - half}px, ${area.clientHeight / 2 - half}px)`;
    };
    center();
    window.addEventListener('resize', center);

    area.addEventListener('pointermove', (event) => {
        if (event.pointerType !== 'mouse') return;
        const rect = area.getBoundingClientRect();
        const cellW = rect.width / 3;
        const cellH = rect.height / 4;
        const col = Math.min(2, Math.floor((event.clientX - rect.left) / cellW));
        const row = Math.min(3, Math.floor((event.clientY - rect.top) / cellH));
        const x = (col + 0.5) * cellW - half;
        const y = (row + 0.5) * cellH - half;
        light.style.transform = `translate(${x}px, ${y}px)`;
        light.style.opacity = '1';
    });

    area.addEventListener('pointerleave', () => {
        light.style.opacity = '0';
    });
});

/*
 * Dropdown custom (components/dropdown.blade.php) — pola WAI-ARIA "select-only combobox".
 * Fokus tetap di tombol; opsi aktif ditandai lewat aria-activedescendant.
 */
function initDropdown(root) {
    const button = root.querySelector('[data-dropdown-button]');
    const list = root.querySelector('[data-dropdown-list]');
    const input = root.querySelector('input[type="hidden"]');
    const valueEl = root.querySelector('[data-dropdown-value]');
    const options = [...list.querySelectorAll('[role="option"]')];
    let active = -1;

    const selectedIndex = () => Math.max(0, options.findIndex((o) => o.getAttribute('aria-selected') === 'true'));
    const isOpen = () => button.getAttribute('aria-expanded') === 'true';

    const setActive = (index) => {
        active = Math.min(Math.max(index, 0), options.length - 1);
        options.forEach((o, i) => o.toggleAttribute('data-active', i === active));
        button.setAttribute('aria-activedescendant', options[active].id);
        options[active].scrollIntoView({ block: 'nearest' });
    };

    const open = () => {
        list.classList.add('show');
        button.setAttribute('aria-expanded', 'true');
        setActive(selectedIndex());
    };

    const close = () => {
        list.classList.remove('show');
        button.setAttribute('aria-expanded', 'false');
        button.removeAttribute('aria-activedescendant');
        options.forEach((o) => o.removeAttribute('data-active'));
    };

    const select = (index) => {
        const option = options[index];
        const changed = input.value !== option.dataset.value;
        options.forEach((o, i) => o.setAttribute('aria-selected', String(i === index)));
        input.value = option.dataset.value;
        valueEl.textContent = option.textContent.trim();
        close();
        button.focus();
        if (changed) input.dispatchEvent(new Event('change', { bubbles: true }));
    };

    // Pilih nilai tanpa memicu "change" (dipakai saat konfirmasi dibatalkan): root.dispatchEvent(new CustomEvent('dropdown:set', { detail: 'nilai' }))
    root.addEventListener('dropdown:set', (event) => {
        const index = options.findIndex((o) => o.dataset.value === String(event.detail ?? ''));
        if (index < 0) return;
        options.forEach((o, i) => o.setAttribute('aria-selected', String(i === index)));
        input.value = options[index].dataset.value;
        valueEl.textContent = options[index].textContent.trim();
    });

    button.addEventListener('click', () => (isOpen() ? close() : open()));

    button.addEventListener('keydown', (event) => {
        const keys = {
            ArrowDown: () => (isOpen() ? setActive(active + 1) : open()),
            ArrowUp: () => (isOpen() ? setActive(active - 1) : open()),
            Home: () => isOpen() && setActive(0),
            End: () => isOpen() && setActive(options.length - 1),
            Enter: () => (isOpen() ? select(active) : open()),
            ' ': () => (isOpen() ? select(active) : open()),
            Escape: () => isOpen() && close(),
        };
        if (event.key === 'Tab') return close();
        if (!keys[event.key]) return;
        event.preventDefault();
        keys[event.key]();
    });

    options.forEach((option, index) => {
        option.addEventListener('click', () => select(index));
        option.addEventListener('mousemove', () => active !== index && setActive(index));
    });

    document.addEventListener('click', (event) => {
        if (isOpen() && !root.contains(event.target)) close();
    });
}

document.querySelectorAll('[data-dropdown]').forEach(initDropdown);

/*
 * Cari Lowongan: filter & urutan langsung diterapkan saat diubah (seperti di Figma).
 * Di bawah lg, checkbox menunggu tombol "Terapkan filter" supaya panel tidak tertutup tiap klik.
 */
document.addEventListener('change', (event) => {
    const field = event.target.closest('[data-autosubmit]');
    const form = field?.closest('[data-filter-form]');
    if (!form) return;

    const isCheckbox = field.type === 'checkbox';
    if (isCheckbox && !window.matchMedia('(min-width: 992px)').matches) return;

    form.requestSubmit();
});

/* Input file custom: tampilkan nama file terpilih di elemen data-file-name="id" */
document.addEventListener('change', (event) => {
    const input = event.target.closest?.('input[type="file"][data-file-name]');
    if (!input) return;
    const label = document.getElementById(input.dataset.fileName);
    if (label) label.textContent = input.files[0]?.name ?? 'Belum ada file dipilih';
});

/* Konfirmasi sebelum aksi menghapus: <form data-confirm="Hapus ...?"> */
document.addEventListener('submit', (event) => {
    const message = event.target.dataset?.confirm;
    if (message && !window.confirm(message)) event.preventDefault();
});

/*
 * Konfirmasi yang bergantung pada nilai field, mis. status lamaran akhir:
 * <form data-confirm-field="status" data-confirm-values='{"diterima":"Ubah status …?"}' data-confirm-reset="">
 * Kalau dibatalkan, dropdown dikembalikan ke nilai data-confirm-reset (bila ada).
 */
document.addEventListener('submit', (event) => {
    const form = event.target;
    const field = form.dataset?.confirmField;
    if (!field) return;

    const input = form.querySelector(`[name="${field}"]`);
    const message = JSON.parse(form.dataset.confirmValues || '{}')[input?.value];
    if (!message || window.confirm(message)) return;

    event.preventDefault();
    if (form.dataset.confirmReset !== undefined) {
        input.closest('[data-dropdown]')?.dispatchEvent(new CustomEvent('dropdown:set', { detail: form.dataset.confirmReset }));
    }
});

/* Checkbox yang menonaktifkan input lain, mis. "Masih berlangsung" → tanggal selesai: data-disables="end_date" */
function syncDisables(checkbox) {
    const target = document.getElementById(checkbox.dataset.disables);
    if (!target) return;
    target.disabled = checkbox.checked;
    if (checkbox.checked) target.value = '';
}
document.querySelectorAll('[data-disables]').forEach(syncDisables);
document.addEventListener('change', (event) => {
    if (event.target.matches?.('[data-disables]')) syncDisables(event.target);
});

document.addEventListener('keydown', (event) => {
    if (event.key !== 'Escape') return;
    ['navbar-panel', 'sidebar', 'filter-panel'].forEach((id) => setOpen(id, false));
});
