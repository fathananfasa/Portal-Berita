@extends('layouts.admin')

@section('title', 'Tulis artikel — Ruang Redaksi')

@section('content')
    <div class="max-w-6xl space-y-6">
        <nav aria-label="Remah roti" class="flex items-center gap-2 font-mono text-[10px] uppercase tracking-[0.12em] text-ink-muted">
            <a href="{{ route('admin.articles.index') }}" class="transition hover:text-ink">Artikel</a>
            <span aria-hidden="true">/</span>
            <span class="text-ink-soft">Tulis baru</span>
        </nav>

        <div class="flex flex-col gap-3 sm:flex-row sm:items-end sm:justify-between">
            <div>
                <h1 class="font-display text-3xl font-extrabold tracking-[-0.03em] text-ink">Tulis artikel baru</h1>
                <p class="mt-1.5 text-sm text-ink-soft">Lengkapi judul, kategori, gambar, dan isi. Simpan sebagai draf sebelum diterbitkan.</p>
            </div>
            <a href="{{ route('admin.articles.index') }}" class="inline-flex items-center gap-2 font-mono text-[10px] uppercase tracking-[0.12em] text-ink-muted transition hover:text-ink">
                <svg class="h-3.5 w-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true">
                    <path d="M19 12H5M11 18l-6-6 6-6" stroke-linecap="round" stroke-linejoin="round" />
                </svg>
                Kembali ke daftar
            </a>
        </div>

        <form method="POST" action="{{ route('admin.articles.store') }}" enctype="multipart/form-data" class="border border-line bg-paper-raised p-5 sm:p-6 lg:p-7">
            @csrf

            @include('admin.articles._form', ['article' => null, 'categories' => $categories])

            <div class="mt-7 flex flex-col gap-3 border-t border-line pt-5 sm:flex-row sm:items-center sm:justify-between">
                <p class="font-mono text-[9px] uppercase tracking-[0.12em] text-ink-muted">
                    Status setelah disimpan: Draf
                </p>
                <div class="flex items-center gap-2">
                    <a href="{{ route('admin.articles.index') }}" class="btn-ghost px-4 py-2 text-xs">Batal</a>
                    <button type="submit" class="btn-primary px-4 py-2 text-xs">Simpan draf</button>
                </div>
            </div>
        </form>
    </div>
@endsection
