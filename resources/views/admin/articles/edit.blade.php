@extends('layouts.admin')

@section('title', 'Sunting artikel — Ruang Redaksi')

@section('content')
    <div class="max-w-6xl space-y-6">
        <nav aria-label="Remah roti" class="flex items-center gap-2 font-mono text-[10px] uppercase tracking-[0.12em] text-ink-muted">
            <a href="{{ route('admin.articles.index') }}" class="transition hover:text-ink">Artikel</a>
            <span aria-hidden="true">/</span>
            <span class="text-ink-soft">Sunting</span>
        </nav>

        <div class="flex flex-col gap-3 sm:flex-row sm:items-end sm:justify-between">
            <div>
                <div class="flex flex-wrap items-center gap-2.5">
                    <h1 class="font-display text-3xl font-extrabold tracking-[-0.03em] text-ink">Sunting artikel</h1>
                    <span class="inline-flex items-center gap-1.5 rounded-xs px-2 py-1 font-mono text-[9px] font-medium uppercase tracking-[0.08em] {{ $article->isPublished() ? 'bg-moss-soft text-moss-dark' : 'bg-accent-soft text-accent-dark' }}">
                        <span class="h-1.5 w-1.5 rounded-full {{ $article->isPublished() ? 'bg-signal-green' : 'bg-accent' }}"></span>
                        {{ $article->isPublished() ? 'Terbit' : 'Draf' }}
                    </span>
                </div>
                <p class="mt-1.5 max-w-2xl text-sm text-ink-soft">
                    Menyimpan perubahan mengembalikan artikel ke status draf. Terbitkan ulang setelah revisi selesai ditinjau.
                </p>
            </div>
            <a href="{{ route('admin.articles.index') }}" class="inline-flex items-center gap-2 font-mono text-[10px] uppercase tracking-[0.12em] text-ink-muted transition hover:text-ink">
                <svg class="h-3.5 w-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true">
                    <path d="M19 12H5M11 18l-6-6 6-6" stroke-linecap="round" stroke-linejoin="round" />
                </svg>
                Kembali ke daftar
            </a>
        </div>

        @if ($article->isPublished())
            <div class="flex items-start gap-3 border border-accent/25 bg-accent-soft px-4 py-3 text-sm text-accent-dark">
                <svg class="mt-0.5 h-4 w-4 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true">
                    <path d="M12 9v4M12 17h.01M10.3 3.9L2.6 17.2A2 2 0 004.3 20h15.4a2 2 0 001.7-2.8L13.7 3.9a2 2 0 00-3.4 0z" stroke-linecap="round" stroke-linejoin="round" />
                </svg>
                <p><span class="font-semibold">Artikel ini sedang tayang.</span> Setelah disimpan, artikel kembali menjadi draf dan tidak terlihat publik sampai diterbitkan ulang.</p>
            </div>
        @endif

        <form method="POST" action="{{ route('admin.articles.update', $article) }}" enctype="multipart/form-data" class="border border-line bg-paper-raised p-5 sm:p-6 lg:p-7">
            @csrf
            @method('PUT')

            @include('admin.articles._form', ['article' => $article, 'categories' => $categories])

            <div class="mt-7 flex flex-col gap-3 border-t border-line pt-5 sm:flex-row sm:items-center sm:justify-between">
                <p class="font-mono text-[9px] uppercase tracking-[0.12em] text-ink-muted">
                    Terakhir diperbarui {{ $article->updated_at->translatedFormat('j M Y, H.i') }}
                </p>
                <div class="flex items-center gap-2">
                    <a href="{{ route('admin.articles.index') }}" class="btn-ghost px-4 py-2 text-xs">Batal</a>
                    <button type="submit" class="btn-primary px-4 py-2 text-xs">Simpan perubahan</button>
                </div>
            </div>
        </form>
    </div>
@endsection
