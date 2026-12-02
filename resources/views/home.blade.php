@extends('layouts.public')

@section('title', config('app.name', 'Portal Berita').' — Beranda')
@section('description', 'Berita terkini dari berbagai kategori, terkurasi dan nyaman dibaca. Temukan laporan terbaru dan yang sedang ramai dibaca.')

@section('content')
    @php
        $isSearching = ($search ?? '') !== '';
        $lead = $articles->first();
        $secondary = $articles->slice(1, 4)->values();
        $latest = $articles->slice(5)->values();
        $miniTrending = ($trendingArticles ?? collect())->take(5);
    @endphp

    <div class="wrap py-8 lg:py-12">
        @if ($isSearching)
            <div class="mb-8 flex flex-col gap-3 border-b border-line pb-6 sm:flex-row sm:items-end sm:justify-between">
                <div>
                    <p class="label-mono">Hasil pencarian</p>
                    <h1 class="mt-2 font-display text-3xl font-extrabold tracking-tight text-ink sm:text-4xl">
                        “{{ $search }}”
                    </h1>
                    <p class="mt-2 text-sm text-ink-muted">
                        {{ $articles->count() }} berita ditemukan.
                    </p>
                </div>
                <a href="{{ route('home') }}" class="btn-outline self-start px-3 py-2 text-xs sm:self-auto">
                    Hapus pencarian
                </a>
            </div>
        @endif

        @if (! $lead)
            <div class="border border-line bg-paper-raised px-6 py-16 text-center">
                <x-application-logo class="mx-auto h-12 w-12 text-line-strong" />
                <h1 class="mt-5 font-display text-2xl font-extrabold tracking-tight text-ink">
                    {{ $isSearching ? 'Belum ada berita yang cocok' : 'Belum ada berita terbit' }}
                </h1>
                <p class="mx-auto mt-2 max-w-md text-sm leading-relaxed text-ink-muted">
                    {{ $isSearching
                        ? 'Coba kata kunci yang lebih singkat, atau telusuri berita lewat kategori di atas.'
                        : 'Begitu redaksi menerbitkan artikel pertama, berita akan muncul di sini.' }}
                </p>
                @if ($isSearching)
                    <a href="{{ route('home') }}" class="btn-ink mt-6">Kembali ke semua berita</a>
                @endif
            </div>
        @else
            <section aria-labelledby="lead-heading" class="grid gap-8 lg:grid-cols-12 lg:gap-12">
                <article class="story-lead group lg:col-span-8">
                    <a href="{{ route('articles.show', $lead) }}" class="block overflow-hidden border border-line">
                        <x-article-cover :article="$lead" class="aspect-[16/10] w-full" eager />
                    </a>

                    <div class="mt-5 flex flex-wrap items-center gap-3">
                        @if ($lead->category)
                            <a href="{{ route('categories.show', $lead->category) }}" class="chip border-accent/35 text-accent-dark hover:bg-accent-soft">
                                {{ $lead->category->name }}
                            </a>
                        @endif
                        <span class="font-mono text-[10px] uppercase tracking-[0.14em] text-ink-muted">
                            Laporan utama
                        </span>
                    </div>

                    <h1 id="lead-heading" class="mt-3 max-w-4xl text-balance font-display text-[2.1rem] font-extrabold leading-[1.03] tracking-[-0.035em] text-ink sm:text-5xl lg:text-[3.4rem]">
                        <a href="{{ route('articles.show', $lead) }}" class="transition hover:text-accent-dark">
                            {{ $lead->title }}
                        </a>
                    </h1>

                    <p class="mt-4 max-w-2xl font-serif text-lg leading-relaxed text-ink-soft">
                        {{ $lead->excerpt(220) }}
                    </p>

                    <div class="mt-6 flex flex-wrap items-center gap-x-5 gap-y-2 border-t border-line pt-4 text-xs">
                        @if ($lead->published_at)
                            <time datetime="{{ $lead->published_at->toIso8601String() }}" class="font-medium text-ink-soft">
                                {{ $lead->published_at->translatedFormat('j F Y') }}
                            </time>
                        @endif
                        <span class="font-mono text-[10px] uppercase tracking-[0.12em] text-ink-muted">
                            {{ $lead->readingMinutes() }} menit baca
                        </span>
                        @if ($lead->author)
                            <span class="text-ink-muted">Oleh <span class="font-medium text-ink-soft">{{ $lead->author->name }}</span></span>
                        @endif
                    </div>
                </article>

                <aside class="lg:col-span-4" aria-labelledby="terbaru-heading">
                    <div class="flex items-baseline justify-between border-b-2 border-ink pb-3">
                        <h2 id="terbaru-heading" class="font-display text-lg font-bold tracking-tight text-ink">
                            Langsung dari meja redaksi
                        </h2>
                        <span class="font-mono text-[10px] uppercase tracking-[0.12em] text-ink-muted">
                            {{ $articles->count() }} berita
                        </span>
                    </div>

                    @forelse ($secondary as $index => $article)
                        <article class="group border-b border-line py-4">
                            <div class="flex gap-3">
                                <span class="w-6 shrink-0 pt-0.5 font-mono text-[11px] font-medium text-accent">
                                    {{ str_pad((string) ($index + 1), 2, '0', STR_PAD_LEFT) }}
                                </span>
                                <div class="min-w-0">
                                    @if ($article->category)
                                        <p class="font-mono text-[10px] uppercase tracking-[0.12em] text-ink-muted">
                                            {{ $article->category->name }}
                                        </p>
                                    @endif
                                    <h3 class="mt-1 font-display text-[15px] font-bold leading-snug tracking-tight text-ink transition group-hover:text-accent-dark">
                                        <a href="{{ route('articles.show', $article) }}">{{ $article->title }}</a>
                                    </h3>
                                    <div class="mt-2 flex items-center gap-2 font-mono text-[10px] uppercase tracking-[0.1em] text-ink-muted">
                                        @if ($article->published_at)
                                            <time datetime="{{ $article->published_at->toIso8601String() }}">{{ $article->published_at->translatedFormat('j M') }}</time>
                                        @endif
                                        <span aria-hidden="true">&middot;</span>
                                        <span>{{ $article->readingMinutes() }} menit</span>
                                    </div>
                                </div>
                            </div>
                        </article>
                    @empty
                        <p class="py-6 text-sm text-ink-muted">
                            Belum ada berita lain. Anda sedang membaca yang terbaru.
                        </p>
                    @endforelse

                    <a href="{{ route('home') }}" class="mt-4 inline-flex items-center gap-2 font-mono text-[10px] uppercase tracking-[0.14em] text-ink-soft transition hover:text-accent-dark">
                        Semua berita
                        <svg class="h-3.5 w-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true">
                            <path d="M5 12h14M13 6l6 6-6 6" stroke-linecap="round" stroke-linejoin="round" />
                        </svg>
                    </a>
                </aside>
            </section>
        @endif
    </div>

    @if (($trendingArticles ?? collect())->isNotEmpty() && ! $isSearching)
        <section id="tren" aria-labelledby="tren-heading" class="border-y border-ink bg-ink text-paper">
            <div class="wrap py-6 lg:py-8">
                <div class="flex flex-wrap items-end justify-between gap-3">
                    <div>
                        <h2 id="tren-heading" class="font-display text-2xl font-extrabold tracking-tight text-paper">
                            Sedang ramai
                        </h2>
                        <p class="mt-1 font-mono text-[10px] uppercase tracking-[0.14em] text-paper/50">
                            Tujuh hari terakhir &middot; berdasarkan kunjungan pembaca
                        </p>
                    </div>
                    <span class="font-mono text-[10px] uppercase tracking-[0.14em] text-paper/50">
                        Gulir untuk melihat
                    </span>
                </div>

                <div class="mt-5">
                    <x-trending-carousel :articles="$trendingArticles" tone="dark" ranked />
                </div>
            </div>
        </section>
    @endif

    @if ($articles->isNotEmpty())
        <div class="wrap py-10 lg:py-14">
            <div class="grid gap-10 lg:grid-cols-12 lg:gap-12">
                <section class="lg:col-span-8" aria-labelledby="latest-heading">
                    <div class="flex items-baseline justify-between border-b-2 border-ink pb-3">
                        <h2 id="latest-heading" class="font-display text-2xl font-extrabold tracking-tight text-ink">
                            {{ $isSearching ? 'Semua hasil' : 'Berita terbaru' }}
                        </h2>
                        <span class="font-mono text-[10px] uppercase tracking-[0.12em] text-ink-muted">
                            Diurutkan dari terbit terakhir
                        </span>
                    </div>

                    @forelse ($latest as $article)
                        <article class="group border-b border-line py-6 first:pt-7">
                            <div class="grid gap-4 sm:grid-cols-[13rem_1fr] sm:gap-6">
                                <a href="{{ route('articles.show', $article) }}" class="block overflow-hidden border border-line">
                                    <x-article-cover :article="$article" class="aspect-[16/10] w-full sm:aspect-[4/3]" />
                                </a>

                                <div class="min-w-0">
                                    <div class="flex flex-wrap items-center gap-x-3 gap-y-1.5">
                                        @if ($article->category)
                                            <a href="{{ route('categories.show', $article->category) }}" class="font-mono text-[10px] font-medium uppercase tracking-[0.12em] text-accent-dark hover:underline">
                                                {{ $article->category->name }}
                                            </a>
                                        @endif
                                        @if ($article->published_at)
                                            <time datetime="{{ $article->published_at->toIso8601String() }}" class="font-mono text-[10px] uppercase tracking-[0.1em] text-ink-muted">
                                                {{ $article->published_at->translatedFormat('j M Y') }}
                                            </time>
                                        @endif
                                    </div>

                                    <h3 class="mt-2 text-balance font-display text-xl font-bold leading-tight tracking-[-0.02em] text-ink transition group-hover:text-accent-dark sm:text-2xl">
                                        <a href="{{ route('articles.show', $article) }}">{{ $article->title }}</a>
                                    </h3>

                                    <p class="mt-2 line-clamp-2 font-serif text-[15px] leading-relaxed text-ink-soft">
                                        {{ $article->excerpt(160) }}
                                    </p>

                                    <div class="mt-3 flex items-center gap-2 font-mono text-[10px] uppercase tracking-[0.1em] text-ink-muted">
                                        <span>{{ $article->readingMinutes() }} menit baca</span>
                                        @if ($article->author)
                                            <span aria-hidden="true">&middot;</span>
                                            <span>{{ $article->author->name }}</span>
                                        @endif
                                    </div>
                                </div>
                            </div>
                        </article>
                    @empty
                        <p class="py-8 text-sm text-ink-muted">
                            Semua berita terbaru sudah tampil di bagian atas.
                        </p>
                    @endforelse

                    @if ($isSearching && $articles->isNotEmpty())
                        <div class="pt-6">
                            <a href="{{ route('home') }}" class="btn-outline">Kembali ke beranda</a>
                        </div>
                    @endif
                </section>

                <aside class="lg:col-span-4">
                    <div class="lg:sticky lg:top-8 lg:space-y-8">
                        <section class="surface p-5" aria-labelledby="kategori-heading">
                            <div class="flex items-baseline justify-between">
                                <h2 id="kategori-heading" class="font-display text-lg font-bold tracking-tight text-ink">Kategori</h2>
                                <span class="font-mono text-[10px] uppercase tracking-[0.12em] text-ink-muted">Telusuri</span>
                            </div>

                            <nav class="mt-3" aria-label="Semua kategori berita">
                                @foreach (($sidebarCategories ?? collect()) as $sideCategory)
                                    <a href="{{ route('categories.show', $sideCategory) }}" class="group flex items-center justify-between border-t border-line py-3 text-sm transition first:border-t-0">
                                        <span class="font-medium text-ink-soft transition group-hover:text-accent-dark">{{ $sideCategory->name }}</span>
                                        <span class="font-mono text-[10px] text-ink-muted">{{ $sideCategory->articles_count ?? 0 }}</span>
                                    </a>
                                @endforeach
                            </nav>
                        </section>

                        @if ($miniTrending->isNotEmpty())
                            <section class="border border-ink bg-ink p-5 text-paper" aria-labelledby="mini-tren-heading">
                                <div class="flex items-baseline justify-between">
                                    <h2 id="mini-tren-heading" class="font-display text-lg font-bold tracking-tight text-paper">Paling dibaca</h2>
                                    <a href="{{ route('home') }}#tren" class="font-mono text-[10px] uppercase tracking-[0.1em] text-paper/55 transition hover:text-paper">Semua</a>
                                </div>
                                <ol class="mt-3">
                                    @foreach ($miniTrending as $trendIndex => $trendArticle)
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
                                    Masuk untuk berkomentar, membalas, dan menyukai komentar pembaca lain.
                                </p>
                                <a href="{{ route('login') }}" class="btn-primary mt-4 w-full">Masuk</a>
                                @if (\Illuminate\Support\Facades\Route::has('register'))
                                    <a href="{{ route('register') }}" class="mt-2 block text-center text-xs font-semibold text-ink-soft underline decoration-line-strong underline-offset-4 hover:text-ink">
                                        Daftar akun baru
                                    </a>
                                @endif
                            </section>
                        @endguest
                    </div>
                </aside>
            </div>
        </div>
    @endif
@endsection
