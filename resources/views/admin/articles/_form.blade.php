@php
    $selectedCategory = (string) old('category_id', $article?->category_id ?? '');
    $existingImageUrl = $article?->imageUrl();
@endphp

<div x-data="{ categoryId: @js($selectedCategory) }" class="grid gap-7 lg:grid-cols-12 lg:gap-8">
    <div class="space-y-6 lg:col-span-8">
        <div>
            <div class="flex items-baseline justify-between gap-3">
                <label for="title" class="block text-[13px] font-semibold text-ink-soft">Judul artikel</label>
                <span class="font-mono text-[9px] uppercase tracking-[0.1em] text-ink-muted">Wajib</span>
            </div>
            <input
                id="title"
                name="title"
                type="text"
                value="{{ old('title', $article?->title ?? '') }}"
                required
                maxlength="255"
                class="mt-2 block w-full border-0 border-b-2 border-line-strong bg-transparent px-0 py-2.5 font-display text-2xl font-bold leading-tight tracking-[-0.02em] text-ink placeholder:text-ink-muted/60 focus:border-accent focus:ring-0 sm:text-3xl"
                placeholder="Tulis judul yang jelas dan spesifik"
                autofocus
            />
            <p class="mt-2 text-xs text-ink-muted">Judul tampil sebagai headline di beranda dan halaman artikel.</p>
            @error('title')
                <p class="mt-1.5 text-xs font-medium text-signal-red">{{ $message }}</p>
            @enderror
        </div>

        <div>
            <div class="flex items-center justify-between gap-3">
                <label for="body" class="block text-[13px] font-semibold text-ink-soft">Isi artikel</label>
                <span class="font-mono text-[9px] uppercase tracking-[0.1em] text-ink-muted">Teks</span>
            </div>
            <textarea
                id="body"
                name="body"
                rows="18"
                required
                class="mt-2 block w-full resize-y rounded border border-line-strong bg-white px-4 py-4 font-serif text-[16px] leading-relaxed text-ink shadow-none placeholder:text-ink-muted focus:border-accent focus:ring-1 focus:ring-accent"
                placeholder="Tulis isi artikel di sini. Pisahkan paragraf dengan satu baris kosong."
            >{{ old('body', $article?->body ?? '') }}</textarea>
            <p class="mt-2 flex flex-wrap items-center gap-x-4 gap-y-1 text-xs text-ink-muted">
                <span>Pisahkan paragraf dengan baris kosong.</span>
                <span class="font-mono text-[10px]">Format dasar: &lt;strong&gt;, &lt;em&gt;, &lt;ul&gt;, &lt;a&gt;</span>
            </p>
            @error('body')
                <p class="mt-1.5 text-xs font-medium text-signal-red">{{ $message }}</p>
            @enderror
        </div>
    </div>

    <aside class="space-y-6 lg:col-span-4 lg:border-l lg:border-line lg:pl-7">
        <div>
            <label for="category_id" class="block text-[13px] font-semibold text-ink-soft">Kategori</label>
            <select
                id="category_id"
                name="category_id"
                x-model="categoryId"
                required
                class="mt-2 block w-full rounded border border-line-strong bg-white px-3 py-2.5 text-sm text-ink shadow-none focus:border-accent focus:ring-1 focus:ring-accent"
            >
                <option value="" disabled>Pilih kategori</option>
                @foreach ($categories as $category)
                    <option value="{{ $category->id }}" @selected($selectedCategory === (string) $category->id)>
                        {{ $category->name }}
                    </option>
                @endforeach
                <option value="new" @selected($selectedCategory === 'new')>Tambah kategori</option>
            </select>
            <p class="mt-2 text-xs text-ink-muted">Kelompokkan artikel agar mudah ditemukan pembaca.</p>
            @error('category_id')
                <p class="mt-1.5 text-xs font-medium text-signal-red">{{ $message }}</p>
            @enderror
        </div>

        <div x-show="categoryId === 'new'" x-cloak class="border-t border-line pt-5">
            <label for="new_category" class="block text-[13px] font-semibold text-ink-soft">Nama kategori baru</label>
            <input
                id="new_category"
                name="new_category"
                type="text"
                value="{{ old('new_category') }}"
                x-bind:required="categoryId === 'new'"
                maxlength="255"
                class="field mt-2"
                placeholder="Contoh: Budaya"
            />
            @error('new_category')
                <p class="mt-1.5 text-xs font-medium text-signal-red">{{ $message }}</p>
            @enderror
        </div>

        <div class="border-t border-line pt-5">
            <div class="flex items-baseline justify-between gap-2">
                <label for="image" class="block text-[13px] font-semibold text-ink-soft">Gambar utama</label>
                <span class="font-mono text-[9px] uppercase tracking-[0.1em] text-ink-muted">Opsional</span>
            </div>

            @if ($existingImageUrl)
                <div class="mt-2 overflow-hidden border border-line">
                    <img
                        src="{{ $existingImageUrl }}"
                        alt="{{ $article->title }}"
                        class="aspect-[16/10] w-full object-cover"
                        onerror="this.style.display='none'; this.nextElementSibling.style.display='flex';"
                    />
                    <div class="cover-fallback hidden aspect-[16/10] w-full items-center justify-center font-mono text-[9px] uppercase tracking-[0.14em] text-moss/60">
                        Gambar tidak tersedia
                    </div>
                </div>
            @endif

            <input
                id="image"
                name="image"
                type="file"
                accept="image/*"
                class="mt-3 block w-full text-sm text-ink-soft file:mr-3 file:rounded file:border-0 file:bg-ink file:px-3 file:py-2 file:text-xs file:font-semibold file:text-paper hover:file:bg-moss"
            />
            <p class="mt-2 text-xs text-ink-muted">
                {{ $existingImageUrl ? 'Unggah gambar baru untuk menggantikan gambar saat ini.' : 'Format JPG, PNG, atau WebP. Maksimal 2 MB.' }}
            </p>
            @error('image')
                <p class="mt-1.5 text-xs font-medium text-signal-red">{{ $message }}</p>
            @enderror
        </div>

        <div class="border-t border-line pt-5">
            <div class="flex items-start gap-2.5 rounded border border-line bg-paper px-3 py-3">
                <svg class="mt-0.5 h-4 w-4 shrink-0 text-ink-muted" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" aria-hidden="true">
                    <circle cx="12" cy="12" r="9" /><path d="M12 11v5M12 8h.01" stroke-linecap="round" />
                </svg>
                <p class="text-xs leading-relaxed text-ink-soft">
                    Artikel tersimpan sebagai <span class="font-semibold text-ink">draf</span>. Setelah ditinjau, terbitkan dari daftar artikel agar tampil untuk publik.
                </p>
            </div>
        </div>
    </aside>
</div>
