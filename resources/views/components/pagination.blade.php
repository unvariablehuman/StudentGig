{{--
    Navigasi halaman sederhana (tidak ada di Figma; muncul hanya jika hasil > 1 halaman).
    Prop: paginator (LengthAwarePaginator, sudah withQueryString()).
--}}
@props(['paginator'])

@if ($paginator->hasPages())
    <nav aria-label="Navigasi halaman" {{ $attributes->class('flex items-center justify-between gap-4') }}>
        <x-button variant="outline" :href="$paginator->previousPageUrl() ?? '#'" :disabled="$paginator->onFirstPage()">
            <x-icon name="arrow-left" class="h-2.5 w-3 shrink-0" />
            Sebelumnya
        </x-button>

        <p class="text-13 font-medium text-muted">Halaman {{ $paginator->currentPage() }} dari {{ $paginator->lastPage() }}</p>

        <x-button variant="outline" :href="$paginator->nextPageUrl() ?? '#'" :disabled="! $paginator->hasMorePages()">
            Berikutnya
            <x-icon name="arrow-right" class="h-2.5 w-3 shrink-0" />
        </x-button>
    </nav>
@endif
