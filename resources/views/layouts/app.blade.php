<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta name="theme-color" content="#EEEFE7">

    <title>@yield('title', 'Akun Pembaca — '.config('app.name', 'Portal Berita'))</title>

    <link rel="icon" type="image/png" href="{{ asset('favicon.png') }}">

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Bricolage+Grotesque:opsz,wght@12..96,300..800&family=IBM+Plex+Mono:wght@400;500&family=Source+Serif+4:ital,opsz,wght@0,8..60,400..700;1,8..60,400..600&display=swap" rel="stylesheet" />
    <link rel="icon" type="image/png" href="{{ asset('favicon/favicon-96x96.png') }}" sizes="96x96">
    <link rel="icon" type="image/svg+xml" href="{{ asset('favicon/favicon.svg') }}">
    <link rel="shortcut icon" href="{{ asset('favicon/favicon.ico') }}">
    <link rel="apple-touch-icon" sizes="180x180" href="{{ asset('favicon/apple-touch-icon.png') }}">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="min-h-screen bg-paper font-sans text-ink antialiased">
    <a href="#konten" class="sr-only focus:not-sr-only focus:fixed focus:left-4 focus:top-4 focus:z-[100] focus:rounded focus:bg-ink focus:px-4 focus:py-2 focus:text-sm focus:font-semibold focus:text-paper">
        Lewati ke konten
    </a>

    <div class="flex min-h-screen flex-col">
        <x-site-navbar />

        <main id="konten" class="flex-1">
            <div class="border-b border-line bg-paper-raised">
                <div class="wrap">
                    <nav class="flex items-stretch gap-1 overflow-x-auto" aria-label="Navigasi akun">
                        <a
                            href="{{ route('profile.update') }}"
                            class="flex shrink-0 items-center gap-2 border-b-2 px-3 py-3.5 text-[12px] font-semibold uppercase tracking-[0.08em] transition {{ request()->routeIs('dashboard') ? 'border-accent text-accent' : 'border-transparent text-ink-soft hover:border-line-strong hover:text-ink' }}"
                            @if (request()->routeIs('dashboard')) aria-current="page" @endif
                            >
                            <svg class="h-3.5 w-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true">
                                <path d="M4 5.5h16v10H9l-5 4z" stroke-linejoin="round" />
                                <path d="M8 9h8M8 12h5" stroke-linecap="round" />
                            </svg>
                            Aktivitas saya
                        </a>

                        <a
                            href="{{ route('profile.edit') }}"
                            class="flex shrink-0 items-center gap-2 border-b-2 px-3 py-3.5 text-[12px] font-semibold uppercase tracking-[0.08em] transition {{ request()->routeIs('profile.*') ? 'border-accent text-accent' : 'border-transparent text-ink-soft hover:border-line-strong hover:text-ink' }}"
                            @if (request()->routeIs('profile.*')) aria-current="page" @endif
                            >
                            <svg class="h-3.5 w-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true">
                                <circle cx="12" cy="8" r="3.5" />
                                <path d="M4.5 20a7.5 7.5 0 0115 0" stroke-linecap="round" />
                            </svg>
                            Pengaturan akun
                        </a>

                        @if (\Illuminate\Support\Facades\Route::has('home'))
                        <a
                            href="{{ route('home') }}"
                            class="ms-auto flex shrink-0 items-center gap-1.5 px-3 py-3.5 text-[12px] font-semibold uppercase tracking-[0.08em] text-ink-muted transition hover:text-ink">
                            Kembali membaca
                            <svg class="h-3.5 w-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true">
                                <path d="M5 12h14M13 6l6 6-6 6" stroke-linecap="round" stroke-linejoin="round" />
                            </svg>
                        </a>
                        @endif
                    </nav>
                </div>
            </div>

            {{ $slot }}
        </main>

        <x-site-footer />
    </div>
</body>

</html>