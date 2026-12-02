@props([
    'articles' => collect(),
    'tone' => 'light',
    'ranked' => false,
])

@if ($articles->isNotEmpty())
    <div class="trending-carousel overflow-hidden" aria-label="Berita pilihan, bergulir otomatis">
        <div class="trending-carousel-track">
            @foreach ([false, true] as $isDuplicate)
                <div class="flex shrink-0 gap-4 pr-4" @if ($isDuplicate) aria-hidden="true" @endif>
                    @foreach ($articles as $index => $item)
                        @php
                            $itemUrl = route('articles.show', $item);
                            $rank = str_pad((string) ($index + 1), 2, '0', STR_PAD_LEFT);
                        @endphp

                        @if ($tone === 'dark')
                            <a
                                href="{{ $itemUrl }}"
                                @if ($isDuplicate) tabindex="-1" @endif
                                class="group flex w-[19rem] shrink-0 items-start gap-3 border-l border-paper/20 py-1 pl-4 pr-2 transition hover:border-accent sm:w-[22rem]"
                            >
                                <span class="mt-0.5 font-mono text-[13px] font-medium leading-none text-accent">
                                    {{ $rank }}
                                </span>
                                <span class="min-w-0">
                                    <span class="block font-mono text-[9px] uppercase tracking-[0.14em] text-paper/45">
                                        {{ $item->category?->name ?? 'Berita' }}
                                    </span>
                                    <span class="mt-1 block font-display text-[15px] font-semibold leading-snug tracking-tight text-paper/80 transition group-hover:text-paper">
                                        {{ $item->title }}
                                    </span>
                                    <span class="mt-2 block font-mono text-[9px] uppercase tracking-[0.1em] text-paper/40">
                                        @if ($item->published_at)
                                            {{ $item->published_at->translatedFormat('j M') }} &middot;
                                        @endif
                                        {{ $item->readingMinutes() }} menit baca
                                    </span>
                                </span>
                            </a>
                        @else
                            <article class="group w-[17rem] shrink-0 sm:w-[19rem]">
                                <a href="{{ $itemUrl }}" @if ($isDuplicate) tabindex="-1" @endif class="block overflow-hidden border border-line">
                                    <x-article-cover :article="$item" class="aspect-[16/10] w-full" />
                                </a>

                                <div class="mt-3">
                                    <div class="flex items-center justify-between gap-2 font-mono text-[9px] uppercase tracking-[0.12em] text-ink-muted">
                                        <span class="text-accent-dark">{{ $item->category?->name ?? 'Berita' }}</span>
                                        @if ($item->published_at)
                                            <time datetime="{{ $item->published_at->toIso8601String() }}">{{ $item->published_at->translatedFormat('j M') }}</time>
                                        @endif
                                    </div>
                                    <h3 class="mt-1.5 line-clamp-2 font-display text-[15px] font-bold leading-snug tracking-tight text-ink transition group-hover:text-accent-dark">
                                        <a href="{{ $itemUrl }}" @if ($isDuplicate) tabindex="-1" @endif>
                                            {{ $item->title }}
                                        </a>
                                    </h3>
                                </div>
                            </article>
                        @endif
                    @endforeach
                </div>
            @endforeach
        </div>
    </div>
@endif
