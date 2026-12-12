{{--
    Navigasi halaman sederhana (tidak ada di Figma; muncul hanya jika hasil > 1 halaman).
    Prop: paginator (LengthAwarePaginator, sudah withQueryString()).
--}}
@props(['paginator'])

@if ($paginator->hasPages())
    {{-- Di layar sempit teks "Halaman x dari y" pindah ke baris atas supaya tombol tidak meluber. --}}
    <nav aria-label="Navigasi halaman" {{ $attributes->class('d-flex flex-wrap align-items-center justify-content-between gap-3') }}>
        <x-button variant="outline" :href="$paginator->previousPageUrl()" :disabled="$paginator->onFirstPage()">
            <x-icon name="arrow-left" />
            Sebelumnya
        </x-button>

        <p class="order-first order-sm-0 w-100 w-sm-auto text-center small fw-medium text-body-secondary">Halaman {{ $paginator->currentPage() }} dari {{ $paginator->lastPage() }}</p>

        <x-button variant="outline" :href="$paginator->nextPageUrl()" :disabled="! $paginator->hasMorePages()">
            Berikutnya
            <x-icon name="arrow-right" />
        </x-button>
    </nav>
@endif
