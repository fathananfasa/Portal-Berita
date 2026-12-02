@props([
    'comment',
    'depth' => 0,
])

@php
    $replies = $comment->relationLoaded('replies')
        ? $comment->replies
        : $comment->replies()->with(['user', 'likes'])->oldest()->get();
    $likeCount = $comment->likes->count();
    $isLiked = auth()->check() && $comment->likes->contains('user_id', auth()->id());
    $initial = \Illuminate\Support\Str::upper(\Illuminate\Support\Str::substr($comment->user?->name ?? 'Pembaca', 0, 1));
@endphp

<div x-data="{ openReply: false }" class="{{ $depth === 0 ? 'border-b border-line py-5 last:border-b-0' : 'py-4' }}">
    @if ($comment->isHidden())
        <div class="flex gap-3">
            <span class="flex h-9 w-9 shrink-0 items-center justify-center rounded-xs border border-line bg-paper font-mono text-[12px] text-ink-muted" aria-hidden="true">
                {{ $initial }}
            </span>
            <div>
                <p class="text-sm font-semibold text-ink-soft">{{ $comment->user?->name ?? 'Pembaca' }}</p>
                <p class="mt-1 flex items-center gap-2 text-xs italic text-ink-muted">
                    <svg class="h-3.5 w-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" aria-hidden="true">
                        <path d="M3 3l18 18M10.6 6.1A9 9 0 0121 12c-.8 1.4-1.8 2.7-3 3.8M6.2 6.3A17 17 0 003 12c1.7 3 5 6 9 6a10.6 10.6 0 004.3-.9" stroke-linecap="round" stroke-linejoin="round" />
                    </svg>
                    komentar disembunyikan
                </p>
            </div>
        </div>
    @else
        <div class="flex gap-3">
            <span class="flex h-9 w-9 shrink-0 items-center justify-center rounded-xs bg-moss font-mono text-[12px] font-medium text-paper" aria-hidden="true">
                {{ $initial }}
            </span>

            <div class="min-w-0 flex-1">
                <div class="flex flex-wrap items-center gap-x-2.5 gap-y-1">
                    <span class="text-sm font-semibold text-ink">{{ $comment->user?->name ?? 'Pembaca' }}</span>
                    <span class="font-mono text-[9px] uppercase tracking-[0.1em] text-ink-muted">Pembaca</span>
                    @if ($comment->created_at)
                        <time datetime="{{ $comment->created_at->toIso8601String() }}" class="font-mono text-[9px] text-ink-muted">
                            {{ $comment->created_at->diffForHumans() }}
                        </time>
                    @endif
                </div>

                <p class="mt-2 whitespace-pre-line break-words text-[15px] leading-relaxed text-ink-soft">{{ $comment->body }}</p>

                <div class="mt-3 flex flex-wrap items-center gap-2">
                    @auth
                        <form method="POST" action="{{ route('comments.like', $comment) }}">
                            @csrf
                            <button
                                type="submit"
                                @class([
                                    'inline-flex items-center gap-1.5 rounded border px-2.5 py-1.5 font-mono text-[10px] font-medium uppercase tracking-[0.06em] transition',
                                    'border-accent bg-accent-soft text-accent-dark' => $isLiked,
                                    'border-line bg-white text-ink-soft hover:border-ink hover:text-ink' => ! $isLiked,
                                ])
                                aria-pressed="{{ $isLiked ? 'true' : 'false' }}"
                                aria-label="{{ $isLiked ? 'Batalkan suka' : 'Sukai komentar' }}"
                            >
                                <svg class="h-3.5 w-3.5" viewBox="0 0 24 24" fill="{{ $isLiked ? 'currentColor' : 'none' }}" stroke="currentColor" stroke-width="1.7" aria-hidden="true">
                                    <path d="M12 20.5s-7.5-4.7-7.5-9.8a4.2 4.2 0 017.5-2.5 4.2 4.2 0 017.5 2.5c0 5.1-7.5 9.8-7.5 9.8z" stroke-linecap="round" stroke-linejoin="round" />
                                </svg>
                                {{ $likeCount }}
                            </button>
                        </form>

                        <button
                            type="button"
                            @click="openReply = ! openReply; if (openReply) { $nextTick(() => $refs.reply?.focus()) }"
                            class="inline-flex items-center gap-1.5 rounded border border-line bg-white px-2.5 py-1.5 font-mono text-[10px] font-medium uppercase tracking-[0.06em] text-ink-soft transition hover:border-ink hover:text-ink"
                        >
                            <svg class="h-3.5 w-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" aria-hidden="true">
                                <path d="M9 17l-5-5 5-5M4 12h10a6 6 0 016 6v1" stroke-linecap="round" stroke-linejoin="round" />
                            </svg>
                            Balas
                        </button>
                    @else
                        <span class="inline-flex items-center gap-1.5 font-mono text-[10px] uppercase tracking-[0.06em] text-ink-muted">
                            <svg class="h-3.5 w-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" aria-hidden="true">
                                <path d="M12 20.5s-7.5-4.7-7.5-9.8a4.2 4.2 0 017.5-2.5 4.2 4.2 0 017.5 2.5c0 5.1-7.5 9.8-7.5 9.8z" stroke-linecap="round" stroke-linejoin="round" />
                            </svg>
                            {{ $likeCount }} suka
                        </span>
                        <span aria-hidden="true" class="text-line-strong">&middot;</span>
                        <a href="{{ route('login') }}" class="font-mono text-[10px] uppercase tracking-[0.06em] text-ink-muted underline decoration-line-strong underline-offset-2 transition hover:text-ink">
                            Masuk untuk membalas
                        </a>
                    @endauth
                </div>

                @auth
                    <div x-show="openReply" x-cloak class="mt-3 border border-line bg-paper p-3">
                        <form method="POST" action="{{ route('comments.reply', $comment) }}" class="space-y-2">
                            @csrf
                            <label for="reply-body-{{ $comment->id }}" class="sr-only">Balas komentar</label>
                            <textarea
                                id="reply-body-{{ $comment->id }}"
                                name="body"
                                x-ref="reply"
                                rows="2"
                                required
                                maxlength="2000"
                                placeholder="Tulis balasan untuk {{ $comment->user?->name ?? 'pembaca' }}..."
                                class="field resize-y text-sm"
                            ></textarea>
                            <div class="flex items-center justify-end gap-2">
                                <button type="button" @click="openReply = false" class="btn-ghost px-3 py-1.5 text-[11px]">Batal</button>
                                <button type="submit" class="btn-ink px-3 py-1.5 text-[11px]">Kirim balasan</button>
                            </div>
                        </form>
                    </div>
                @endauth
            </div>
        </div>
    @endif

    @if ($replies->isNotEmpty())
        <div class="mt-1 border-l border-line pl-3 sm:pl-5 {{ $depth < 4 ? 'ml-4 sm:ml-6' : 'ml-1' }}">
            @foreach ($replies as $reply)
                <x-comment-item :comment="$reply" :depth="$depth + 1" />
            @endforeach
        </div>
    @endif
</div>
