@props(['paginator'])

@if ($paginator->hasPages())
    <div class="pt-gutter-md border-t border-outline-variant flex flex-col sm:flex-row items-center justify-between gap-gutter-md">
        <span class="font-body text-[12px] text-ink-muted tabular-nums">
            Menampilkan {{ $paginator->firstItem() }}–{{ $paginator->lastItem() }} dari {{ $paginator->total() }} data
            — halaman {{ $paginator->currentPage() }} dari {{ $paginator->lastPage() }}
        </span>

        <nav aria-label="Navigasi Halaman" class="flex flex-wrap items-center gap-gutter-xs">
            @if ($paginator->onFirstPage())
                <span class="inline-flex items-center gap-gutter-xs px-gutter-md h-9 rounded bg-beige-soft border border-outline-variant text-ink-muted font-body text-[12px] font-semibold opacity-60">
                    Sebelumnya
                </span>
            @else
                <a
                    href="{{ $paginator->previousPageUrl() }}"
                    class="inline-flex items-center gap-gutter-xs px-gutter-md h-9 rounded bg-white border border-outline-variant text-navy font-body text-[12px] font-semibold hover:border-terracotta hover:bg-terracotta-tint"
                >Sebelumnya</a>
            @endif

            @foreach ($paginator->getUrlRange(1, $paginator->lastPage()) as $page => $url)
                @if ($page == $paginator->currentPage())
                    <span aria-current="page" class="inline-flex items-center justify-center w-9 h-9 rounded bg-navy text-offwhite font-body text-[12px] font-semibold tabular-nums">{{ $page }}</span>
                @else
                    <a
                        href="{{ $url }}"
                        class="inline-flex items-center justify-center w-9 h-9 rounded bg-white border border-outline-variant text-navy font-body text-[12px] font-semibold hover:border-terracotta hover:bg-terracotta-tint tabular-nums"
                    >{{ $page }}</a>
                @endif
            @endforeach

            @if ($paginator->hasMorePages())
                <a
                    href="{{ $paginator->nextPageUrl() }}"
                    class="inline-flex items-center gap-gutter-xs px-gutter-md h-9 rounded bg-white border border-outline-variant text-navy font-body text-[12px] font-semibold hover:border-terracotta hover:bg-terracotta-tint"
                >Berikutnya</a>
            @else
                <span class="inline-flex items-center gap-gutter-xs px-gutter-md h-9 rounded bg-beige-soft border border-outline-variant text-ink-muted font-body text-[12px] font-semibold opacity-60">
                    Berikutnya
                </span>
            @endif
        </nav>
    </div>
@endif
