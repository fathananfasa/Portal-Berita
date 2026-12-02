@props([
    'sidebarCategories' => null,
    'recentCategories' => null,
])

@php
    $allCategories = $sidebarCategories ?? \App\Models\Category::query()->orderBy('name')->get();
    $activeCategory = request()->routeIs('categories.show') ? request()->route('category') : null;
    $searchValue = (string) request()->query('q');
    $today = now()->locale('id')->translatedFormat('l, j F Y');
@endphp

<div
    x-data="{ menuOpen: false }"
    @keydown.escape.window="menuOpen = false"
    @keydown.window.slash.prevent="if (! ['INPUT', 'TEXTAREA', 'SELECT'].includes(document.activeElement.tagName)) { $refs.search?.focus(); }"
>
    <div class="hidden border-b border-ink bg-ink text-paper md:block">
        <div class="wrap flex h-9 items-center justify-between gap-6">
            <p class="font-mono text-[10px] uppercase tracking-[0.18em] text-paper/70">
                {{ $today }}
            </p>
            <div class="flex items-center gap-5 font-mono text-[10px] uppercase tracking-[0.16em] text-paper/70">
                <span>Edisi Digital</span>
                @if (\Illuminate\Support\Facades\Route::has('home'))
                    <a href="{{ route('home') }}#tren" class="transition hover:text-paper">Tren 7 Hari</a>
                @endif
                @auth
                    <span class="text-paper">{{ auth()->user()->name }}</span>
                @else
                    <a href="{{ route('login') }}" class="transition hover:text-paper">masuk</a>
                @endauth
            </div>
        </div>
    </div>

    <header class="border-b border-line bg-paper-raised">
        <div class="wrap">
            <div class="flex items-center gap-3 py-4 md:gap-8 md:py-5">
                <a href="{{ route('home') }}" class="group flex shrink-0 items-center gap-3 text-ink" aria-label="{{ config('app.name', 'Portal Berita') }} — beranda">
                    <x-application-logo class="h-9 w-9 shrink-0 text-ink transition group-hover:text-accent md:h-11 md:w-11" />
                    <span class="flex flex-col leading-none">
                        <span class="font-display text-[22px] font-extrabold uppercase leading-none tracking-[-0.03em] md:text-[28px]">
                            {{ config('app.name', 'Portal Berita') }}
                        </span>
                        <span class="mt-1.5 hidden font-mono text-[9px] uppercase tracking-[0.24em] text-ink-muted sm:block">
                            Berita terkini &middot; terkurasi
                        </span>
                    </span>
                </a>

                <form method="GET" action="{{ route('home') }}" role="search" class="ml-auto hidden w-full max-w-xs lg:block xl:max-w-sm">
                    <label for="search-desktop" class="sr-only">Cari berita</label>
                    <div class="flex items-center gap-2 border border-line-strong bg-white px-3 py-2 transition focus-within:border-accent focus-within:ring-1 focus-within:ring-accent">
                        <svg class="h-4 w-4 shrink-0 text-ink-muted" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true">
                            <circle cx="11" cy="11" r="7" />
                            <path d="M20 20l-3.5-3.5" stroke-linecap="round" />
                        </svg>
                        <input
                            id="search-desktop"
                            x-ref="search"
                            type="search"
                            name="q"
                            value="{{ $searchValue }}"
                            placeholder="Cari berita, topik, atau peristiwa"
                            autocomplete="off"
                            class="w-full border-0 bg-transparent p-0 text-[13px] text-ink placeholder:text-ink-muted focus:ring-0"
                        />
                        <kbd class="hidden shrink-0 rounded-xs border border-line bg-paper px-1.5 py-0.5 font-mono text-[10px] text-ink-muted xl:block">/</kbd>
                    </div>
                </form>

                <div class="ml-auto flex items-center gap-2 lg:ml-0">
                    <button
                        type="button"
                        @click="menuOpen = true"
                        class="inline-flex items-center gap-2 rounded border border-line-strong bg-paper-raised px-3 py-2 text-[13px] font-semibold text-ink transition hover:border-ink hover:bg-white"
                        aria-label="Buka menu kategori dan navigasi"
                    >
                        <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true">
                            <path d="M4 7h16M4 12h16M4 17h10" stroke-linecap="round" />
                        </svg>
                        <span class="hidden sm:inline">Menu</span>
                        <span class="sr-only">☰ menu</span>
                    </button>

                    @guest
                        <a href="{{ route('login') }}" class="btn-ink px-4 py-2 text-[13px]">Masuk</a>
                    @endguest

                    @auth
                        <x-dropdown align="right" width="48">
                            <x-slot name="trigger">
                                <button type="button" class="inline-flex items-center gap-2 rounded border border-line bg-paper-raised py-1.5 pe-3 ps-1.5 text-[13px] font-semibold text-ink transition hover:border-ink hover:bg-white">
                                    <span class="flex h-6 w-6 items-center justify-center rounded-xs bg-moss font-mono text-[11px] font-medium text-paper">
                                        {{ \Illuminate\Support\Str::upper(\Illuminate\Support\Str::substr(auth()->user()->name, 0, 1)) }}
                                    </span>
                                    <span class="hidden max-w-24 truncate sm:block">{{ auth()->user()->name }}</span>
                                    <svg class="h-3.5 w-3.5 text-ink-muted" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true">
                                        <path fill-rule="evenodd" d="M5.293 7.293a1 1 0 011.414 0L10 10.586l3.293-3.293a1 1 0 111.414 1.414l-4 4a1 1 0 01-1.414 0l-4-4a1 1 0 010-1.414z" clip-rule="evenodd" />
                                    </svg>
                                </button>
                            </x-slot>

                            <x-slot name="content">
                                <div class="border-b border-line px-4 py-3">
                                    <p class="truncate text-sm font-semibold text-ink">{{ auth()->user()->name }}</p>
                                    <p class="truncate font-mono text-[10px] text-ink-muted">{{ auth()->user()->email }}</p>
                                </div>

                                @if (auth()->user()->isAdmin() && \Illuminate\Support\Facades\Route::has('admin.dashboard'))
                                    <x-dropdown-link :href="route('admin.dashboard')">
                                        Ruang Redaksi
                                    </x-dropdown-link>
                                @endif

                                <x-dropdown-link :href="route('profile.edit')">
                                    Pengaturan Akun
                                </x-dropdown-link>

                                <form method="POST" action="{{ route('logout') }}">
                                    @csrf
                                    <x-dropdown-link
                                        :href="route('logout')"
                                        onclick="event.preventDefault(); this.closest('form').submit();"
                                    >
                                        Keluar
                                    </x-dropdown-link>
                                </form>
                            </x-slot>
                        </x-dropdown>
                    @endauth
                </div>
            </div>

            <form method="GET" action="{{ route('home') }}" role="search" class="pb-4 lg:hidden">
                <label for="search-mobile-top" class="sr-only">Cari berita</label>
                <div class="flex items-center gap-2 border border-line-strong bg-white px-3 py-2.5 focus-within:border-accent focus-within:ring-1 focus-within:ring-accent">
                    <svg class="h-4 w-4 shrink-0 text-ink-muted" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true">
                        <circle cx="11" cy="11" r="7" />
                        <path d="M20 20l-3.5-3.5" stroke-linecap="round" />
                    </svg>
                    <input
                        id="search-mobile-top"
                        type="search"
                        name="q"
                        value="{{ $searchValue }}"
                        placeholder="Cari berita, topik, atau peristiwa"
                        autocomplete="off"
                        class="w-full border-0 bg-transparent p-0 text-sm text-ink placeholder:text-ink-muted focus:ring-0"
                    />
                </div>
            </form>
        </div>

        <nav aria-label="Kategori berita" class="border-t border-line">
            <div class="wrap">
                <div class="no-scrollbar flex items-stretch gap-1 overflow-x-auto">
                    <a
                        href="{{ route('home') }}"
                        class="flex shrink-0 items-center border-b-2 px-3 py-3 text-[12px] font-semibold uppercase tracking-[0.08em] transition {{ request()->routeIs('home') && ! $activeCategory ? 'border-accent text-accent' : 'border-transparent text-ink-soft hover:border-line-strong hover:text-ink' }}"
                    >
                        Terbaru
                    </a>

                    @foreach ($allCategories as $navCategory)
                        @php
                            $isActive = $activeCategory?->is($navCategory);
                        @endphp
                        <a
                            href="{{ route('categories.show', $navCategory) }}"
                            class="flex shrink-0 items-center border-b-2 px-3 py-3 text-[12px] font-semibold uppercase tracking-[0.08em] transition {{ $isActive ? 'border-accent text-accent' : 'border-transparent text-ink-soft hover:border-line-strong hover:text-ink' }}"
                            @if ($isActive) aria-current="page" @endif
                        >
                            {{ $navCategory->name }}
                        </a>
                    @endforeach
                </div>
            </div>
        </nav>
    </header>

    <div
        x-show="menuOpen"
        x-transition.opacity
        @click="menuOpen = false"
        style="display: none;"
        class="fixed inset-0 z-40 bg-ink/55 backdrop-blur-[2px]"
        aria-hidden="true"
    ></div>

    <aside
        x-show="menuOpen"
        x-transition:enter="transition ease-out duration-300"
        x-transition:enter-start="-translate-x-full"
        x-transition:enter-end="translate-x-0"
        x-transition:leave="transition ease-in duration-200"
        x-transition:leave-start="translate-x-0"
        x-transition:leave-end="-translate-x-full"
        style="display: none;"
        class="fixed inset-y-0 left-0 z-50 flex w-[86vw] max-w-sm flex-col border-r border-line bg-paper-raised shadow-float"
        aria-label="Menu navigasi"
    >
        <div class="flex items-center justify-between border-b border-line px-5 py-4">
            <a href="{{ route('home') }}" class="flex items-center gap-2.5">
                <x-application-logo class="h-8 w-8 text-ink" />
                <span class="font-display text-lg font-extrabold uppercase tracking-tight">{{ config('app.name', 'Portal Berita') }}</span>
            </a>
            <button
                type="button"
                @click="menuOpen = false"
                class="rounded border border-line p-2 text-ink-soft transition hover:border-ink hover:text-ink"
                aria-label="Tutup menu"
            >
                <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true">
                    <path d="M6 6l12 12M18 6L6 18" stroke-linecap="round" />
                </svg>
            </button>
        </div>

        <div class="flex-1 overflow-y-auto px-5 py-5">
            <p class="label-mono">Telusuri kategori</p>
            <nav class="mt-3 grid grid-cols-2 gap-2" aria-label="Semua kategori">
                @forelse ($allCategories as $sidebarCategory)
                    @php
                        $isSidebarActive = $activeCategory?->is($sidebarCategory);
                    @endphp
                    <a
                        href="{{ route('categories.show', $sidebarCategory) }}"
                        class="rounded border px-3 py-2.5 text-sm font-semibold transition {{ $isSidebarActive ? 'border-accent bg-accent-soft text-accent-dark' : 'border-line bg-white text-ink-soft hover:border-line-strong hover:text-ink' }}"
                    >
                        {{ $sidebarCategory->name }}
                    </a>
                @empty
                    <p class="col-span-2 text-sm text-ink-muted">Belum ada kategori.</p>
                @endforelse
            </nav>

            <div class="mt-7 border-t border-line pt-5">
                <p class="label-mono">Jelajahi</p>
                <div class="mt-3 space-y-1">
                    <a href="{{ route('home') }}" class="flex items-center justify-between rounded px-3 py-2.5 text-sm font-medium text-ink-soft transition hover:bg-paper-deep hover:text-ink">
                        Beranda
                        <span class="font-mono text-[10px] text-ink-muted">01</span>
                    </a>
                    <a href="{{ route('home') }}#tren" class="flex items-center justify-between rounded px-3 py-2.5 text-sm font-medium text-ink-soft transition hover:bg-paper-deep hover:text-ink">
                        Sedang ramai
                        <span class="font-mono text-[10px] text-ink-muted">02</span>
                    </a>
                    @auth
                        <a href="{{ route('profile.edit') }}" class="flex items-center justify-between rounded px-3 py-2.5 text-sm font-medium text-ink-soft transition hover:bg-paper-deep hover:text-ink">
                            Pengaturan akun
                            <span class="font-mono text-[10px] text-ink-muted">03</span>
                        </a>
                    @endauth
                </div>
            </div>
        </div>

        <div class="border-t border-line p-5">
            @guest
                <a href="{{ route('login') }}" class="btn-primary w-full">Masuk ke akun</a>
                @if (\Illuminate\Support\Facades\Route::has('register'))
                    <a href="{{ route('register') }}" class="mt-2 block text-center text-sm font-medium text-ink-soft underline decoration-line-strong underline-offset-4 hover:text-ink">
                        Belum punya akun? Daftar
                    </a>
                @endif
            @endguest

            @auth
                <div class="flex items-center justify-between gap-3">
                    <div class="min-w-0">
                        <p class="truncate text-sm font-semibold text-ink">{{ auth()->user()->name }}</p>
                        <p class="truncate font-mono text-[10px] text-ink-muted">{{ auth()->user()->email }}</p>
                    </div>
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button type="submit" class="btn-outline px-3 py-2 text-xs">Keluar</button>
                    </form>
                </div>
            @endauth
        </div>
    </aside>
</div>
