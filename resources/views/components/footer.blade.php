{{-- Footer minimal satu baris, hanya untuk Beranda (tidak ada di Figma, disepakati: logo kecil + ©). --}}
<footer {{ $attributes->class('border-t border-line') }}>
    <div class="mx-auto flex max-w-page flex-col items-center justify-between gap-3 px-5 py-6 sm:flex-row md:px-8 xl:px-16">
        <x-brand-logo size="small" />
        <p class="text-13 text-muted">© 2026 StudentGig</p>
    </div>
</footer>
