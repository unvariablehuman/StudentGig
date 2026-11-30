import './bootstrap';

/*
 * Toggle panel sederhana (menu navbar mobile & drawer sidebar), tanpa animasi.
 * Pemakaian: <button data-toggle="id-target">. Tambah data-toggle-close untuk tombol yang hanya menutup.
 * Untuk target "sidebar", overlay #sidebar-overlay ikut dibuka/ditutup.
 */
function setOpen(id, open) {
    const target = document.getElementById(id);
    if (!target) return;

    target.classList.toggle('hidden', !open);
    target.classList.toggle('flex', open);
    if (id === 'sidebar') {
        document.getElementById('sidebar-overlay')?.classList.toggle('hidden', !open);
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

    const isOpen = !target.classList.contains('hidden');
    setOpen(id, trigger.hasAttribute('data-toggle-close') ? false : !isOpen);
});

document.addEventListener('keydown', (event) => {
    if (event.key !== 'Escape') return;
    ['navbar-panel', 'sidebar'].forEach((id) => setOpen(id, false));
});
