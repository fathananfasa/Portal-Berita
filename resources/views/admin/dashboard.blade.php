@extends('layouts.admin')

@section('title', 'Ringkasan — Ruang Redaksi')

@section('content')
    <div class="space-y-6">
        <div class="flex flex-col gap-4 sm:flex-row sm:items-end sm:justify-between">
            <div>
                <p class="label-mono">Ruang Redaksi</p>
                <h1 class="mt-1.5 font-display text-3xl font-extrabold tracking-[-0.03em] text-ink">Ringkasan hari ini</h1>
                <p class="mt-1.5 max-w-xl text-sm leading-relaxed text-ink-soft">
                    Pantau artikel, status terbit, dan percakapan pembaca dalam satu tampilan.
                </p>
            </div>

            <div class="flex shrink-0 items-center gap-2">
                <a href="{{ route('admin.articles.index') }}" class="btn-outline px-3.5 py-2 text-xs">Kelola artikel</a>
                <a href="{{ route('admin.articles.create') }}" class="btn-primary px-3.5 py-2 text-xs">Tulis artikel</a>
            </div>
        </div>

        <section aria-label="Statistik portal" class="grid grid-cols-2 gap-px border border-line bg-line md:grid-cols-3 xl:grid-cols-6">
            <a href="{{ route('admin.articles.index') }}" class="group bg-ink p-4 text-paper transition hover:bg-moss-dark">
                <p class="font-mono text-[9px] uppercase tracking-[0.16em] text-paper/50">Total artikel</p>
                <p class="mt-3 font-display text-3xl font-extrabold leading-none tracking-tight">{{ $stats['totalArticles'] }}</p>
                <p class="mt-2 font-mono text-[9px] uppercase tracking-[0.1em] text-paper/40">Semua status</p>
            </a>

            <a href="{{ route('admin.articles.index', ['status' => 'published']) }}" class="group bg-paper-raised p-4 transition hover:bg-white">
                <p class="font-mono text-[9px] uppercase tracking-[0.16em] text-ink-muted">Terbit</p>
                <p class="mt-3 font-display text-3xl font-extrabold leading-none tracking-tight text-signal-green">{{ $stats['publishedArticles'] }}</p>
                <p class="mt-2 font-mono text-[9px] uppercase tracking-[0.1em] text-ink-muted">Tampil di publik</p>
            </a>

            <a href="{{ route('admin.articles.index', ['status' => 'draft']) }}" class="group bg-paper-raised p-4 transition hover:bg-white">
                <p class="font-mono text-[9px] uppercase tracking-[0.16em] text-ink-muted">Draf</p>
                <p class="mt-3 font-display text-3xl font-extrabold leading-none tracking-tight {{ $stats['draftArticles'] > 0 ? 'text-accent' : 'text-ink' }}">{{ $stats['draftArticles'] }}</p>
                <p class="mt-2 font-mono text-[9px] uppercase tracking-[0.1em] text-ink-muted">Menunggu terbit</p>
            </a>

            <div class="bg-paper-raised p-4">
                <p class="font-mono text-[9px] uppercase tracking-[0.16em] text-ink-muted">Kategori</p>
                <p class="mt-3 font-display text-3xl font-extrabold leading-none tracking-tight text-ink">{{ $stats['totalCategories'] }}</p>
                <p class="mt-2 font-mono text-[9px] uppercase tracking-[0.1em] text-ink-muted">Rak berita</p>
            </div>

            <a href="{{ route('admin.comments.index') }}" class="group bg-paper-raised p-4 transition hover:bg-white">
                <p class="font-mono text-[9px] uppercase tracking-[0.16em] text-ink-muted">Komentar</p>
                <p class="mt-3 font-display text-3xl font-extrabold leading-none tracking-tight text-ink">{{ $stats['totalComments'] }}</p>
                <p class="mt-2 font-mono text-[9px] uppercase tracking-[0.1em] text-ink-muted">{{ $stats['hiddenComments'] }} disembunyikan</p>
            </a>

            <div class="bg-paper-raised p-4">
                <p class="font-mono text-[9px] uppercase tracking-[0.16em] text-ink-muted">Kunjungan</p>
                <p class="mt-3 font-display text-3xl font-extrabold leading-none tracking-tight text-ink">{{ number_format($stats['totalViews'], 0, ',', '.') }}</p>
                <p class="mt-2 font-mono text-[9px] uppercase tracking-[0.1em] text-ink-muted">Total tercatat</p>
            </div>
        </section>

        <div class="grid gap-6 lg:grid-cols-12">
            <section class="lg:col-span-8" aria-labelledby="recent-articles-heading">
                <div class="border border-line bg-paper-raised">
                    <div class="flex items-center justify-between border-b border-line px-5 py-4">
                        <h2 id="recent-articles-heading" class="font-display text-lg font-bold tracking-tight text-ink">Artikel terbaru</h2>
                        <a href="{{ route('admin.articles.index') }}" class="font-mono text-[10px] uppercase tracking-[0.12em] text-ink-muted transition hover:text-accent-dark">
                            Lihat semua
                        </a>
                    </div>

                    @if ($recentArticles->isEmpty())
                        <div class="px-5 py-12 text-center">
                            <p class="font-display text-lg font-bold text-ink">Belum ada artikel</p>
                            <p class="mt-1 text-sm text-ink-muted">Mulai dengan menulis artikel pertama.</p>
                            <a href="{{ route('admin.articles.create') }}" class="btn-primary mt-4">Tulis artikel</a>
                        </div>
                    @else
                        <div class="divide-y divide-line">
                            @foreach ($recentArticles as $article)
                                <div class="flex flex-col gap-3 px-5 py-4 sm:flex-row sm:items-center sm:justify-between">
                                    <div class="flex min-w-0 items-start gap-3">
                                        <x-article-cover :article="$article" class="h-12 w-16 shrink-0 border border-line" />

                                        <div class="min-w-0">
                                            <div class="flex flex-wrap items-center gap-2">
                                                <span class="inline-flex items-center gap-1.5 rounded-xs px-2 py-0.5 font-mono text-[9px] font-medium uppercase tracking-[0.08em] {{ $article->isPublished() ? 'bg-moss-soft text-moss-dark' : 'bg-accent-soft text-accent-dark' }}">
                                                    <span class="h-1.5 w-1.5 rounded-full {{ $article->isPublished() ? 'bg-signal-green' : 'bg-accent' }}"></span>
                                                    {{ $article->isPublished() ? 'Terbit' : 'Draf' }}
                                                </span>
                                                @if ($article->category)
                                                    <span class="font-mono text-[9px] uppercase tracking-[0.08em] text-ink-muted">{{ $article->category->name }}</span>
                                                @endif
                                            </div>

                                            <p class="mt-1.5 truncate text-sm font-semibold text-ink">{{ $article->title }}</p>
                                            <p class="mt-0.5 font-mono text-[9px] uppercase tracking-[0.08em] text-ink-muted">
                                                Diperbarui {{ $article->updated_at->translatedFormat('j M Y, H.i') }}
                                                @if ($article->author)
                                                    &middot; {{ $article->author->name }}
                                                @endif
                                            </p>
                                        </div>
                                    </div>

                                    <div class="flex shrink-0 items-center gap-2 ps-[4.75rem] sm:ps-0">
                                        @if (! $article->isPublished())
                                            <form method="POST" action="{{ route('admin.articles.publish', $article) }}">
                                                @csrf
                                                <button type="submit" class="btn-primary px-3 py-1.5 text-[11px]">Terbitkan</button>
                                            </form>
                                        @endif

                                        <a href="{{ route('admin.articles.edit', $article) }}" class="btn-outline px-3 py-1.5 text-[11px]">Sunting</a>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    @endif
                </div>
            </section>

            <aside class="space-y-6 lg:col-span-4">
                <section class="border border-line bg-paper-raised" aria-labelledby="antrian-heading">
                    <div class="border-b border-line px-5 py-4">
                        <h2 id="antrian-heading" class="font-display text-lg font-bold tracking-tight text-ink">Perlu tindakan</h2>
                    </div>
                    <div class="divide-y divide-line">
                        <a href="{{ route('admin.articles.index', ['status' => 'draft']) }}" class="flex items-center justify-between gap-3 px-5 py-4 transition hover:bg-white">
                            <span class="flex items-center gap-3">
                                <span class="flex h-8 w-8 items-center justify-center rounded-xs bg-accent-soft text-accent-dark">
                                    <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" aria-hidden="true">
                                        <path d="M5 4h11l3 3v13H5z" stroke-linejoin="round" /><path d="M9 11h6M9 15h4" stroke-linecap="round" />
                                    </svg>
                                </span>
                                <span class="text-sm font-medium text-ink-soft">Draf belum terbit</span>
                            </span>
                            <span class="font-display text-xl font-extrabold text-ink">{{ $stats['draftArticles'] }}</span>
                        </a>

                        <a href="{{ route('admin.comments.index', ['status' => 'hidden']) }}" class="flex items-center justify-between gap-3 px-5 py-4 transition hover:bg-white">
                            <span class="flex items-center gap-3">
                                <span class="flex h-8 w-8 items-center justify-center rounded-xs bg-paper-deep text-ink-soft">
                                    <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" aria-hidden="true">
                                        <path d="M3 3l18 18M10.6 6.1A9 9 0 0121 12c-.8 1.4-1.8 2.7-3 3.8M6.2 6.3A17 17 0 003 12c1.7 3 5 6 9 6a10.6 10.6 0 004.3-.9" stroke-linecap="round" stroke-linejoin="round" />
                                    </svg>
                                </span>
                                <span class="text-sm font-medium text-ink-soft">Komentar disembunyikan</span>
                            </span>
                            <span class="font-display text-xl font-extrabold text-ink">{{ $stats['hiddenComments'] }}</span>
                        </a>
                    </div>
                </section>

                <section class="border border-line bg-paper-raised" aria-labelledby="recent-comments-heading">
                    <div class="flex items-center justify-between border-b border-line px-5 py-4">
                        <h2 id="recent-comments-heading" class="font-display text-lg font-bold tracking-tight text-ink">Komentar terbaru</h2>
                        <a href="{{ route('admin.comments.index') }}" class="font-mono text-[10px] uppercase tracking-[0.12em] text-ink-muted transition hover:text-accent-dark">Semua</a>
                    </div>

                    @if ($recentComments->isEmpty())
                        <p class="px-5 py-6 text-sm text-ink-muted">Belum ada komentar pembaca.</p>
                    @else
                        <div class="divide-y divide-line">
                            @foreach ($recentComments as $recentComment)
                                <a href="{{ route('admin.comments.index') }}" class="block px-5 py-3.5 transition hover:bg-white">
                                    <div class="flex items-center justify-between gap-2">
                                        <span class="truncate text-xs font-semibold text-ink">{{ $recentComment->user?->name ?? 'Pembaca' }}</span>
                                        <span class="shrink-0 font-mono text-[9px] text-ink-muted">{{ $recentComment->created_at?->diffForHumans() }}</span>
                                    </div>
                                    <p class="mt-1 line-clamp-2 text-[13px] leading-snug text-ink-soft">{{ $recentComment->body }}</p>
                                </a>
                            @endforeach
                        </div>
                    @endif
                </section>
            </aside>
        </div>
    </div>
@endsection
