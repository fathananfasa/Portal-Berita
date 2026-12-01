@props([
    'sidebarCategories' => null,
    'recentCategories' => null,
])

@php
    $sidebarCategories ??= \App\Models\Category::query()->orderBy('name')->get();
    $recentCategories ??= \App\Models\Article::published()
        ->with('category')
        ->latest('published_at')
        ->latest('id')
        ->take(12)
        ->get()
        ->pluck('category')
        ->filter()
        ->unique('id')
        ->take(5)
        ->values();
@endphp

<div x-data="{ sidebarOpen: false }" @keydown.escape.window="sidebarOpen = false">
    <header class="bg-white border-b border-stone-200 sticky top-0 z-30">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex items-center justify-between h-16 gap-4">
                <div class="flex items-center gap-4 sm:gap-6">
                    <a href="{{ route('home') }}" class="flex items-center gap-2.5 shrink-0 text-stone-900 hover:text-red-700 transition">
                        <x-application-logo class="h-8 w-8 fill-current text-red-700" />
                        <span class="font-bold text-lg tracking-tight">{{ config('app.name', 'Portal Berita') }}</span>
                    </a>

                    <button
                        type="button"
                        @click="sidebarOpen = true"
                        class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-md border border-stone-300 bg-stone-50 text-sm font-medium text-stone-800 hover:bg-stone-100 hover:border-stone-400 focus:outline-none focus:ring-2 focus:ring-red-600 transition"
                        aria-label="Buka menu kategori"
                    >☰ menu</button>
                </div>

                <div class="flex items-center gap-3">
                    @guest
                        <a
                            href="{{ route('login') }}"
                            class="inline-flex items-center px-4 py-2 rounded-md bg-stone-900 text-white text-sm font-medium hover:bg-red-700 focus:outline-none focus:ring-2 focus:ring-red-600 transition"
                        >masuk</a>
                    @endguest

                    @auth
                        <x-dropdown align="right" width="48">
                            <x-slot name="trigger">
                                <button
                                    type="button"
                                    class="inline-flex items-center px-3 py-2 border border-stone-200 text-sm leading-4 font-medium rounded-md text-stone-700 bg-white hover:bg-stone-50 hover:text-stone-900 focus:outline-none transition"
                                >
                                    <span>{{ Auth::user()->name }}</span>
                                    <svg class="ms-1.5 h-4 w-4 fill-current" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20">
                                        <path fill-rule="evenodd" d="M5.293 7.293a1 1 0 011.414 0L10 10.586l3.293-3.293a1 1 0 111.414 1.414l-4 4a1 1 0 01-1.414 0l-4-4a1 1 0 010-1.414z" clip-rule="evenodd" />
                                    </svg>
                                </button>
                            </x-slot>

                            <x-slot name="content">
                                @if (Auth::user()->isAdmin() && \Illuminate\Support\Facades\Route::has('admin.dashboard'))
                                    <x-dropdown-link :href="route('admin.dashboard')">
                                        Dashboard Admin
                                    </x-dropdown-link>
                                @endif

                                <x-dropdown-link :href="route('profile.edit')">
                                    {{ __('Profile') }}
                                </x-dropdown-link>

                                <form method="POST" action="{{ route('logout') }}">
                                    @csrf
                                    <x-dropdown-link
                                        :href="route('logout')"
                                        onclick="event.preventDefault(); this.closest('form').submit();"
                                    >
                                        {{ __('Log Out') }}
                                    </x-dropdown-link>
                                </form>
                            </x-slot>
                        </x-dropdown>
                    @endauth
                </div>
            </div>
        </div>

        @if ($recentCategories->isNotEmpty())
            <nav aria-label="Kategori berita terbaru" class="border-t border-stone-100 bg-stone-50/80">
                <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                    <div class="flex items-center gap-2 overflow-x-auto py-2.5 no-scrollbar">
                        @foreach ($recentCategories as $navCategory)
                            @php
                                $isActive = request()->routeIs('categories.show')
                                    && request()->route('category')?->is($navCategory);
                            @endphp
                            <a
                                href="{{ route('categories.show', $navCategory) }}"
                                class="shrink-0 px-3 py-1 rounded-full text-xs font-medium transition {{ $isActive ? 'bg-red-700 text-white' : 'bg-white text-stone-700 border border-stone-200 hover:border-red-300 hover:text-red-700' }}"
                            >
                                {{ $navCategory->name }}
                            </a>
                        @endforeach
                    </div>
                </div>
            </nav>
        @endif
    </header>

    <!-- Backdrop -->
    <div
        x-show="sidebarOpen"
        x-transition.opacity
        @click="sidebarOpen = false"
        style="display: none;"
        class="fixed inset-0 bg-stone-900/50 z-40"
        aria-hidden="true"
    ></div>

    <!-- Category Sidebar -->
    <aside
        x-show="sidebarOpen"
        x-transition:enter="transition ease-out duration-200"
        x-transition:enter-start="-translate-x-full"
        x-transition:enter-end="translate-x-0"
        x-transition:leave="transition ease-in duration-150"
        x-transition:leave-start="translate-x-0"
        x-transition:leave-end="-translate-x-full"
        style="display: none;"
        class="fixed inset-y-0 left-0 w-72 max-w-[85vw] bg-white border-r border-stone-200 shadow-xl z-50 flex flex-col"
        aria-label="Sidebar kategori"
    >
        <div class="flex items-center justify-between px-5 h-16 border-b border-stone-200">
            <span class="font-bold text-base text-stone-900">Semua Kategori</span>
            <button
                type="button"
                @click="sidebarOpen = false"
                class="p-1.5 rounded-md text-stone-500 hover:text-stone-900 hover:bg-stone-100 focus:outline-none focus:ring-2 focus:ring-red-600"
                aria-label="Tutup menu"
            >
                <svg class="h-5 w-5" viewBox="0 0 20 20" fill="currentColor">
                    <path fill-rule="evenodd" d="M4.293 4.293a1 1 0 011.414 0L10 8.586l4.293-4.293a1 1 0 111.414 1.414L11.414 10l4.293 4.293a1 1 0 01-1.414 1.414L10 11.414l-4.293 4.293a1 1 0 01-1.414-1.414L8.586 10 4.293 5.707a1 1 0 010-1.414z" clip-rule="evenodd" />
                </svg>
            </button>
        </div>

        <nav class="flex-1 overflow-y-auto px-4 py-4 space-y-1">
            <a
                href="{{ route('home') }}"
                class="block px-3 py-2 rounded-md text-sm font-medium {{ request()->routeIs('home') ? 'bg-red-50 text-red-700' : 'text-stone-700 hover:bg-stone-100' }}"
            >
                Beranda
            </a>

            <div class="pt-2 mt-2 border-t border-stone-100 space-y-1">
                @forelse ($sidebarCategories as $sidebarCategory)
                    @php
                        $isSidebarActive = request()->routeIs('categories.show')
                            && request()->route('category')?->is($sidebarCategory);
                    @endphp
                    <a
                        href="{{ route('categories.show', $sidebarCategory) }}"
                        class="block px-3 py-2 rounded-md text-sm transition {{ $isSidebarActive ? 'bg-red-50 text-red-700 font-semibold' : 'text-stone-700 hover:bg-stone-100 hover:text-stone-900' }}"
                    >
                        {{ $sidebarCategory->name }}
                    </a>
                @empty
                    <p class="px-3 py-2 text-sm text-stone-500">Belum ada kategori.</p>
                @endforelse
            </div>
        </nav>
    </aside>
</div>
