@props(['context' => 'reader'])

<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">
        <meta name="theme-color" content="#111A15">

        <title>{{ config('app.name', 'Portal Berita') }}</title>

        <link rel="preconnect" href="https://fonts.googleapis.com">
        <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
        <link href="https://fonts.googleapis.com/css2?family=Bricolage+Grotesque:opsz,wght@12..96,300..800&family=IBM+Plex+Mono:wght@400;500&family=Source+Serif+4:ital,opsz,wght@0,8..60,400..700;1,8..60,400..600&display=swap" rel="stylesheet" />

        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="min-h-screen bg-paper font-sans text-ink antialiased">
        <div class="min-h-screen lg:grid lg:grid-cols-12">
            <aside class="relative hidden overflow-hidden bg-ink p-10 text-paper lg:col-span-5 lg:flex lg:flex-col lg:justify-between xl:p-14">
                <div class="pointer-events-none absolute inset-0 opacity-[0.14]" aria-hidden="true">
                    <svg class="h-full w-full" viewBox="0 0 600 900" fill="none" preserveAspectRatio="xMidYMid slice">
                        <path d="M-40 120H640M-40 240H640M-40 360H640M-40 480H640M-40 600H640M-40 720H640M-40 840H640" stroke="#F8F9F3" stroke-width="1" />
                        <path d="M120 -40V940M300 -40V940M480 -40V940" stroke="#F8F9F3" stroke-width="1" />
                        <circle cx="470" cy="250" r="150" stroke="#C8401A" stroke-width="2" />
                        <circle cx="470" cy="250" r="96" stroke="#C8401A" stroke-width="1" />
                    </svg>
                </div>

                <a href="{{ route('home') }}" class="relative flex items-center gap-3">
                    <x-application-logo class="h-10 w-10 text-paper" />
                    <span class="font-display text-2xl font-extrabold uppercase tracking-[-0.02em]">{{ config('app.name', 'Portal Berita') }}</span>
                </a>

                <div class="relative max-w-md">
                    @if ($context === 'admin')
                        <p class="font-mono text-[10px] uppercase tracking-[0.2em] text-accent">Ruang Redaksi</p>
                        <h1 class="mt-4 font-display text-4xl font-extrabold leading-[1.02] tracking-[-0.04em] xl:text-5xl">
                            Kelola berita dengan kepala dingin.
                        </h1>
                        <p class="mt-5 font-serif text-lg leading-relaxed text-paper/60">
                            Tulis, sunting, terbitkan, dan jaga diskusi pembaca dari satu tempat kerja yang rapi.
                        </p>
                    @else
                        <p class="font-mono text-[10px] uppercase tracking-[0.2em] text-accent">Untuk pembaca</p>
                        <h1 class="mt-4 font-display text-4xl font-extrabold leading-[1.02] tracking-[-0.04em] xl:text-5xl">
                            Baca tenang. Bergabung dalam diskusi.
                        </h1>
                        <p class="mt-5 font-serif text-lg leading-relaxed text-paper/60">
                            Satu akun untuk menyimpan identitas Anda di kolom komentar, membalas pembaca lain, dan menyukai percakapan yang bernas.
                        </p>
                    @endif
                </div>

                <div class="relative flex items-center justify-between border-t border-paper/15 pt-5 font-mono text-[10px] uppercase tracking-[0.16em] text-paper/45">
                    <span>{{ now()->locale('id')->translatedFormat('j F Y') }}</span>
                    <span>Edisi Digital</span>
                </div>
            </aside>

            <main class="flex min-h-screen items-center justify-center px-5 py-10 sm:px-8 lg:col-span-7 lg:py-12">
                <div class="w-full max-w-md">
                    <div class="mb-8 flex items-center gap-3 lg:hidden">
                        <a href="{{ route('home') }}" class="flex items-center gap-2.5">
                            <x-application-logo class="h-9 w-9 text-ink" />
                            <span class="font-display text-xl font-extrabold uppercase tracking-[-0.02em]">{{ config('app.name', 'Portal Berita') }}</span>
                        </a>
                    </div>

                    <div class="border border-line bg-paper-raised p-6 shadow-card sm:p-8">
                        {{ $slot }}
                    </div>

                    <div class="mt-6 flex items-center justify-between gap-3 font-mono text-[10px] uppercase tracking-[0.12em] text-ink-muted">
                        <a href="{{ route('home') }}" class="inline-flex items-center gap-2 transition hover:text-ink">
                            <svg class="h-3.5 w-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true">
                                <path d="M19 12H5M11 18l-6-6 6-6" stroke-linecap="round" stroke-linejoin="round" />
                            </svg>
                            Beranda
                        </a>
                        <span>{{ config('app.name', 'Portal Berita') }}</span>
                    </div>
                </div>
            </main>
        </div>
    </body>
</html>
