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

document.addEventListener('keydown', (event) => {
    if (event.key !== 'Escape') return;
    ['navbar-panel', 'sidebar'].forEach((id) => setOpen(id, false));
});
