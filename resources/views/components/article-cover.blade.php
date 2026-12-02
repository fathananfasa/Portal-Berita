@props([
    'article',
    'class' => '',
    'eager' => false,
])

@php
    $url = $article->imageUrl();
@endphp

<div {{ $attributes->merge(['class' => 'relative overflow-hidden bg-paper-deep '.$class]) }}>
    @if ($url)
        <img
            src="{{ $url }}"
            alt="{{ $article->title }}"
            @if ($eager) fetchpriority="high" @else loading="lazy" @endif
            decoding="async"
            class="h-full w-full object-cover transition duration-700 ease-out group-hover:scale-[1.03]"
            onerror="this.style.display='none'; this.nextElementSibling.style.display='flex';"
        />
    @endif

    <div
        class="cover-fallback absolute inset-0 flex-col items-center justify-center gap-1.5 {{ $url ? 'hidden' : 'flex' }}"
        aria-hidden="true"
    >
        <span class="font-mono text-[10px] uppercase tracking-[0.24em] text-moss/60">
            {{ $article->category?->name ?? 'Portal Berita' }}
        </span>
        <span class="font-display text-4xl font-extrabold tracking-tight text-moss/30">
            {{ \Illuminate\Support\Str::upper(\Illuminate\Support\Str::substr($article->title, 0, 1)) }}
        </span>
    </div>
</div>
