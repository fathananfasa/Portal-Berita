@props([
    'article' => null,
    'recommendations' => null,
])

@php
    $items = $recommendations;

    if ($items === null && $article !== null) {
        $items = app(\App\Services\TrendingService::class)->recommendations($article, 15);
    }

    $items ??= collect();
@endphp

<section aria-labelledby="recommendations-heading">
    <div class="flex flex-wrap items-end justify-between gap-3 border-b-2 border-ink pb-3">
        <div>
            <h2 id="recommendations-heading" class="font-display text-2xl font-extrabold tracking-tight text-ink">
                Rekomendasi berita
            </h2>
            <p class="mt-1 font-mono text-[10px] uppercase tracking-[0.12em] text-ink-muted">
                Pilihan dari yang sedang ramai dan yang baru terbit
            </p>
        </div>
        <span class="font-mono text-[10px] uppercase tracking-[0.12em] text-ink-muted">
            {{ $items->count() }} berita
        </span>
    </div>

    @if ($items->isEmpty())
        <p class="mt-6 text-sm text-ink-muted">
            Belum ada rekomendasi berita lainnya.
        </p>
    @else
        <div class="mt-6">
            <x-trending-carousel :articles="$items" />
        </div>
    @endif
</section>
