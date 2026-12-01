@extends('layouts.admin')

@section('title', 'Dashboard Admin — '.config('app.name', 'Portal Berita'))

@section('content')
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
        <div>
            <h1 class="text-2xl font-bold tracking-tight text-stone-900">Dashboard Admin</h1>
            <p class="mt-1 text-sm text-stone-600">Ringkasan artikel, kategori, komentar, dan aktivitas pembaca.</p>
        </div>

        <div class="flex items-center gap-3">
            <a
                href="{{ route('admin.articles.index') }}"
                class="inline-flex items-center px-4 py-2 rounded-md border border-stone-300 bg-white text-sm font-medium text-stone-700 hover:bg-stone-50 transition"
            >
                Kelola Artikel
            </a>
            <a
                href="{{ route('admin.articles.create') }}"
                class="inline-flex items-center px-4 py-2 rounded-md bg-red-700 text-sm font-medium text-white hover:bg-red-800 transition"
            >
                Buat Artikel
            </a>
        </div>
    </div>

    <div class="grid grid-cols-2 lg:grid-cols-6 gap-4">
        <div class="bg-white border border-stone-200 rounded-lg p-4">
            <p class="text-xs font-medium uppercase tracking-wider text-stone-500">Total Artikel</p>
            <p class="mt-2 text-2xl font-bold text-stone-900">{{ $stats['totalArticles'] }}</p>
        </div>

        <div class="bg-white border border-stone-200 rounded-lg p-4">
            <p class="text-xs font-medium uppercase tracking-wider text-stone-500">Terbit</p>
            <p class="mt-2 text-2xl font-bold text-emerald-700">{{ $stats['publishedArticles'] }}</p>
        </div>

        <div class="bg-white border border-stone-200 rounded-lg p-4">
            <p class="text-xs font-medium uppercase tracking-wider text-stone-500">Draf</p>
            <p class="mt-2 text-2xl font-bold text-amber-700">{{ $stats['draftArticles'] }}</p>
        </div>

        <div class="bg-white border border-stone-200 rounded-lg p-4">
            <p class="text-xs font-medium uppercase tracking-wider text-stone-500">Kategori</p>
            <p class="mt-2 text-2xl font-bold text-stone-900">{{ $stats['totalCategories'] }}</p>
        </div>

        <div class="bg-white border border-stone-200 rounded-lg p-4">
            <p class="text-xs font-medium uppercase tracking-wider text-stone-500">Komentar</p>
            <p class="mt-2 text-2xl font-bold text-stone-900">{{ $stats['totalComments'] }}</p>
        </div>

        <div class="bg-white border border-stone-200 rounded-lg p-4">
            <p class="text-xs font-medium uppercase tracking-wider text-stone-500">Kunjungan</p>
            <p class="mt-2 text-2xl font-bold text-stone-900">{{ $stats['totalViews'] }}</p>
        </div>
    </div>

    <section class="bg-white border border-stone-200 rounded-lg overflow-hidden">
        <div class="px-6 py-4 border-b border-stone-200 flex items-center justify-between">
            <h2 class="text-base font-semibold text-stone-900">Artikel Terbaru</h2>
            <a href="{{ route('admin.articles.index') }}" class="text-xs font-medium text-red-700 hover:underline">
                Lihat semua
            </a>
        </div>

        @if ($recentArticles->isEmpty())
            <div class="p-8 text-center text-sm text-stone-500">
                Belum ada artikel. Mulai buat artikel pertama Anda.
            </div>
        @else
            <div class="divide-y divide-stone-100">
                @foreach ($recentArticles as $article)
                    <div class="px-6 py-4 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">
                        <div class="space-y-1">
                            <div class="flex items-center gap-2">
                                <span class="inline-flex items-center px-2 py-0.5 rounded-full text-xs font-medium {{ $article->isPublished() ? 'bg-emerald-50 text-emerald-700' : 'bg-amber-50 text-amber-700' }}">
                                    {{ $article->isPublished() ? 'Published' : 'Draft' }}
                                </span>
                                @if ($article->category)
                                    <span class="text-xs font-medium text-stone-500">{{ $article->category->name }}</span>
                                @endif
                            </div>
                            <p class="font-medium text-stone-900">{{ $article->title }}</p>
                            <p class="text-xs text-stone-500">
                                Diperbarui {{ $article->updated_at->format('d M Y, H:i') }}
                                @if ($article->author)
                                    &middot; {{ $article->author->name }}
                                @endif
                            </p>
                        </div>

                        <div class="flex items-center gap-2 shrink-0">
                            @if (! $article->isPublished())
                                <form method="POST" action="{{ route('admin.articles.publish', $article) }}">
                                    @csrf
                                    <button
                                        type="submit"
                                        class="px-3 py-1.5 rounded-md bg-emerald-600 text-xs font-medium text-white hover:bg-emerald-700 transition"
                                    >
                                        Publish
                                    </button>
                                </form>
                            @endif

                            <a
                                href="{{ route('admin.articles.edit', $article) }}"
                                class="px-3 py-1.5 rounded-md border border-stone-200 text-xs font-medium text-stone-700 hover:bg-stone-50 transition"
                            >
                                Edit
                            </a>
                        </div>
                    </div>
                @endforeach
            </div>
        @endif
    </section>
@endsection
