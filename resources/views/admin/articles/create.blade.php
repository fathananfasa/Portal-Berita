@extends('layouts.admin')

@section('title', 'Buat Artikel — Admin')

@section('content')
    <div class="max-w-3xl space-y-6">
        <div class="flex items-center justify-between gap-4">
            <div>
                <h1 class="text-2xl font-bold tracking-tight text-stone-900">Buat Artikel</h1>
                <p class="mt-1 text-sm text-stone-600">Artikel baru akan disimpan sebagai draf sebelum dipublikasikan.</p>
            </div>

            <a
                href="{{ route('admin.articles.index') }}"
                class="text-sm font-medium text-stone-600 hover:text-stone-900"
            >
                &larr; Kembali
            </a>
        </div>

        <form
            method="POST"
            action="{{ route('admin.articles.store') }}"
            enctype="multipart/form-data"
            class="bg-white border border-stone-200 rounded-lg p-6 space-y-6"
        >
            @csrf

            @include('admin.articles._form', ['article' => null, 'categories' => $categories])

            <div class="flex items-center justify-end gap-3 pt-4 border-t border-stone-100">
                <a
                    href="{{ route('admin.articles.index') }}"
                    class="px-4 py-2 rounded-md border border-stone-300 text-sm font-medium text-stone-700 hover:bg-stone-50 transition"
                >
                    Batal
                </a>
                <button
                    type="submit"
                    class="px-4 py-2 rounded-md bg-red-700 text-sm font-medium text-white hover:bg-red-800 transition"
                >
                    Simpan Draf
                </button>
            </div>
        </form>
    </div>
@endsection
