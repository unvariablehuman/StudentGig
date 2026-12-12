{{-- Footer minimal satu baris, hanya untuk Beranda (tidak ada di Figma, disepakati: logo kecil + ©). --}}
<footer {{ $attributes->class('border-top') }}>
    <div class="container-fluid container-page d-flex flex-column flex-sm-row align-items-center justify-content-between gap-3 px-3 px-md-4 px-xl-5 py-4">
        <x-brand-logo size="small" />
        <p class="small text-body-secondary">© 2026 StudentGig</p>
    </div>
</footer>
