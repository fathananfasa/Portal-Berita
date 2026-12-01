<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>@yield('title', 'Admin — '.config('app.name', 'Portal Berita'))</title>

        <!-- Fonts -->
        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=figtree:400,500,600,700&display=swap" rel="stylesheet" />

        <!-- Scripts -->
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="font-sans antialiased bg-stone-50 text-stone-900">
        <div class="min-h-screen flex flex-col">
            <header class="bg-white border-b border-stone-200 sticky top-0 z-30">
                <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                    <div class="flex items-center justify-between h-16 gap-4">
                        <div class="flex items-center gap-6">
                            <a href="{{ route('admin.dashboard') }}" class="flex items-center gap-2.5 shrink-0 text-stone-900 hover:text-red-700 transition">
                                <x-application-logo class="h-8 w-8 fill-current text-red-700" />
                                <span class="font-bold text-lg tracking-tight">Admin Panel</span>
                            </a>

                            <nav aria-label="Navigasi admin" class="flex items-center gap-1 sm:gap-2">
                                <a
                                    href="{{ route('admin.dashboard') }}"
                                    class="px-3 py-1.5 rounded-md text-sm font-medium transition {{ request()->routeIs('admin.dashboard') ? 'bg-red-50 text-red-700' : 'text-stone-700 hover:bg-stone-100 hover:text-stone-900' }}"
                                >
                                    Dashboard
                                </a>
                                <a
                                    href="{{ route('admin.articles.index') }}"
                                    class="px-3 py-1.5 rounded-md text-sm font-medium transition {{ request()->routeIs('admin.articles.*') ? 'bg-red-50 text-red-700' : 'text-stone-700 hover:bg-stone-100 hover:text-stone-900' }}"
                                >
                                    Artikel
                                </a>
                                @if (\Illuminate\Support\Facades\Route::has('admin.comments.index'))
                                    <a
                                        href="{{ route('admin.comments.index') }}"
                                        class="px-3 py-1.5 rounded-md text-sm font-medium transition {{ request()->routeIs('admin.comments.*') ? 'bg-red-50 text-red-700' : 'text-stone-700 hover:bg-stone-100 hover:text-stone-900' }}"
                                    >
                                        Komentar
                                    </a>
                                @endif
                            </nav>
                        </div>

                        <div class="flex items-center gap-3">
                            <a
                                href="{{ route('home') }}"
                                class="hidden sm:inline-flex items-center px-3 py-1.5 rounded-md border border-stone-200 text-xs font-medium text-stone-700 hover:bg-stone-100 transition"
                            >
                                Lihat Situs
                            </a>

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
                                    <x-dropdown-link :href="route('home')">
                                        Beranda Situs
                                    </x-dropdown-link>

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
                        </div>
                    </div>
                </div>
            </header>

            <main class="flex-1">
                <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8 space-y-6">
                    @if (session('status'))
                        <div class="rounded-md border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm text-emerald-800">
                            {{ session('status') }}
                        </div>
                    @endif

                    @yield('content')
                </div>
            </main>
        </div>
    </body>
</html>
