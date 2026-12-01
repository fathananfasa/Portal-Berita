@extends('layouts.admin')

@section('title', 'Kelola Artikel — Admin')

@section('content')
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
        <div>
            <h1 class="text-2xl font-bold tracking-tight text-stone-900">Kelola Artikel</h1>
            <p class="mt-1 text-sm text-stone-600">Buat, sunting, publikasikan, atau hapus artikel berita.</p>
        </div>

        <a
            href="{{ route('admin.articles.create') }}"
            class="inline-flex items-center justify-center px-4 py-2 rounded-md bg-red-700 text-sm font-medium text-white hover:bg-red-800 transition"
        >
            Buat Artikel
        </a>
    </div>

    <div class="bg-white border border-stone-200 rounded-lg overflow-hidden">
        @if ($articles->isEmpty())
            <div class="p-10 text-center text-sm text-stone-500">
                Belum ada artikel yang dibuat.
            </div>
        @else
            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-stone-200 text-sm">
                    <thead class="bg-stone-50 text-left text-xs font-semibold uppercase tracking-wider text-stone-500">
                        <tr>
                            <th class="px-6 py-3">Artikel</th>
                            <th class="px-6 py-3">Kategori</th>
                            <th class="px-6 py-3">Status</th>
                            <th class="px-6 py-3">Penulis</th>
                            <th class="px-6 py-3 text-right">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-stone-100 bg-white">
                        @foreach ($articles as $article)
                            @php
                                $imageUrl = null;
                                if ($article->image_path) {
                                    $imageUrl = \Illuminate\Support\Str::startsWith($article->image_path, ['http://', 'https://', '/'])
                                        ? $article->image_path
                                        : \Illuminate\Support\Facades\Storage::disk('public')->url($article->image_path);
                                }
                            @endphp
                            <tr class="hover:bg-stone-50/70">
                                <td class="px-6 py-4">
                                    <div class="flex items-center gap-3">
                                        @if ($imageUrl)
                                            <img
                                                src="{{ $imageUrl }}"
                                                alt="{{ $article->title }}"
                                                class="h-12 w-16 rounded object-cover border border-stone-200 shrink-0"
                                            />
                                        @else
                                            <div class="h-12 w-16 rounded bg-stone-100 border border-stone-200 flex items-center justify-center text-[10px] text-stone-400 shrink-0">
                                                No img
                                            </div>
                                        @endif

                                        <div class="min-w-0">
                                            @if ($article->isPublished())
                                                <a
                                                    href="{{ route('articles.show', $article) }}"
                                                    class="font-medium text-stone-900 hover:text-red-700 transition line-clamp-1"
                                                >
                                                    {{ $article->title }}
                                                </a>
                                            @else
                                                <span class="font-medium text-stone-900 line-clamp-1">{{ $article->title }}</span>
                                            @endif
                                            <p class="text-xs text-stone-500 mt-0.5">
                                                {{ $article->updated_at->format('d M Y, H:i') }}
                                            </p>
                                        </div>
                                    </div>
                                </td>

                                <td class="px-6 py-4 text-stone-700 whitespace-nowrap">
                                    {{ $article->category?->name ?? '—' }}
                                </td>

                                <td class="px-6 py-4 whitespace-nowrap">
                                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium {{ $article->isPublished() ? 'bg-emerald-50 text-emerald-700' : 'bg-amber-50 text-amber-700' }}">
                                        {{ $article->isPublished() ? 'Published' : 'Draft' }}
                                    </span>
                                </td>

                                <td class="px-6 py-4 text-stone-600 whitespace-nowrap">
                                    {{ $article->author?->name ?? '—' }}
                                </td>

                                <td class="px-6 py-4 whitespace-nowrap text-right">
                                    <div class="inline-flex items-center justify-end gap-2">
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

                                        <form
                                            method="POST"
                                            action="{{ route('admin.articles.destroy', $article) }}"
                                            onsubmit="return confirm('Hapus artikel ini beserta seluruh komentarnya?')"
                                        >
                                            @csrf
                                            @method('DELETE')
                                            <button
                                                type="submit"
                                                class="px-3 py-1.5 rounded-md border border-red-200 text-xs font-medium text-red-700 hover:bg-red-50 transition"
                                            >
                                                Hapus
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            @if ($articles->hasPages())
                <div class="px-6 py-4 border-t border-stone-200">
                    {{ $articles->links() }}
                </div>
            @endif
        @endif
    </div>
@endsection
