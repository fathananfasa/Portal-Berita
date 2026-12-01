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
@endphp

<div x-data="{ openReply: false }" class="rounded-lg border border-stone-200 bg-stone-50/60 p-4 space-y-3">
    @if ($comment->isHidden())
        <p class="text-sm italic text-stone-500">komentar disembunyikan</p>
    @else
        <div class="flex items-center justify-between gap-2 text-xs text-stone-500">
            <span class="font-semibold text-stone-800">
                {{ $comment->user?->name ?? 'Pembaca' }}
            </span>
            @if ($comment->created_at)
                <time datetime="{{ $comment->created_at->toIso8601String() }}">
                    {{ $comment->created_at->diffForHumans() }}
                </time>
            @endif
        </div>

        <p class="text-sm text-stone-800 whitespace-pre-line break-words leading-relaxed">{{ $comment->body }}</p>

        <div class="flex flex-wrap items-center gap-3 pt-1">
            <form method="POST" action="{{ route('comments.like', $comment) }}">
                @csrf
                <button
                    type="submit"
                    @class([
                        'inline-flex items-center gap-1.5 px-2.5 py-1 rounded-md text-xs font-medium border transition',
                        'border-red-300 bg-red-50 text-red-700 hover:bg-red-100' => $isLiked,
                        'border-stone-300 bg-white text-stone-700 hover:bg-stone-100' => ! $isLiked,
                    ])
                >
                    <span>{{ $isLiked ? 'Disukai' : 'Suka' }}</span>
                    <span>({{ $likeCount }})</span>
                </button>
            </form>

            <button
                type="button"
                @click="openReply = ! openReply"
                class="inline-flex items-center px-2.5 py-1 rounded-md text-xs font-medium border border-stone-300 bg-white text-stone-700 hover:bg-stone-100 transition"
            >
                Balas
            </button>
        </div>

        <div x-show="openReply" style="display: none;" class="pt-2">
            <form method="POST" action="{{ route('comments.reply', $comment) }}" class="space-y-2">
                @csrf
                <label for="reply-body-{{ $comment->id }}" class="sr-only">Balas komentar</label>
                <textarea
                    id="reply-body-{{ $comment->id }}"
                    name="body"
                    rows="2"
                    required
                    maxlength="2000"
                    placeholder="Tulis balasan Anda..."
                    class="w-full rounded-md border-stone-300 bg-white text-sm text-stone-900 shadow-sm focus:border-red-600 focus:ring-red-600"
                ></textarea>
                <div class="flex items-center justify-end gap-2">
                    <button
                        type="button"
                        @click="openReply = false"
                        class="px-3 py-1.5 rounded-md text-xs font-medium text-stone-600 hover:bg-stone-200 transition"
                    >
                        Batal
                    </button>
                    <button
                        type="submit"
                        class="px-3 py-1.5 rounded-md bg-stone-900 text-white text-xs font-medium hover:bg-red-700 transition"
                    >
                        Kirim Balasan
                    </button>
                </div>
            </form>
        </div>
    @endif

    @if ($replies->isNotEmpty())
        <div @class([
            'mt-3 space-y-3 border-l-2 border-stone-200 pl-4',
            'ml-3 sm:ml-5' => $depth < 4,
        ])>
            @foreach ($replies as $reply)
                <x-comment-item :comment="$reply" :depth="$depth + 1" />
            @endforeach
        </div>
    @endif
</div>
