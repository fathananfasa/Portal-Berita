@extends('layouts.admin')

@section('title', 'Moderasi Komentar — Admin')

@section('content')
    @php
        $statusTabs = [
            ['key' => null, 'label' => 'Semua', 'count' => $counts['all']],
            ['key' => 'active', 'label' => 'Aktif', 'count' => $counts['active']],
            ['key' => 'hidden', 'label' => 'Disembunyikan', 'count' => $counts['hidden']],
        ];
    @endphp

    <div class="space-y-6">
        <div class="flex flex-col gap-4 sm:flex-row sm:items-end sm:justify-between">
            <div>
                <p class="label-mono">Percakapan pembaca</p>
                <h1 class="mt-1.5 font-display text-3xl font-extrabold tracking-[-0.03em] text-ink">Moderasi Komentar</h1>
                <p class="mt-1.5 max-w-xl text-sm leading-relaxed text-ink-soft">
                    Tinjau percakapan di bawah artikel, sembunyikan komentar yang melanggar, atau hapus beserta seluruh balasannya.
                </p>
            </div>

            <a href="{{ route('admin.articles.index') }}" class="btn-outline shrink-0 px-4 py-2.5 text-sm">
                <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true">
                    <path d="M5 4h11l3 3v13H5z" stroke-linejoin="round" />
                    <path d="M9 9h6M9 13h6M9 17h4" stroke-linecap="round" />
                </svg>
                Kelola artikel
            </a>
        </div>

        <div class="border border-line bg-paper-raised">
            <div class="flex flex-col gap-4 border-b border-line p-4 lg:flex-row lg:items-center lg:justify-between">
                <div class="flex flex-wrap items-center gap-1.5">
                    @foreach ($statusTabs as $tab)
                        @php
                            $isActive = $tab['key'] === null
                                ? ! in_array($status, ['active', 'hidden'], true)
                                : $status === $tab['key'];
                            $tabUrl = route('admin.comments.index', array_filter([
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

                <form method="GET" action="{{ route('admin.comments.index') }}" class="flex w-full items-center gap-2 lg:w-auto">
                    @if (in_array($status, ['active', 'hidden'], true))
                        <input type="hidden" name="status" value="{{ $status }}">
                    @endif
                    <label for="comment-search" class="sr-only">Cari komentar</label>
                    <div class="flex w-full items-center gap-2 border border-line-strong bg-white px-3 py-2 focus-within:border-accent focus-within:ring-1 focus-within:ring-accent lg:w-72">
                        <svg class="h-4 w-4 shrink-0 text-ink-muted" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true">
                            <circle cx="11" cy="11" r="7" /><path d="M20 20l-3.5-3.5" stroke-linecap="round" />
                        </svg>
                        <input
                            id="comment-search"
                            type="search"
                            name="q"
                            value="{{ $search }}"
                            placeholder="Cari isi komentar..."
                            class="w-full border-0 bg-transparent p-0 text-[13px] text-ink placeholder:text-ink-muted focus:ring-0"
                        />
                    </div>
                    <button type="submit" class="btn-outline shrink-0 px-3 py-2 text-xs">Cari</button>
                </form>
            </div>

            @if ($comments->isEmpty())
                <div class="px-6 py-16 text-center">
                    <x-application-logo class="mx-auto h-12 w-12 text-line-strong" />
                    <h2 class="mt-4 font-display text-xl font-bold text-ink">Belum ada komentar.</h2>
                    <p class="mx-auto mt-1.5 max-w-sm text-sm text-ink-muted">
                        {{ $search !== ''
                            ? 'Tidak ada komentar yang cocok dengan pencarian ini. Coba kata kunci lain.'
                            : 'Percakapan pembaca akan muncul di sini setelah artikel terbit dan dibaca.' }}
                    </p>
                    @if ($search !== '' || in_array($status, ['active', 'hidden'], true))
                        <a href="{{ route('admin.comments.index') }}" class="btn-outline mt-4">Tampilkan semua</a>
                    @endif
                </div>
            @else
                <div class="hidden overflow-x-auto md:block">
                    <table class="min-w-full text-sm">
                        <thead>
                            <tr class="border-b border-line bg-paper text-left font-mono text-[9px] uppercase tracking-[0.14em] text-ink-muted">
                                <th scope="col" class="px-5 py-3 font-medium">Komentar</th>
                                <th scope="col" class="px-4 py-3 font-medium">Penulis</th>
                                <th scope="col" class="px-4 py-3 font-medium">Artikel</th>
                                <th scope="col" class="px-4 py-3 font-medium">Status</th>
                                <th scope="col" class="px-5 py-3 text-right font-medium">Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-line">
                            @foreach ($comments as $comment)
                                <tr class="align-top transition hover:bg-white">
                                    <td class="max-w-md px-5 py-4">
                                        <p class="whitespace-pre-line break-words leading-relaxed text-ink">{{ $comment->body }}</p>
                                        <div class="mt-2 flex flex-wrap items-center gap-x-3 gap-y-1 font-mono text-[9px] uppercase tracking-[0.08em] text-ink-muted">
                                            @if ($comment->created_at)
                                                <time datetime="{{ $comment->created_at->toIso8601String() }}">
                                                    {{ $comment->created_at->translatedFormat('j M Y, H.i') }}
                                                </time>
                                            @endif
                                            @if ($comment->parent_id !== null)
                                                <span>Balasan #{{ $comment->parent_id }}</span>
                                            @endif
                                            <span>{{ $comment->likes_count }} suka</span>
                                            <span>{{ $comment->replies_count }} balasan</span>
                                        </div>
                                    </td>

                                    <td class="whitespace-nowrap px-4 py-4">
                                        <div class="flex items-center gap-2">
                                            <span class="flex h-7 w-7 shrink-0 items-center justify-center rounded-xs bg-moss-soft font-mono text-[10px] font-medium text-moss-dark">
                                                {{ \Illuminate\Support\Str::upper(\Illuminate\Support\Str::substr($comment->user?->name ?? 'Pembaca', 0, 1)) }}
                                            </span>
                                            <span class="text-xs font-medium text-ink">{{ $comment->user?->name ?? 'Pembaca' }}</span>
                                        </div>
                                    </td>

                                    <td class="max-w-xs px-4 py-4">
                                        @if ($comment->article)
                                            @if ($comment->article->isPublished())
                                                <a href="{{ route('articles.show', $comment->article) }}" class="line-clamp-2 text-xs font-semibold text-ink transition hover:text-accent-dark">
                                                    {{ $comment->article->title }}
                                                </a>
                                            @else
                                                <span class="line-clamp-2 text-xs font-semibold text-ink-soft">{{ $comment->article->title }}</span>
                                                <span class="mt-1 block font-mono text-[8px] uppercase tracking-[0.08em] text-ink-muted">Draf</span>
                                            @endif
                                        @else
                                            <span class="text-ink-muted">—</span>
                                        @endif
                                    </td>

                                    <td class="whitespace-nowrap px-4 py-4">
                                        @if ($comment->isHidden())
                                            <span class="inline-flex items-center gap-1.5 rounded-xs bg-accent-soft px-2 py-1 font-mono text-[9px] font-medium uppercase tracking-[0.08em] text-accent-dark">
                                                <span class="h-1.5 w-1.5 rounded-full bg-accent"></span>
                                                Disembunyikan
                                            </span>
                                        @else
                                            <span class="inline-flex items-center gap-1.5 rounded-xs bg-moss-soft px-2 py-1 font-mono text-[9px] font-medium uppercase tracking-[0.08em] text-moss-dark">
                                                <span class="h-1.5 w-1.5 rounded-full bg-signal-green"></span>
                                                Aktif
                                            </span>
                                        @endif
                                    </td>

                                    <td class="whitespace-nowrap px-5 py-4 text-right">
                                        <div class="inline-flex items-center justify-end gap-1.5">
                                            @if (! $comment->isHidden())
                                                <form method="POST" action="{{ route('admin.comments.hide', $comment) }}">
                                                    @csrf
                                                    @method('PATCH')
                                                    <button type="submit" class="btn-outline px-2.5 py-1.5 text-[10px]">Sembunyikan</button>
                                                </form>
                                            @endif

                                            <form method="POST" action="{{ route('admin.comments.destroy', $comment) }}" onsubmit="return confirm('Hapus komentar ini beserta seluruh balasannya?')">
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
                    @foreach ($comments as $comment)
                        <article class="p-4">
                            <div class="flex items-start justify-between gap-3">
                                <div class="flex items-center gap-2">
                                    <span class="flex h-7 w-7 shrink-0 items-center justify-center rounded-xs bg-moss-soft font-mono text-[10px] font-medium text-moss-dark">
                                        {{ \Illuminate\Support\Str::upper(\Illuminate\Support\Str::substr($comment->user?->name ?? 'Pembaca', 0, 1)) }}
                                    </span>
                                    <span class="text-xs font-semibold text-ink">{{ $comment->user?->name ?? 'Pembaca' }}</span>
                                </div>

                                @if ($comment->isHidden())
                                    <span class="inline-flex items-center gap-1.5 rounded-xs bg-accent-soft px-1.5 py-0.5 font-mono text-[8px] font-medium uppercase tracking-[0.08em] text-accent-dark">
                                        Disembunyikan
                                    </span>
                                @else
                                    <span class="inline-flex items-center gap-1.5 rounded-xs bg-moss-soft px-1.5 py-0.5 font-mono text-[8px] font-medium uppercase tracking-[0.08em] text-moss-dark">
                                        Aktif
                                    </span>
                                @endif
                            </div>

                            <p class="mt-2.5 whitespace-pre-line break-words text-sm leading-relaxed text-ink">{{ $comment->body }}</p>

                            <div class="mt-2 flex flex-wrap items-center gap-x-3 gap-y-1 font-mono text-[9px] uppercase tracking-[0.08em] text-ink-muted">
                                @if ($comment->created_at)
                                    <time datetime="{{ $comment->created_at->toIso8601String() }}">{{ $comment->created_at->translatedFormat('j M Y, H.i') }}</time>
                                @endif
                                <span>{{ $comment->likes_count }} suka</span>
                                <span>{{ $comment->replies_count }} balasan</span>
                            </div>

                            @if ($comment->article)
                                <p class="mt-2.5 border-s-2 border-line ps-2.5 text-[11px] leading-snug text-ink-soft">
                                    {{ $comment->article->title }}
                                </p>
                            @endif

                            <div class="mt-3 flex items-center gap-2">
                                @if (! $comment->isHidden())
                                    <form method="POST" action="{{ route('admin.comments.hide', $comment) }}">
                                        @csrf
                                        @method('PATCH')
                                        <button type="submit" class="btn-outline px-3 py-1.5 text-[11px]">Sembunyikan</button>
                                    </form>
                                @endif
                                <form method="POST" action="{{ route('admin.comments.destroy', $comment) }}" onsubmit="return confirm('Hapus komentar ini beserta seluruh balasannya?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn-danger px-3 py-1.5 text-[11px]">Hapus</button>
                                </form>
                            </div>
                        </article>
                    @endforeach
                </div>

                <x-pagination :paginator="$comments" />
            @endif
        </div>
    </div>
@endsection
