@extends('layouts.admin')

@section('title', 'Artikel — Ruang Redaksi')

@section('content')
    @php
        $statusTabs = [
            ['key' => null, 'label' => 'Semua', 'count' => $counts['all']],
            ['key' => 'published', 'label' => 'Terbit', 'count' => $counts['published']],
            ['key' => 'draft', 'label' => 'Draf', 'count' => $counts['draft']],
        ];
    @endphp

    <div class="space-y-6">
        <div class="flex flex-col gap-4 sm:flex-row sm:items-end sm:justify-between">
            <div>
                <p class="label-mono">Perpustakaan berita</p>
                <h1 class="mt-1.5 font-display text-3xl font-extrabold tracking-[-0.03em] text-ink">Artikel</h1>
                <p class="mt-1.5 max-w-xl text-sm leading-relaxed text-ink-soft">
                    Cari, saring, sunting, dan terbitkan artikel. Semua perubahan tersimpan sebagai draf sampai diterbitkan.
                </p>
            </div>

            <a href="{{ route('admin.articles.create') }}" class="btn-primary shrink-0 px-4 py-2.5 text-sm">
                <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                    <path d="M12 5v14M5 12h14" stroke-linecap="round" />
                </svg>
                Tulis artikel
            </a>
        </div>

        <div class="border border-line bg-paper-raised">
            <div class="flex flex-col gap-4 border-b border-line p-4 lg:flex-row lg:items-center lg:justify-between">
                <div class="flex flex-wrap items-center gap-1.5">
                    @foreach ($statusTabs as $tab)
                        @php
                            $isActive = $status === $tab['key'] || ($tab['key'] === null && ! in_array($status, ['published', 'draft'], true));
                            $tabUrl = route('admin.articles.index', array_filter([
                                'status' => $tab['key'],
                                'q' => $search !== '' ? $search : null,
                            ]));
                        @endphp
                        <a
                            href="{{ $tabUrl }}"
                            class="inline-flex items-center gap-2 rounded px-3 py-2 text-xs font-semibold transition {{ $isActive ? 'bg-ink text-paper' : 'border border-line bg-white text-ink-soft hover:border-ink hover:text-ink' }}"
                            @if ($isActive) aria-current="page" @endif
                        >
                            {{ $tab['label'] }}
                            <span class="font-mono text-[10px] {{ $isActive ? 'text-paper/55' : 'text-ink-muted' }}">{{ $tab['count'] }}</span>
                        </a>
                    @endforeach
                </div>

                <form method="GET" action="{{ route('admin.articles.index') }}" class="flex w-full items-center gap-2 lg:w-auto">
                    @if (in_array($status, ['published', 'draft'], true))
                        <input type="hidden" name="status" value="{{ $status }}">
                    @endif
                    <label for="article-search" class="sr-only">Cari artikel</label>
                    <div class="flex w-full items-center gap-2 border border-line-strong bg-white px-3 py-2 focus-within:border-accent focus-within:ring-1 focus-within:ring-accent lg:w-72">
                        <svg class="h-4 w-4 shrink-0 text-ink-muted" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true">
                            <circle cx="11" cy="11" r="7" /><path d="M20 20l-3.5-3.5" stroke-linecap="round" />
                        </svg>
                        <input
                            id="article-search"
                            type="search"
                            name="q"
                            value="{{ $search }}"
                            placeholder="Cari judul artikel..."
                            class="w-full border-0 bg-transparent p-0 text-[13px] text-ink placeholder:text-ink-muted focus:ring-0"
                        />
                    </div>
                    <button type="submit" class="btn-outline shrink-0 px-3 py-2 text-xs">Cari</button>
                </form>
            </div>

            @if ($articles->isEmpty())
                <div class="px-6 py-16 text-center">
                    <x-application-logo class="mx-auto h-12 w-12 text-line-strong" />
                    <h2 class="mt-4 font-display text-xl font-bold text-ink">
                        {{ $search !== '' ? 'Tidak ada artikel yang cocok' : 'Belum ada artikel' }}
                    </h2>
                    <p class="mx-auto mt-1.5 max-w-sm text-sm text-ink-muted">
                        {{ $search !== ''
                            ? 'Coba kata kunci lain atau kembali ke semua artikel.'
                            : 'Mulai dengan menulis artikel pertama untuk portal ini.' }}
                    </p>
                    @if ($search !== '')
                        <a href="{{ route('admin.articles.index') }}" class="btn-outline mt-4">Hapus pencarian</a>
                    @else
                        <a href="{{ route('admin.articles.create') }}" class="btn-primary mt-4">Tulis artikel</a>
                    @endif
                </div>
            @else
                <div class="hidden overflow-x-auto md:block">
                    <table class="min-w-full text-sm">
                        <thead>
                            <tr class="border-b border-line bg-paper text-left font-mono text-[9px] uppercase tracking-[0.14em] text-ink-muted">
                                <th scope="col" class="px-5 py-3 font-medium">Artikel</th>
                                <th scope="col" class="px-4 py-3 font-medium">Kategori</th>
                                <th scope="col" class="px-4 py-3 font-medium">Status</th>
                                <th scope="col" class="px-4 py-3 font-medium">Penulis</th>
                                <th scope="col" class="px-4 py-3 font-medium">Diperbarui</th>
                                <th scope="col" class="px-5 py-3 text-right font-medium">Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-line">
                            @foreach ($articles as $article)
                                <tr class="transition hover:bg-white">
                                    <td class="px-5 py-3.5">
                                        <div class="flex items-center gap-3">
                                            <x-article-cover :article="$article" class="h-11 w-16 shrink-0 border border-line" />
                                            <div class="min-w-0 max-w-md">
                                                @if ($article->isPublished())
                                                    <a href="{{ route('articles.show', $article) }}" class="line-clamp-1 font-semibold text-ink transition hover:text-accent-dark">
                                                        {{ $article->title }}
                                                    </a>
                                                @else
                                                    <span class="line-clamp-1 font-semibold text-ink">{{ $article->title }}</span>
                                                @endif
                                                <p class="mt-0.5 line-clamp-1 text-xs text-ink-muted">{{ $article->excerpt(80) }}</p>
                                            </div>
                                        </div>
                                    </td>

                                    <td class="whitespace-nowrap px-4 py-3.5">
                                        <span class="font-mono text-[10px] uppercase tracking-[0.08em] text-ink-soft">{{ $article->category?->name ?? '—' }}</span>
                                    </td>

                                    <td class="whitespace-nowrap px-4 py-3.5">
                                        <span class="inline-flex items-center gap-1.5 rounded-xs px-2 py-1 font-mono text-[9px] font-medium uppercase tracking-[0.08em] {{ $article->isPublished() ? 'bg-moss-soft text-moss-dark' : 'bg-accent-soft text-accent-dark' }}">
                                            <span class="h-1.5 w-1.5 rounded-full {{ $article->isPublished() ? 'bg-signal-green' : 'bg-accent' }}"></span>
                                            {{ $article->isPublished() ? 'Terbit' : 'Draf' }}
                                        </span>
                                    </td>

                                    <td class="whitespace-nowrap px-4 py-3.5 text-xs text-ink-soft">{{ $article->author?->name ?? '—' }}</td>

                                    <td class="whitespace-nowrap px-4 py-3.5 font-mono text-[10px] text-ink-muted">
                                        {{ $article->updated_at->translatedFormat('j M Y, H.i') }}
                                    </td>

                                    <td class="whitespace-nowrap px-5 py-3.5 text-right">
                                        <div class="inline-flex items-center justify-end gap-1.5">
                                            @if (! $article->isPublished())
                                                <form method="POST" action="{{ route('admin.articles.publish', $article) }}">
                                                    @csrf
                                                    <button type="submit" class="btn-primary px-2.5 py-1.5 text-[10px]">Terbitkan</button>
                                                </form>
                                            @endif

                                            <a href="{{ route('admin.articles.edit', $article) }}" class="btn-outline px-2.5 py-1.5 text-[10px]">Sunting</a>

                                            <form method="POST" action="{{ route('admin.articles.destroy', $article) }}" onsubmit="return confirm('Hapus artikel ini beserta seluruh komentarnya?')">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="btn-danger px-2.5 py-1.5 text-[10px]">Hapus</button>
                                            </form>
                                        </div>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>

                <div class="divide-y divide-line md:hidden">
                    @foreach ($articles as $article)
                        <article class="p-4">
                            <div class="flex gap-3">
                                <x-article-cover :article="$article" class="h-16 w-20 shrink-0 border border-line" />
                                <div class="min-w-0 flex-1">
                                    <div class="flex items-center gap-2">
                                        <span class="inline-flex items-center gap-1.5 rounded-xs px-1.5 py-0.5 font-mono text-[8px] font-medium uppercase tracking-[0.08em] {{ $article->isPublished() ? 'bg-moss-soft text-moss-dark' : 'bg-accent-soft text-accent-dark' }}">
                                            {{ $article->isPublished() ? 'Terbit' : 'Draf' }}
                                        </span>
                                        <span class="font-mono text-[9px] uppercase tracking-[0.08em] text-ink-muted">{{ $article->category?->name ?? '—' }}</span>
                                    </div>
                                    <p class="mt-1 line-clamp-2 text-sm font-semibold leading-snug text-ink">{{ $article->title }}</p>
                                    <p class="mt-1 font-mono text-[9px] uppercase tracking-[0.06em] text-ink-muted">{{ $article->updated_at->translatedFormat('j M Y, H.i') }}</p>
                                </div>
                            </div>

                            <div class="mt-3 flex items-center gap-2">
                                @if (! $article->isPublished())
                                    <form method="POST" action="{{ route('admin.articles.publish', $article) }}">
                                        @csrf
                                        <button type="submit" class="btn-primary px-3 py-1.5 text-[11px]">Terbitkan</button>
                                    </form>
                                @endif
                                <a href="{{ route('admin.articles.edit', $article) }}" class="btn-outline px-3 py-1.5 text-[11px]">Sunting</a>
                                <form method="POST" action="{{ route('admin.articles.destroy', $article) }}" onsubmit="return confirm('Hapus artikel ini beserta seluruh komentarnya?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn-danger px-3 py-1.5 text-[11px]">Hapus</button>
                                </form>
                            </div>
                        </article>
                    @endforeach
                </div>

                <x-pagination :paginator="$articles" />
            @endif
        </div>
    </div>
@endsection
