@section('title', 'Aktivitas Saya — '.config('app.name', 'Portal Berita'))

@php
    $user = auth()->user();
    $recentComments = $user->comments()
        ->with(['article'])
        ->withCount('replies')
        ->latest('created_at')
        ->take(6)
        ->get();
    $commentCount = $user->comments()->count();
    $likesReceived = \App\Models\CommentLike::query()
        ->whereHas('comment', fn ($query) => $query->where('user_id', $user->id))
        ->count();
@endphp

<x-app-layout>
    <div class="wrap py-8 lg:py-12">
        <div class="grid gap-8 lg:grid-cols-12 lg:gap-12">
            <div class="lg:col-span-7">
                <p class="label-mono">Akun pembaca</p>
                <h1 class="mt-2 font-display text-3xl font-extrabold tracking-[-0.03em] text-ink sm:text-4xl">
                    Selamat membaca, {{ \Illuminate\Support\Str::of($user->name)->explode(' ')->first() }}.
                </h1>
                <p class="mt-2 max-w-lg text-sm leading-relaxed text-ink-soft">
                    Di sini kamu bisa melihat jejak diskusi, mengatur profil, dan kembali ke berita yang sedang ramai.
                </p>

                <div class="mt-8 border border-line bg-paper-raised">
                    <div class="flex items-center justify-between border-b border-line px-5 py-3.5">
                        <h2 class="font-display text-base font-bold text-ink">Komentar terakhir</h2>
                        <span class="font-mono text-[10px] uppercase tracking-[0.1em] text-ink-muted">{{ $commentCount }} total</span>
                    </div>

                    @if ($recentComments->isEmpty())
                        <div class="px-5 py-10 text-center">
                            <p class="text-sm font-medium text-ink">Belum ada komentar.</p>
                            <p class="mx-auto mt-1.5 max-w-xs text-sm text-ink-muted">
                                Mulai percakapan di artikel mana pun. Pendapatmu membantu pembaca lain memahami peristiwa.
                            </p>
                            <a href="{{ route('home') }}" class="btn-primary mt-4 px-4 py-2 text-xs">Cari berita untuk dibaca</a>
                        </div>
                    @else
                        <ul class="divide-y divide-line">
                            @foreach ($recentComments as $comment)
                                <li class="px-5 py-4">
                                    <div class="flex flex-wrap items-center gap-x-3 gap-y-1 font-mono text-[9px] uppercase tracking-[0.08em] text-ink-muted">
                                        @if ($comment->created_at)
                                            <time datetime="{{ $comment->created_at->toIso8601String() }}">{{ $comment->created_at->translatedFormat('j M Y, H.i') }}</time>
                                        @endif
                                        @if ($comment->isHidden())
                                            <span class="rounded-xs bg-accent-soft px-1.5 py-0.5 text-accent-dark">Disembunyikan moderator</span>
                                        @endif
                                        <span>{{ $comment->replies_count }} balasan</span>
                                    </div>

                                    <p class="mt-1.5 line-clamp-2 text-sm leading-relaxed text-ink">{{ $comment->body }}</p>

                                    @if ($comment->article)
                                        <a href="{{ route('articles.show', $comment->article) }}" class="mt-2 inline-flex items-center gap-1.5 text-xs font-semibold text-ink-soft transition hover:text-accent-dark">
                                            <span class="line-clamp-1">{{ $comment->article->title }}</span>
                                            <svg class="h-3 w-3 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                                                <path d="M5 12h14M13 6l6 6-6 6" stroke-linecap="round" stroke-linejoin="round" />
                                            </svg>
                                        </a>
                                    @endif
                                </li>
                            @endforeach
                        </ul>
                    @endif
                </div>
            </div>

            <aside class="lg:col-span-5">
                <div class="border border-line bg-ink p-6 text-paper">
                    <p class="font-mono text-[10px] uppercase tracking-[0.18em] text-paper/50">Profil pembaca</p>
                    <div class="mt-4 flex items-center gap-3">
                        <span class="flex h-12 w-12 shrink-0 items-center justify-center rounded-xs bg-accent font-display text-lg font-bold text-white">
                            {{ \Illuminate\Support\Str::upper(\Illuminate\Support\Str::substr($user->name, 0, 1)) }}
                        </span>
                        <div class="min-w-0">
                            <p class="truncate font-display text-lg font-bold">{{ $user->name }}</p>
                            <p class="truncate font-mono text-[10px] text-paper/55">{{ $user->email }}</p>
                        </div>
                    </div>

                    <dl class="mt-6 grid grid-cols-2 gap-4 border-t border-paper/10 pt-5">
                        <div>
                            <dt class="font-mono text-[9px] uppercase tracking-[0.12em] text-paper/45">Komentar</dt>
                            <dd class="mt-1 font-display text-2xl font-bold">{{ $commentCount }}</dd>
                        </div>
                        <div>
                            <dt class="font-mono text-[9px] uppercase tracking-[0.12em] text-paper/45">Suka diterima</dt>
                            <dd class="mt-1 font-display text-2xl font-bold">{{ $likesReceived }}</dd>
                        </div>
                    </dl>

                    <div class="mt-6 flex flex-col gap-2">
                        <a href="{{ route('profile.edit') }}" class="btn bg-paper text-ink hover:bg-paper-deep">Pengaturan akun</a>
                        @if ($user->isAdmin() && \Illuminate\Support\Facades\Route::has('admin.dashboard'))
                            <a href="{{ route('admin.dashboard') }}" class="btn border border-paper/25 text-paper hover:bg-paper/10">Buka Ruang Redaksi</a>
                        @endif
                        <form method="POST" action="{{ route('logout') }}">
                            @csrf
                            <button type="submit" class="btn w-full text-paper/60 hover:text-paper">Keluar</button>
                        </form>
                    </div>
                </div>

                <div class="mt-5 border border-line bg-paper-raised p-5">
                    <p class="label-mono">Sedang ramai</p>
                    <p class="mt-2 text-sm leading-relaxed text-ink-soft">
                        Lihat peristiwa yang paling banyak dibaca tujuh hari terakhir, lalu ikut berdiskusi.
                    </p>
                    <a href="{{ route('home') }}#tren" class="link-accent mt-3 inline-flex items-center gap-1.5 text-sm">
                        Telusuri tren
                        <svg class="h-3.5 w-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                            <path d="M5 12h14M13 6l6 6-6 6" stroke-linecap="round" stroke-linejoin="round" />
                        </svg>
                    </a>
                </div>
            </aside>
        </div>
    </div>
</x-app-layout>
