@extends('layouts.public')

@section('title', $category->name.' — '.config('app.name', 'Portal Berita'))
@section('description', 'Kumpulan berita terbaru kategori '.$category->name.' di '.config('app.name', 'Portal Berita').'.')

@section('content')
    @php
        $lead = $articles->first();
        $rest = $articles->slice(1)->values();
    @endphp

    <div class="wrap py-8 lg:py-12">
        <nav aria-label="Remah roti" class="flex items-center gap-2 font-mono text-[10px] uppercase tracking-[0.12em] text-ink-muted">
            <a href="{{ route('home') }}" class="transition hover:text-accent-dark">Beranda</a>
            <span aria-hidden="true">/</span>
            <span class="text-ink-soft">{{ $category->name }}</span>
        </nav>

        <header class="mt-5 flex flex-col gap-4 border-b-2 border-ink pb-6 sm:flex-row sm:items-end sm:justify-between">
            <div>
                <h1 class="max-w-3xl text-balance font-display text-[2.6rem] font-extrabold leading-[0.95] tracking-[-0.04em] text-ink sm:text-6xl">
                    {{ $category->name }}
                </h1>
                <p class="mt-3 max-w-xl text-sm leading-relaxed text-ink-soft">
                    Semua laporan terbaru dalam kategori {{ $category->name }}, disusun dari yang paling baru terbit.
                </p>
            </div>
            <p class="shrink-0 font-mono text-[10px] uppercase tracking-[0.14em] text-ink-muted">
                {{ $articles->count() }} artikel
            </p>
        </header>

        @if (! $lead)
            <div class="mt-10 border border-line bg-paper-raised px-6 py-16 text-center">
                <x-application-logo class="mx-auto h-12 w-12 text-line-strong" />
                <h2 class="mt-5 font-display text-2xl font-extrabold tracking-tight text-ink">Belum ada artikel</h2>
                <p class="mx-auto mt-2 max-w-md text-sm leading-relaxed text-ink-muted">
                    Kategori {{ $category->name }} belum memiliki artikel terbit. Jelajahi kategori lain atau kembali ke beranda.
                </p>
                <a href="{{ route('home') }}" class="btn-ink mt-6">Kembali ke beranda</a>
            </div>
        @else
            <article class="story-lead group mt-8 grid gap-6 border-b border-line pb-8 lg:grid-cols-12 lg:gap-10">
                <a href="{{ route('articles.show', $lead) }}" class="block overflow-hidden border border-line lg:col-span-7">
                    <x-article-cover :article="$lead" class="aspect-[16/10] w-full" eager />
                </a>

                <div class="flex flex-col justify-center lg:col-span-5">
                    <p class="font-mono text-[10px] uppercase tracking-[0.14em] text-accent-dark">
                        Pilihan kategori
                    </p>
                    <h2 class="mt-2 text-balance font-display text-3xl font-extrabold leading-[1.05] tracking-[-0.03em] text-ink sm:text-4xl">
                        <a href="{{ route('articles.show', $lead) }}" class="transition hover:text-accent-dark">{{ $lead->title }}</a>
                    </h2>
                    <p class="mt-3 line-clamp-3 font-serif text-base leading-relaxed text-ink-soft">
                        {{ $lead->excerpt(200) }}
                    </p>
                    <div class="mt-4 flex flex-wrap items-center gap-x-4 gap-y-1 border-t border-line pt-3 font-mono text-[10px] uppercase tracking-[0.1em] text-ink-muted">
                        @if ($lead->published_at)
                            <time datetime="{{ $lead->published_at->toIso8601String() }}">{{ $lead->published_at->translatedFormat('j F Y') }}</time>
                        @endif
                        <span>{{ $lead->readingMinutes() }} menit baca</span>
                        @if ($lead->author)
                            <span>{{ $lead->author->name }}</span>
                        @endif
                    </div>
                </div>
            </article>

            @if ($rest->isNotEmpty())
                <div class="mt-8 grid gap-x-10 sm:grid-cols-2">
                    @foreach ($rest as $article)
                        <article class="group border-b border-line py-6">
                            <div class="grid grid-cols-[7rem_1fr] gap-4">
                                <a href="{{ route('articles.show', $article) }}" class="block self-start overflow-hidden border border-line">
                                    <x-article-cover :article="$article" class="aspect-square w-full" />
                                </a>
                                <div class="min-w-0">
                                    <div class="flex items-center gap-2 font-mono text-[9px] uppercase tracking-[0.1em] text-ink-muted">
                                        @if ($article->published_at)
                                            <time datetime="{{ $article->published_at->toIso8601String() }}">{{ $article->published_at->translatedFormat('j M Y') }}</time>
                                        @endif
                                        <span aria-hidden="true">&middot;</span>
                                        <span>{{ $article->readingMinutes() }} menit</span>
                                    </div>
                                    <h3 class="mt-1.5 text-balance font-display text-lg font-bold leading-snug tracking-tight text-ink transition group-hover:text-accent-dark">
                                        <a href="{{ route('articles.show', $article) }}">{{ $article->title }}</a>
                                    </h3>
                                    <p class="mt-1.5 line-clamp-2 font-serif text-sm leading-relaxed text-ink-soft">
                                        {{ $article->excerpt(120) }}
                                    </p>
                                </div>
                            </div>
                        </article>
                    @endforeach
                </div>
            @endif
        @endif

        <section class="mt-12" aria-labelledby="kategori-lain-heading">
            <div class="flex items-baseline justify-between border-b border-line pb-3">
                <h2 id="kategori-lain-heading" class="font-display text-lg font-bold tracking-tight text-ink">Kategori lain</h2>
                <a href="{{ route('home') }}" class="font-mono text-[10px] uppercase tracking-[0.12em] text-ink-muted transition hover:text-accent-dark">Beranda</a>
            </div>
            <div class="mt-4 flex flex-wrap gap-2">
                @foreach (($sidebarCategories ?? collect()) as $sideCategory)
                    @continue($sideCategory->is($category))
                    <a
                        href="{{ route('categories.show', $sideCategory) }}"
                        class="inline-flex items-center gap-2 rounded border border-line bg-paper-raised px-3 py-2 text-[13px] font-semibold text-ink-soft transition hover:border-ink hover:text-ink"
                    >
                        {{ $sideCategory->name }}
                        <span class="font-mono text-[10px] text-ink-muted">{{ $sideCategory->articles_count ?? 0 }}</span>
                    </a>
                @endforeach
            </div>
        </section>
    </div>
@endsection
