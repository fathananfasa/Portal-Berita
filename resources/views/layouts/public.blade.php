<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>@yield('title', config('app.name', 'Portal Berita'))</title>

        <!-- Fonts -->
        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=figtree:400,500,600,700&display=swap" rel="stylesheet" />

        <!-- Scripts -->
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="font-sans antialiased bg-stone-50 text-stone-900">
        <div class="min-h-screen flex flex-col">
            <x-site-navbar
                :sidebar-categories="$sidebarCategories ?? null"
                :recent-categories="$recentCategories ?? null"
            />

            <main class="flex-1">
                @yield('content')
            </main>

            <footer class="border-t border-stone-200 bg-white mt-16">
                <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-6 text-xs text-stone-500 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-2">
                    <span>&copy; {{ date('Y') }} {{ config('app.name', 'Portal Berita') }}</span>
                    <span>Berita terkini &amp; terkurasi</span>
                </div>
            </footer>
        </div>
    </body>
</html>
