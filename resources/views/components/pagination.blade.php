{{--
    Navigasi halaman sederhana (tidak ada di Figma; muncul hanya jika hasil > 1 halaman).
    Prop: paginator (LengthAwarePaginator, sudah withQueryString()).
--}}
@props(['paginator'])

@if ($paginator->hasPages())
    {{-- Di layar sempit teks "Halaman x dari y" pindah ke baris atas supaya tombol tidak meluber. --}}
    <nav aria-label="Navigasi halaman" {{ $attributes->class('flex flex-wrap items-center justify-between gap-3') }}>
        <x-button variant="outline" :href="$paginator->previousPageUrl() ?? '#'" :disabled="$paginator->onFirstPage()">
            <x-icon name="arrow-left" class="h-2.5 w-3 shrink-0" />
            Sebelumnya
        </x-button>

        <p class="order-first w-full text-center text-14 font-medium text-muted sm:order-none sm:w-auto">Halaman {{ $paginator->currentPage() }} dari {{ $paginator->lastPage() }}</p>

        <x-button variant="outline" :href="$paginator->nextPageUrl() ?? '#'" :disabled="! $paginator->hasMorePages()">
            Berikutnya
            <x-icon name="arrow-right" class="h-2.5 w-3 shrink-0" />
        </x-button>
    </nav>
@endif
