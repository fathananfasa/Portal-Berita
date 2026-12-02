@extends('layouts.public')

@section('title', $article->title.' — '.config('app.name', 'Portal Berita'))
@section('description', $article->excerpt(155))

@section('content')
    <div
        x-data="{ progress: 0 }"
        @scroll.window.throttle.60ms="
            const doc = document.documentElement;
            const max = doc.scrollHeight - doc.clientHeight;
            progress = max > 0 ? Math.min(1, Math.max(0, doc.scrollTop / max)) : 0;
        "
    >
        <div class="sticky top-0 z-30 h-[3px] bg-line" aria-hidden="true">
            <div class="reading-progress h-full bg-accent" :style="`transform: scaleX(${progress})`"></div>
        </div>

        <div class="wrap py-7 lg:py-10">
            <nav aria-label="Remah roti" class="flex flex-wrap items-center gap-2 font-mono text-[10px] uppercase tracking-[0.12em] text-ink-muted">
                <a href="{{ route('home') }}" class="transition hover:text-accent-dark">Beranda</a>
                @if ($article->category)
                    <span aria-hidden="true">/</span>
                    <a href="{{ route('categories.show', $article->category) }}" class="transition hover:text-accent-dark">{{ $article->category->name }}</a>
                @endif
                <span aria-hidden="true">/</span>
                <span class="max-w-[18rem] truncate text-ink-soft">{{ $article->title }}</span>
            </nav>

            <div class="mt-7 grid gap-10 lg:grid-cols-12 lg:gap-12">
                <article class="min-w-0 lg:col-span-8">
                    <header>
                        <div class="flex flex-wrap items-center gap-3">
                            @if ($article->category)
                                <a href="{{ route('categories.show', $article->category) }}" class="chip border-accent/35 text-accent-dark hover:bg-accent-soft">
                                    {{ $article->category->name }}
                                </a>
                            @endif
                            <span class="font-mono text-[10px] uppercase tracking-[0.14em] text-ink-muted">
                                {{ $article->readingMinutes() }} menit baca
                            </span>
                        </div>

                        <h1 class="mt-4 max-w-4xl text-balance font-display text-[2.25rem] font-extrabold leading-[1.02] tracking-[-0.04em] text-ink sm:text-5xl">
                            {{ $article->title }}
                        </h1>

                        <div class="mt-5 flex flex-wrap items-center gap-x-5 gap-y-2 border-y border-line py-3">
                            @if ($article->author)
                                <div class="flex items-center gap-2.5">
                                    <span class="flex h-8 w-8 items-center justify-center rounded-xs bg-moss font-mono text-[11px] font-medium text-paper">
                                        {{ \Illuminate\Support\Str::upper(\Illuminate\Support\Str::substr($article->author->name, 0, 1)) }}
                                    </span>
                                    <span class="text-xs">
                                        <span class="block font-semibold text-ink">{{ $article->author->name }}</span>
                                        <span class="font-mono text-[9px] uppercase tracking-[0.1em] text-ink-muted">Redaksi</span>
                                    </span>
                                </div>
                            @endif

                            @if ($article->published_at)
                                <time datetime="{{ $article->published_at->toIso8601String() }}" class="font-mono text-[10px] uppercase tracking-[0.1em] text-ink-muted">
                                    {{ $article->published_at->translatedFormat('l, j F Y · H.i') }}
                                </time>
                            @endif
                        </div>

                        @if ($article->imageUrl())
                            <figure class="mt-6">
                                <x-article-cover :article="$article" class="aspect-[16/9] w-full border border-line" eager />
                            </figure>
                        @endif
                    </header>

                    <div class="article-body mt-8 max-w-reading">
                        {!! $article->sanitizedBody() !!}
                    </div>

                    <footer class="mt-10 border-t border-line pt-5">
                        <div class="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
                            @if ($article->category)
                                <div class="flex items-center gap-3">
                                    <span class="label-mono">Kategori</span>
                                    <a href="{{ route('categories.show', $article->category) }}" class="chip border-line-strong text-ink-soft hover:border-ink hover:text-ink">
                                        {{ $article->category->name }}
                                    </a>
                                </div>
                            @endif

                            <a href="{{ route('home') }}" class="inline-flex items-center gap-2 font-mono text-[10px] uppercase tracking-[0.14em] text-ink-soft transition hover:text-accent-dark">
                                <svg class="h-3.5 w-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true">
                                    <path d="M19 12H5M11 18l-6-6 6-6" stroke-linecap="round" stroke-linejoin="round" />
                                </svg>
                                Semua berita
                            </a>
                        </div>
                    </footer>
                </article>

                <aside class="lg:col-span-4">
                    <div class="space-y-7 lg:sticky lg:top-8">
                        @if (($trendingArticles ?? collect())->isNotEmpty())
                            <section class="border border-ink bg-ink p-5 text-paper" aria-labelledby="artikel-tren-heading">
                                <div class="flex items-baseline justify-between">
                                    <h2 id="artikel-tren-heading" class="font-display text-lg font-bold tracking-tight text-paper">Sedang ramai</h2>
                                    <span class="font-mono text-[9px] uppercase tracking-[0.1em] text-paper/45">7 hari</span>
                                </div>
                                <ol class="mt-3">
                                    @foreach ($trendingArticles as $trendIndex => $trendArticle)
                                        <li class="border-t border-paper/15 first:border-t-0">
                                            <a href="{{ route('articles.show', $trendArticle) }}" class="group flex gap-3 py-3">
                                                <span class="font-mono text-[11px] text-accent">{{ str_pad((string) ($trendIndex + 1), 2, '0', STR_PAD_LEFT) }}</span>
                                                <span class="text-sm font-medium leading-snug text-paper/80 transition group-hover:text-paper">{{ $trendArticle->title }}</span>
                                            </a>
                                        </li>
                                    @endforeach
                                </ol>
                            </section>
                        @endif

                        @guest
                            <section class="border border-line bg-accent-soft p-5">
                                <h2 class="font-display text-lg font-bold tracking-tight text-ink">Ikut berdiskusi</h2>
                                <p class="mt-2 text-sm leading-relaxed text-ink-soft">
                                    Masuk untuk menulis komentar, membalas, dan menyukai komentar pembaca lain. Anda akan kembali ke artikel ini.
                                </p>
                                <a href="{{ route('login') }}" class="btn-primary mt-4 w-full">Masuk</a>
                                @if (\Illuminate\Support\Facades\Route::has('register'))
                                    <a href="{{ route('register') }}" class="mt-2 block text-center text-xs font-semibold text-ink-soft underline decoration-line-strong underline-offset-4 hover:text-ink">
                                        Daftar akun baru
                                    </a>
                                @endif
                            </section>
                        @endguest

                        <section class="surface p-5" aria-labelledby="kategori-artikel-heading">
                            <div class="flex items-baseline justify-between">
                                <h2 id="kategori-artikel-heading" class="font-display text-lg font-bold tracking-tight text-ink">Kategori</h2>
                                <span class="font-mono text-[9px] uppercase tracking-[0.1em] text-ink-muted">Telusuri</span>
                            </div>
                            <div class="mt-3 flex flex-wrap gap-2">
                                @foreach (($sidebarCategories ?? collect()) as $sideCategory)
                                    <a
                                        href="{{ route('categories.show', $sideCategory) }}"
                                        class="inline-flex items-center gap-1.5 border px-2.5 py-1.5 font-mono text-[10px] uppercase tracking-[0.08em] transition {{ $article->category?->is($sideCategory) ? 'border-accent bg-accent-soft text-accent-dark' : 'border-line bg-white text-ink-soft hover:border-ink hover:text-ink' }}"
                                    >
                                        {{ $sideCategory->name }}
                                    </a>
                                @endforeach
                            </div>
                        </section>
                    </div>
                </aside>
            </div>

            <div class="mt-12 grid gap-10 lg:grid-cols-12">
                <div class="lg:col-span-8">
                    <x-comment-section :article="$article" />
                </div>
            </div>
        </div>

        <div class="border-t border-line bg-paper-raised">
            <div class="wrap py-10 lg:py-12">
                <x-recommendation-section :article="$article" :recommendations="$recommendations ?? null" />
            </div>
        </div>
    </div>
@endsection
