@extends('layouts.admin')

@section('title', 'Moderasi Komentar — Admin')

@section('content')
    <div>
        <h1 class="text-2xl font-bold tracking-tight text-stone-900">Moderasi Komentar</h1>
        <p class="mt-1 text-sm text-stone-600">Tinjau, sembunyikan, atau hapus komentar pembaca beserta balasannya.</p>
    </div>

    <div class="bg-white border border-stone-200 rounded-lg overflow-hidden">
        @if ($comments->isEmpty())
            <div class="p-10 text-center text-sm text-stone-500">
                Belum ada komentar.
            </div>
        @else
            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-stone-200 text-sm">
                    <thead class="bg-stone-50 text-left text-xs font-semibold uppercase tracking-wider text-stone-500">
                        <tr>
                            <th class="px-6 py-3">Komentar</th>
                            <th class="px-6 py-3">Penulis</th>
                            <th class="px-6 py-3">Artikel</th>
                            <th class="px-6 py-3">Status</th>
                            <th class="px-6 py-3 text-right">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-stone-100 bg-white">
                        @foreach ($comments as $comment)
                            <tr class="hover:bg-stone-50/70 align-top">
                                <td class="px-6 py-4 max-w-md">
                                    <p class="text-stone-800 whitespace-pre-line break-words leading-relaxed">
                                        {{ $comment->body }}
                                    </p>
                                    <div class="mt-1.5 flex flex-wrap items-center gap-x-3 gap-y-1 text-xs text-stone-500">
                                        @if ($comment->created_at)
                                            <time datetime="{{ $comment->created_at->toIso8601String() }}">
                                                {{ $comment->created_at->format('d M Y, H:i') }}
                                            </time>
                                        @endif
                                        @if ($comment->parent_id !== null)
                                            <span class="text-stone-400">Balasan komentar #{{ $comment->parent_id }}</span>
                                        @endif
                                        <span>{{ $comment->likes_count }} suka</span>
                                        <span>{{ $comment->replies_count }} balasan</span>
                                    </div>
                                </td>

                                <td class="px-6 py-4 text-stone-700 whitespace-nowrap">
                                    {{ $comment->user?->name ?? 'Pembaca' }}
                                </td>

                                <td class="px-6 py-4 max-w-xs">
                                    @if ($comment->article)
                                        @if ($comment->article->isPublished())
                                            <a
                                                href="{{ route('articles.show', $comment->article) }}"
                                                class="font-medium text-stone-900 hover:text-red-700 transition line-clamp-2"
                                            >
                                                {{ $comment->article->title }}
                                            </a>
                                        @else
                                            <span class="font-medium text-stone-700 line-clamp-2">{{ $comment->article->title }}</span>
                                        @endif
                                    @else
                                        <span class="text-stone-400">—</span>
                                    @endif
                                </td>

                                <td class="px-6 py-4 whitespace-nowrap">
                                    @if ($comment->isHidden())
                                        <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-amber-50 text-amber-700">
                                            Disembunyikan
                                        </span>
                                    @else
                                        <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-emerald-50 text-emerald-700">
                                            Aktif
                                        </span>
                                    @endif
                                </td>

                                <td class="px-6 py-4 whitespace-nowrap text-right">
                                    <div class="inline-flex items-center justify-end gap-2">
                                        @if (! $comment->isHidden())
                                            <form method="POST" action="{{ route('admin.comments.hide', $comment) }}">
                                                @csrf
                                                @method('PATCH')
                                                <button
                                                    type="submit"
                                                    class="px-3 py-1.5 rounded-md border border-amber-200 bg-amber-50 text-xs font-medium text-amber-800 hover:bg-amber-100 transition"
                                                >
                                                    Sembunyikan
                                                </button>
                                            </form>
                                        @endif

                                        <form
                                            method="POST"
                                            action="{{ route('admin.comments.destroy', $comment) }}"
                                            onsubmit="return confirm('Hapus komentar ini beserta seluruh balasannya?')"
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

            @if ($comments->hasPages())
                <div class="px-6 py-4 border-t border-stone-200">
                    {{ $comments->links() }}
                </div>
            @endif
        @endif
    </div>
@endsection
