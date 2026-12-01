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

<section aria-labelledby="recommendations-heading" class="space-y-6">
    <div class="border-b-2 border-stone-900 pb-3">
        <h2 id="recommendations-heading" class="text-xl font-bold tracking-tight text-stone-900">
            Rekomendasi berita
        </h2>
    </div>

    @if ($items->isEmpty())
        <p class="text-sm text-stone-500">
            Belum ada rekomendasi berita lainnya.
        </p>
    @else
        <x-trending-carousel :articles="$items" />
    @endif
</section>
