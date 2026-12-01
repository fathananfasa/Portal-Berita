@extends('layouts.public')

@section('title', $category->name.' — '.config('app.name', 'Portal Berita'))

@section('content')
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8 space-y-8">
        <div class="border-b-2 border-stone-900 pb-4 flex flex-col sm:flex-row sm:items-end sm:justify-between gap-2">
            <div>
                <p class="text-xs font-semibold uppercase tracking-wider text-red-700">Kategori</p>
                <h1 class="text-3xl font-bold tracking-tight text-stone-900 mt-1">
                    {{ $category->name }}
                </h1>
            </div>
            <span class="text-xs font-medium uppercase tracking-wider text-stone-500">
                {{ $articles->count() }} Artikel
            </span>
        </div>

        @if ($articles->isEmpty())
            <div class="bg-white border border-stone-200 rounded-lg p-10 text-center text-stone-500">
                Belum ada artikel terbit pada kategori {{ $category->name }}.
            </div>
        @else
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6">
                @foreach ($articles as $article)
                    @php
                        $articleUrl = \Illuminate\Support\Facades\Route::has('articles.show')
                            ? route('articles.show', $article)
                            : '#';
                        $imageUrl = null;
                        if ($article->image_path) {
                            $imageUrl = \Illuminate\Support\Str::startsWith($article->image_path, ['http://', 'https://', '/'])
                                ? $article->image_path
                                : \Illuminate\Support\Facades\Storage::disk('public')->url($article->image_path);
                        }
                    @endphp

                    <article class="group bg-white border border-stone-200 rounded-lg overflow-hidden shadow-sm hover:shadow-md transition flex flex-col">
                        <a href="{{ $articleUrl }}" class="block overflow-hidden bg-stone-100">
                            @if ($imageUrl)
                                <img
                                    src="{{ $imageUrl }}"
                                    alt="{{ $article->title }}"
                                    class="w-full h-48 object-cover group-hover:scale-[1.02] transition duration-300"
                                />
                            @else
                                <div class="w-full h-48 bg-stone-200 flex items-center justify-center text-stone-400 text-sm">
                                    Tanpa gambar
                                </div>
                            @endif
                        </a>

                        <div class="p-5 flex-1 flex flex-col justify-between gap-4">
                            <div class="space-y-2.5">
                                <div class="flex items-center justify-between gap-2 text-xs">
                                    <span class="font-semibold uppercase tracking-wide text-red-700">
                                        {{ $category->name }}
                                    </span>

                                    @if ($article->published_at)
                                        <time
                                            datetime="{{ $article->published_at->toIso8601String() }}"
                                            class="text-stone-500"
                                        >
                                            {{ $article->published_at->format('d M Y') }}
                                        </time>
                                    @endif
                                </div>

                                <h2 class="text-lg font-semibold leading-snug text-stone-900 group-hover:text-red-700 transition">
                                    <a href="{{ $articleUrl }}">
                                        {{ $article->title }}
                                    </a>
                                </h2>
                            </div>
                        </div>
                    </article>
                @endforeach
            </div>
        @endif
    </div>
@endsection
