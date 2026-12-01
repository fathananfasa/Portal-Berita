@props([
    'articles' => collect(),
])

@if ($articles->isNotEmpty())
    <div class="trending-carousel overflow-hidden">
        <div class="trending-carousel-track">
            @foreach ([false, true] as $isDuplicate)
                <div
                    class="flex gap-4 pr-4 shrink-0"
                    @if ($isDuplicate) aria-hidden="true" @endif
                >
                    @foreach ($articles as $item)
                        @php
                            $itemUrl = route('articles.show', $item);
                            $itemImageUrl = null;
                            if ($item->image_path) {
                                $itemImageUrl = \Illuminate\Support\Str::startsWith($item->image_path, ['http://', 'https://', '/'])
                                    ? $item->image_path
                                    : \Illuminate\Support\Facades\Storage::disk('public')->url($item->image_path);
                            }
                        @endphp

                        <article class="w-64 sm:w-72 shrink-0 group bg-white border border-stone-200 rounded-lg overflow-hidden shadow-sm hover:shadow-md transition flex flex-col">
                            <a
                                href="{{ $itemUrl }}"
                                @if ($isDuplicate) tabindex="-1" @endif
                                class="block overflow-hidden bg-stone-100"
                            >
                                @if ($itemImageUrl)
                                    <img
                                        src="{{ $itemImageUrl }}"
                                        alt="{{ $isDuplicate ? '' : $item->title }}"
                                        class="w-full h-36 object-cover group-hover:scale-[1.02] transition duration-300"
                                    />
                                @else
                                    <div class="w-full h-36 bg-stone-200 flex items-center justify-center text-stone-400 text-xs">
                                        Tanpa gambar
                                    </div>
                                @endif
                            </a>

                            <div class="p-4 flex-1 flex flex-col justify-between gap-2">
                                <div class="space-y-1.5">
                                    <div class="flex items-center justify-between gap-2 text-[11px]">
                                        @if ($item->category)
                                            <span class="font-semibold uppercase tracking-wide text-red-700 truncate">
                                                {{ $item->category->name }}
                                            </span>
                                        @endif

                                        @if ($item->published_at)
                                            <time
                                                datetime="{{ $item->published_at->toIso8601String() }}"
                                                class="text-stone-500 shrink-0"
                                            >
                                                {{ $item->published_at->format('d M Y') }}
                                            </time>
                                        @endif
                                    </div>

                                    <h3 class="text-sm font-semibold leading-snug text-stone-900 group-hover:text-red-700 transition line-clamp-2">
                                        <a
                                            href="{{ $itemUrl }}"
                                            @if ($isDuplicate) tabindex="-1" @endif
                                        >
                                            {{ $item->title }}
                                        </a>
                                    </h3>
                                </div>
                            </div>
                        </article>
                    @endforeach
                </div>
            @endforeach
        </div>
    </div>
@endif
