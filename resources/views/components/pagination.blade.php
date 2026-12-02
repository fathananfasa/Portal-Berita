@if ($paginator->hasPages())
    <nav role="navigation" aria-label="Navigasi halaman" {{ $attributes->merge(['class' => 'flex flex-col gap-3 border-t border-line px-5 py-4 sm:flex-row sm:items-center sm:justify-between']) }}>
        <p class="font-mono text-[11px] uppercase tracking-[0.12em] text-ink-muted">
            Menampilkan {{ $paginator->firstItem() }}–{{ $paginator->lastItem() }} dari {{ $paginator->total() }}
        </p>

        <div class="flex items-center gap-1">
            @if ($paginator->onFirstPage())
                <span class="inline-flex h-8 w-8 items-center justify-center rounded border border-line text-ink-muted/50" aria-disabled="true">
                    <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><path d="M15 6l-6 6 6 6" stroke-linecap="round" stroke-linejoin="round"/></svg>
                </span>
            @else
                <a href="{{ $paginator->previousPageUrl() }}" rel="prev" class="inline-flex h-8 w-8 items-center justify-center rounded border border-line bg-paper-raised text-ink-soft transition hover:border-ink hover:text-ink" aria-label="Halaman sebelumnya">
                    <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><path d="M15 6l-6 6 6 6" stroke-linecap="round" stroke-linejoin="round"/></svg>
                </a>
            @endif

            @php
                $start = max(1, $paginator->currentPage() - 2);
                $end = min($paginator->lastPage(), $paginator->currentPage() + 2);
            @endphp

            @foreach ($paginator->getUrlRange($start, $end) as $page => $url)
                @if ($page == $paginator->currentPage())
                    <span aria-current="page" class="inline-flex h-8 min-w-8 items-center justify-center rounded bg-ink px-2 font-mono text-xs font-medium text-paper-raised">{{ $page }}</span>
                @else
                    <a href="{{ $url }}" class="inline-flex h-8 min-w-8 items-center justify-center rounded border border-line bg-paper-raised px-2 font-mono text-xs font-medium text-ink-soft transition hover:border-ink hover:text-ink">{{ $page }}</a>
                @endif
            @endforeach

            @if ($paginator->hasMorePages())
                <a href="{{ $paginator->nextPageUrl() }}" rel="next" class="inline-flex h-8 w-8 items-center justify-center rounded border border-line bg-paper-raised text-ink-soft transition hover:border-ink hover:text-ink" aria-label="Halaman berikutnya">
                    <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><path d="M9 6l6 6-6 6" stroke-linecap="round" stroke-linejoin="round"/></svg>
                </a>
            @else
                <span class="inline-flex h-8 w-8 items-center justify-center rounded border border-line text-ink-muted/50" aria-disabled="true">
                    <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><path d="M9 6l6 6-6 6" stroke-linecap="round" stroke-linejoin="round"/></svg>
                </span>
            @endif
        </div>
    </nav>
@endif
