<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">
        <meta name="theme-color" content="#111A15">

        <title>@yield('title', 'Ruang Redaksi — '.config('app.name', 'Portal Berita'))</title>

        <link rel="icon" type="image/png" href="{{ asset('favicon.png') }}">

        <link rel="preconnect" href="https://fonts.googleapis.com">
        <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
        <link href="https://fonts.googleapis.com/css2?family=Bricolage+Grotesque:opsz,wght@12..96,300..800&family=IBM+Plex+Mono:wght@400;500&family=Source+Serif+4:ital,opsz,wght@0,8..60,400..700;1,8..60,400..600&display=swap" rel="stylesheet" />

        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="min-h-screen bg-paper font-sans text-ink antialiased">
        <div x-data="{ sidebarOpen: false }" @keydown.escape.window="sidebarOpen = false" class="min-h-screen lg:flex">
            <header class="sticky top-0 z-30 border-b border-ink bg-ink text-paper lg:hidden">
                <div class="flex h-14 items-center justify-between gap-3 px-4">
                    <div class="flex items-center gap-3">
                        <button
                            type="button"
                            @click="sidebarOpen = true"
                            class="rounded border border-paper/20 p-2 text-paper/80 transition hover:border-paper/50 hover:text-paper"
                            aria-label="Buka menu admin"
                        >
                            <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true">
                                <path d="M4 7h16M4 12h16M4 17h16" stroke-linecap="round" />
                            </svg>
                        </button>
                        <a href="{{ route('admin.dashboard') }}" class="flex items-center gap-2.5">
                            <x-application-logo class="h-8 w-auto" />
                            <span class="font-display text-sm font-extrabold uppercase tracking-tight">Ruang Redaksi</span>
                        </a>
                    </div>

                    <a href="{{ route('admin.articles.create') }}" class="btn-primary px-3 py-1.5 text-[11px]">Tulis</a>
                </div>
            </header>

            <div
                x-show="sidebarOpen"
                x-transition.opacity
                @click="sidebarOpen = false"
                style="display: none;"
                class="fixed inset-0 z-40 bg-ink/60 lg:hidden"
                aria-hidden="true"
            ></div>

            <aside
                x-show="true"
                :class="sidebarOpen ? 'translate-x-0' : '-translate-x-full lg:translate-x-0'"
                class="fixed inset-y-0 left-0 z-50 flex w-64 shrink-0 flex-col border-r border-ink bg-ink text-paper transition-transform duration-200 lg:static lg:z-auto lg:translate-x-0"
                aria-label="Navigasi admin"
            >
                <div class="flex h-16 items-center justify-between border-b border-paper/10 px-5">
                    <a href="{{ route('admin.dashboard') }}" class="flex items-center gap-2.5">
                        <x-application-logo class="h-9 w-auto" />
                        <span class="flex flex-col leading-none">
                            <span class="font-display text-sm font-extrabold uppercase tracking-tight">Ruang Redaksi</span>
                            <span class="mt-1 font-mono text-[8px] uppercase tracking-[0.18em] text-paper/45">{{ config('app.name', 'WinniCode') }}</span>
                        </span>
                    </a>

                    <button
                        type="button"
                        @click="sidebarOpen = false"
                        class="rounded p-1.5 text-paper/60 transition hover:bg-paper/10 hover:text-paper lg:hidden"
                        aria-label="Tutup menu admin"
                    >
                        <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true">
                            <path d="M6 6l12 12M18 6L6 18" stroke-linecap="round" />
                        </svg>
                    </button>
                </div>

                <nav class="flex-1 overflow-y-auto px-3 py-5">
                    <p class="px-2 font-mono text-[9px] uppercase tracking-[0.18em] text-paper/35">Kerja hari ini</p>

                    <div class="mt-3 space-y-1">
                        <a
                            href="{{ route('admin.dashboard') }}"
                            class="flex items-center gap-3 rounded px-3 py-2.5 text-sm font-medium transition {{ request()->routeIs('admin.dashboard') ? 'bg-paper/10 text-paper' : 'text-paper/60 hover:bg-paper/5 hover:text-paper' }}"
                        >
                            <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" aria-hidden="true">
                                <rect x="3" y="3" width="7" height="7" rx="1.5" /><rect x="14" y="3" width="7" height="7" rx="1.5" /><rect x="3" y="14" width="7" height="7" rx="1.5" /><rect x="14" y="14" width="7" height="7" rx="1.5" />
                            </svg>
                            Ringkasan
                        </a>

                        <a
                            href="{{ route('admin.articles.index') }}"
                            class="flex items-center gap-3 rounded px-3 py-2.5 text-sm font-medium transition {{ request()->routeIs('admin.articles.*') ? 'bg-paper/10 text-paper' : 'text-paper/60 hover:bg-paper/5 hover:text-paper' }}"
                        >
                            <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" aria-hidden="true">
                                <path d="M5 4h11l3 3v13H5z" stroke-linejoin="round" />
                                <path d="M9 9h6M9 13h6M9 17h4" stroke-linecap="round" />
                            </svg>
                            Artikel
                        </a>

                        @if (\Illuminate\Support\Facades\Route::has('admin.comments.index'))
                            <a
                                href="{{ route('admin.comments.index') }}"
                                class="flex items-center gap-3 rounded px-3 py-2.5 text-sm font-medium transition {{ request()->routeIs('admin.comments.*') ? 'bg-paper/10 text-paper' : 'text-paper/60 hover:bg-paper/5 hover:text-paper' }}"
                            >
                                <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" aria-hidden="true">
                                    <path d="M4 5.5h16v10H9l-5 4z" stroke-linejoin="round" />
                                    <path d="M8 9h8M8 12h5" stroke-linecap="round" />
                                </svg>
                                Komentar
                            </a>
                        @endif
                    </div>

                    <div class="mt-6 border-t border-paper/10 pt-5">
                        <a href="{{ route('admin.articles.create') }}" class="btn-primary w-full justify-start gap-2 px-3 py-2.5 text-xs">
                            <svg class="h-3.5 w-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                                <path d="M12 5v14M5 12h14" stroke-linecap="round" />
                            </svg>
                            Tulis artikel baru
                        </a>
                    </div>

                    <div class="mt-6">
                        <p class="px-2 font-mono text-[9px] uppercase tracking-[0.18em] text-paper/35">Situs publik</p>
                        <div class="mt-2 space-y-1">
                            <a href="{{ route('home') }}" class="flex items-center gap-2 rounded px-3 py-2 text-[13px] font-medium text-paper/55 transition hover:bg-paper/5 hover:text-paper">
                                <svg class="h-3.5 w-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" aria-hidden="true">
                                    <path d="M14 4h6v6M20 4l-9 9M10 5H5v14h14v-5" stroke-linecap="round" stroke-linejoin="round" />
                                </svg>
                                Lihat situs
                            </a>
                        </div>
                    </div>
                </nav>

                <div class="border-t border-paper/10 p-4">
                    @auth
                        <div class="flex items-center gap-2.5">
                            <span class="flex h-9 w-9 shrink-0 items-center justify-center rounded-xs bg-accent font-mono text-[12px] font-medium text-white">
                                {{ \Illuminate\Support\Str::upper(\Illuminate\Support\Str::substr(auth()->user()->name, 0, 1)) }}
                            </span>
                            <div class="min-w-0 flex-1">
                                <p class="truncate text-[13px] font-semibold text-paper">{{ auth()->user()->name }}</p>
                                <p class="truncate font-mono text-[9px] uppercase tracking-[0.08em] text-paper/45">Administrator</p>
                            </div>
                            <form method="POST" action="{{ route('logout') }}">
                                @csrf
                                <button type="submit" class="rounded p-1.5 text-paper/50 transition hover:bg-paper/10 hover:text-paper" aria-label="Keluar dari akun" title="Keluar">
                                    <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" aria-hidden="true">
                                        <path d="M15 4h4v16h-4M10 8l-4 4 4 4M6 12h9" stroke-linecap="round" stroke-linejoin="round" />
                                    </svg>
                                </button>
                            </form>
                        </div>
                    @endauth
                </div>
            </aside>

            <div class="min-w-0 flex-1">
                <header class="hidden border-b border-line bg-paper-raised lg:block">
                    <div class="mx-auto flex h-16 max-w-[1400px] items-center justify-between gap-6 px-8">
                        <div class="flex items-center gap-3">
                            <span class="font-display text-sm font-extrabold uppercase tracking-tight text-ink">Ruang Redaksi</span>
                            <span class="font-mono text-[10px] uppercase tracking-[0.14em] text-ink-muted">
                                / {{ now()->locale('id')->translatedFormat('l, j F Y') }}
                            </span>
                        </div>

                        <div class="flex items-center gap-3">
                            <a href="{{ route('home') }}" class="btn-outline px-3 py-2 text-xs">Lihat situs</a>
                            <a href="{{ route('admin.articles.create') }}" class="btn-primary px-3 py-2 text-xs">Tulis artikel</a>

                            <x-dropdown align="right" width="48">
                                <x-slot name="trigger">
                                    <button type="button" class="inline-flex items-center gap-2 rounded border border-line bg-paper-raised py-1.5 pe-3 ps-1.5 text-xs font-semibold text-ink transition hover:border-ink hover:bg-white">
                                        <span class="flex h-6 w-6 items-center justify-center rounded-xs bg-moss font-mono text-[10px] font-medium text-paper">
                                            {{ \Illuminate\Support\Str::upper(\Illuminate\Support\Str::substr(auth()->user()->name, 0, 1)) }}
                                        </span>
                                        <span class="max-w-28 truncate">{{ auth()->user()->name }}</span>
                                        <svg class="h-3.5 w-3.5 text-ink-muted" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true">
                                            <path fill-rule="evenodd" d="M5.293 7.293a1 1 0 011.414 0L10 10.586l3.293-3.293a1 1 0 111.414 1.414l-4 4a1 1 0 01-1.414 0l-4-4a1 1 0 010-1.414z" clip-rule="evenodd" />
                                        </svg>
                                    </button>
                                </x-slot>

                                <x-slot name="content">
                                    <x-dropdown-link :href="route('home')">Beranda situs</x-dropdown-link>
                                    <x-dropdown-link :href="route('profile.edit')">Pengaturan akun</x-dropdown-link>
                                    <form method="POST" action="{{ route('logout') }}">
                                        @csrf
                                        <x-dropdown-link :href="route('logout')" onclick="event.preventDefault(); this.closest('form').submit();">
                                            Keluar
                                        </x-dropdown-link>
                                    </form>
                                </x-slot>
                            </x-dropdown>
                        </div>
                    </div>
                </header>

                <main class="mx-auto max-w-[1400px] px-4 py-6 sm:px-6 lg:px-8 lg:py-8">
                    @if (session('status'))
                        <div class="mb-5 flex items-start gap-3 border border-signal-green/25 bg-moss-soft px-4 py-3 text-sm text-moss-dark">
                            <svg class="mt-0.5 h-4 w-4 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                                <path d="M5 12l5 5L20 7" stroke-linecap="round" stroke-linejoin="round" />
                            </svg>
                            <span class="font-medium">{{ session('status') }}</span>
                        </div>
                    @endif

                    @yield('content')
                </main>
            </div>
        </div>
    </body>
</html>
