@props([
    'article' => null,
])

@php
    $comments = $article
        ? $article->rootComments()->with(['user', 'likes'])->latest()->get()
        : collect();
    $totalComments = $article ? $article->comments()->count() : 0;
@endphp

<section id="komentar" aria-labelledby="comments-heading" class="border border-line bg-paper-raised">
    <div class="flex flex-wrap items-center justify-between gap-3 border-b border-line px-5 py-4 sm:px-6">
        <div class="flex items-baseline gap-3">
            <h2 id="comments-heading" class="font-display text-xl font-extrabold tracking-tight text-ink">
                Komentar
            </h2>
            <span class="font-mono text-[10px] text-ink-muted">{{ $totalComments }}</span>
        </div>
        <span class="font-mono text-[10px] uppercase tracking-[0.12em] text-ink-muted">Terbaru lebih dulu</span>
    </div>

    <div class="p-5 sm:p-6">
        @guest
            <div class="flex flex-col gap-4 border border-line bg-paper px-4 py-4 sm:flex-row sm:items-center sm:justify-between">
                <div>
                    <p class="text-sm font-semibold text-ink">Login / Daftar untuk berkomentar</p>
                    <p class="mt-1 text-xs text-ink-muted">Pembaca yang masuk bisa menulis, membalas, dan menyukai komentar.</p>
                </div>
                <div class="flex shrink-0 items-center gap-2">
                    <a href="{{ route('login') }}" class="btn-primary">Masuk</a>
                    @if (\Illuminate\Support\Facades\Route::has('register'))
                        <a href="{{ route('register') }}" class="btn-outline">Daftar</a>
                    @endif
                </div>
            </div>
        @endguest

        @auth
            @if ($article)
                <form method="POST" action="{{ route('comments.store', $article) }}" class="flex gap-3">
                    @csrf
                    <span class="mt-1 hidden h-9 w-9 shrink-0 items-center justify-center rounded-xs bg-moss font-mono text-[12px] font-medium text-paper sm:flex" aria-hidden="true">
                        {{ \Illuminate\Support\Str::upper(\Illuminate\Support\Str::substr(auth()->user()->name, 0, 1)) }}
                    </span>
                    <div class="min-w-0 flex-1">
                        <label for="comment-body" class="sr-only">Tulis komentar</label>
                        <textarea
                            id="comment-body"
                            name="body"
                            rows="3"
                            required
                            maxlength="2000"
                            placeholder="Tulis tanggapan yang menambah konteks..."
                            class="field resize-y"
                        >{{ old('body') }}</textarea>
                        @error('body')
                            <p class="mt-1.5 text-xs font-medium text-signal-red">{{ $message }}</p>
                        @enderror
                        <div class="mt-2 flex flex-wrap items-center justify-between gap-2">
                            <p class="font-mono text-[9px] uppercase tracking-[0.1em] text-ink-muted">
                                Maksimal 2.000 karakter
                            </p>
                            <button type="submit" class="btn-ink px-4 py-2 text-xs">Kirim komentar</button>
                        </div>
                    </div>
                </form>
            @endif
        @endauth

        @if ($comments->isEmpty())
            <div class="mt-5 border-t border-line pt-5">
                <p class="text-sm text-ink-muted">
                    Belum ada komentar. Jadilah yang pertama membuka diskusi.
                </p>
            </div>
        @else
            <div class="mt-6 border-t border-line">
                @foreach ($comments as $comment)
                    <x-comment-item :comment="$comment" />
                @endforeach
            </div>
        @endif
    </div>
</section>
