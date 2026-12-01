@extends('layouts.public')

@section('title', $article->title.' — '.config('app.name', 'Portal Berita'))

@section('content')
    @php
        $imageUrl = null;
        if ($article->image_path) {
            $imageUrl = \Illuminate\Support\Str::startsWith($article->image_path, ['http://', 'https://', '/'])
                ? $article->image_path
                : \Illuminate\Support\Facades\Storage::disk('public')->url($article->image_path);
        }
    @endphp

    <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 py-8 space-y-10">
        <article class="bg-white border border-stone-200 rounded-lg overflow-hidden shadow-sm">
            <div class="p-6 sm:p-8 space-y-6">
                <header class="space-y-4">
                    <div class="flex flex-wrap items-center gap-3 text-xs">
                        @if ($article->category)
                            <a
                                href="{{ route('categories.show', $article->category) }}"
                                class="inline-flex items-center px-2.5 py-1 rounded-full bg-red-50 text-red-700 font-semibold uppercase tracking-wide hover:bg-red-100 transition"
                            >
                                {{ $article->category->name }}
                            </a>
                        @endif

                        @if ($article->published_at)
                            <time
                                datetime="{{ $article->published_at->toIso8601String() }}"
                                class="text-stone-500"
                            >
                                {{ $article->published_at->format('d M Y, H:i') }}
                            </time>
                        @endif

                        @if ($article->author)
                            <span class="text-stone-500">
                                Oleh <span class="font-medium text-stone-800">{{ $article->author->name }}</span>
                            </span>
                        @endif
                    </div>

                    <h1 class="text-2xl sm:text-4xl font-bold tracking-tight text-stone-900 leading-tight">
                        {{ $article->title }}
                    </h1>
                </header>

                @if ($imageUrl)
                    <figure class="overflow-hidden rounded-lg bg-stone-100 border border-stone-200">
                        <img
                            src="{{ $imageUrl }}"
                            alt="{{ $article->title }}"
                            class="w-full max-h-[28rem] object-cover"
                        />
                    </figure>
                @endif

                <div class="prose prose-stone max-w-none text-stone-800 leading-relaxed space-y-4">
                    {!! $article->sanitizedBody() !!}
                </div>
            </div>
        </article>

        <x-comment-section :article="$article" />

        <x-recommendation-section :article="$article" :recommendations="$recommendations ?? null" />
    </div>
@endsection
