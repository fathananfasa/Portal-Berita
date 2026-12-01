@php
    $selectedCategory = (string) old('category_id', $article?->category_id ?? '');
    $existingImageUrl = null;

    if ($article?->image_path) {
        $existingImageUrl = \Illuminate\Support\Str::startsWith($article->image_path, ['http://', 'https://', '/'])
            ? $article->image_path
            : \Illuminate\Support\Facades\Storage::disk('public')->url($article->image_path);
    }
@endphp

<div x-data="{ categoryId: @js($selectedCategory) }" class="space-y-6">
    <div>
        <label for="title" class="block text-sm font-medium text-stone-800">Judul</label>
        <input
            id="title"
            name="title"
            type="text"
            value="{{ old('title', $article?->title ?? '') }}"
            required
            maxlength="255"
            class="mt-1.5 block w-full rounded-md border-stone-300 shadow-sm focus:border-red-600 focus:ring-red-600 text-sm"
            placeholder="Masukkan judul artikel"
        />
        @error('title')
            <p class="mt-1.5 text-xs text-red-600">{{ $message }}</p>
        @enderror
    </div>

    <div class="space-y-3">
        <div>
            <label for="category_id" class="block text-sm font-medium text-stone-800">Kategori</label>
            <select
                id="category_id"
                name="category_id"
                x-model="categoryId"
                required
                class="mt-1.5 block w-full rounded-md border-stone-300 shadow-sm focus:border-red-600 focus:ring-red-600 text-sm"
            >
                <option value="" disabled>Pilih kategori</option>
                @foreach ($categories as $category)
                    <option value="{{ $category->id }}" @selected($selectedCategory === (string) $category->id)>
                        {{ $category->name }}
                    </option>
                @endforeach
                <option value="new" @selected($selectedCategory === 'new')>Tambah kategori</option>
            </select>
            @error('category_id')
                <p class="mt-1.5 text-xs text-red-600">{{ $message }}</p>
            @enderror
        </div>

        <div x-show="categoryId === 'new'" @if ($selectedCategory !== 'new') style="display: none;" @endif>
            <label for="new_category" class="block text-sm font-medium text-stone-800">Nama Kategori Baru</label>
            <input
                id="new_category"
                name="new_category"
                type="text"
                value="{{ old('new_category') }}"
                x-bind:required="categoryId === 'new'"
                maxlength="255"
                class="mt-1.5 block w-full rounded-md border-stone-300 shadow-sm focus:border-red-600 focus:ring-red-600 text-sm"
                placeholder="Contoh: Budaya"
            />
            @error('new_category')
                <p class="mt-1.5 text-xs text-red-600">{{ $message }}</p>
            @enderror
        </div>
    </div>

    <div>
        <label for="image" class="block text-sm font-medium text-stone-800">Gambar</label>

        @if ($existingImageUrl)
            <div class="mt-2 mb-3">
                <img
                    src="{{ $existingImageUrl }}"
                    alt="{{ $article->title }}"
                    class="h-40 w-auto rounded-md border border-stone-200 object-cover"
                />
            </div>
        @endif

        <input
            id="image"
            name="image"
            type="file"
            accept="image/*"
            class="mt-1.5 block w-full text-sm text-stone-700 file:mr-4 file:py-2 file:px-4 file:rounded-md file:border-0 file:text-sm file:font-medium file:bg-stone-100 file:text-stone-800 hover:file:bg-stone-200"
        />
        <p class="mt-1 text-xs text-stone-500">Opsional. Format gambar maksimal 2 MB.</p>
        @error('image')
            <p class="mt-1.5 text-xs text-red-600">{{ $message }}</p>
        @enderror
    </div>

    <div>
        <label for="body" class="block text-sm font-medium text-stone-800">Isi artikel</label>
        <textarea
            id="body"
            name="body"
            rows="12"
            required
            class="mt-1.5 block w-full rounded-md border-stone-300 shadow-sm focus:border-red-600 focus:ring-red-600 text-sm"
            placeholder="Tulis isi artikel di sini..."
        >{{ old('body', $article?->body ?? '') }}</textarea>
        @error('body')
            <p class="mt-1.5 text-xs text-red-600">{{ $message }}</p>
        @enderror
    </div>
</div>
