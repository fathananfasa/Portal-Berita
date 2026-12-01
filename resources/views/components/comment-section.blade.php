@props([
    'article' => null,
])

@php
    $comments = $article
        ? $article->rootComments()->with(['user', 'likes'])->latest()->get()
        : collect();
    $totalComments = $article ? $article->comments()->count() : 0;
@endphp

<section aria-labelledby="comments-heading" class="bg-white border border-stone-200 rounded-lg p-6 sm:p-8 space-y-6">
    <div class="border-b border-stone-200 pb-3 flex items-center justify-between gap-4">
        <h2 id="comments-heading" class="text-xl font-bold text-stone-900">
            Komentar
            <span class="text-sm font-normal text-stone-500">({{ $totalComments }})</span>
        </h2>
    </div>

    @guest
        <div class="rounded-lg border border-stone-200 bg-stone-50 p-5 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
            <p class="text-sm text-stone-700">
                Login / Daftar untuk berkomentar
            </p>
            <div class="flex items-center gap-3 shrink-0">
                <a
                    href="{{ route('login') }}"
                    class="inline-flex items-center px-4 py-2 rounded-md bg-stone-900 text-white text-sm font-medium hover:bg-red-700 transition"
                >
                    Masuk
                </a>
                @if (\Illuminate\Support\Facades\Route::has('register'))
                    <a
                        href="{{ route('register') }}"
                        class="inline-flex items-center px-4 py-2 rounded-md border border-stone-300 bg-white text-stone-800 text-sm font-medium hover:bg-stone-100 transition"
                    >
                        Daftar
                    </a>
                @endif
            </div>
        </div>
    @endguest

    @auth
        @if ($article)
            <form method="POST" action="{{ route('comments.store', $article) }}" class="space-y-3">
                @csrf
                <div>
                    <label for="comment-body" class="sr-only">Tulis komentar</label>
                    <textarea
                        id="comment-body"
                        name="body"
                        rows="3"
                        required
                        maxlength="2000"
                        placeholder="Tulis komentar Anda..."
                        class="w-full rounded-md border-stone-300 bg-white text-sm text-stone-900 shadow-sm focus:border-red-600 focus:ring-red-600"
                    >{{ old('body') }}</textarea>
                    @error('body')
                        <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
                    @enderror
                </div>
                <div class="flex justify-end">
                    <button
                        type="submit"
                        class="inline-flex items-center px-4 py-2 rounded-md bg-stone-900 text-white text-sm font-medium hover:bg-red-700 transition"
                    >
                        Kirim Komentar
                    </button>
                </div>
            </form>
        @endif
    @endauth

    @if ($comments->isEmpty())
        <p class="text-sm text-stone-500">
            Belum ada komentar. Jadilah yang pertama berkomentar.
        </p>
    @else
        <div class="space-y-4">
            @foreach ($comments as $comment)
                <x-comment-item :comment="$comment" />
            @endforeach
        </div>
    @endif
</section>
