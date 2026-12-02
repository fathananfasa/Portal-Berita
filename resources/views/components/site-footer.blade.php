@php
    $footerCategories = \App\Models\Category::query()->orderBy('name')->take(8)->get();
@endphp

<footer class="mt-20 border-t border-ink bg-ink text-paper">
    <div class="wrap py-12 lg:py-16">
        <div class="grid gap-10 lg:grid-cols-12 lg:gap-12">
            <div class="lg:col-span-5">
                <a href="{{ route('home') }}" class="inline-flex items-center gap-3">
                    <x-application-logo class="h-10 w-10 text-paper" />
                    <span class="font-display text-2xl font-extrabold uppercase tracking-[-0.02em]">{{ config('app.name', 'Portal Berita') }}</span>
                </a>
                <p class="mt-4 max-w-sm text-sm leading-relaxed text-paper/65">
                    Berita terkini yang terkurasi, disusun agar mudah ditemukan dan nyaman dibaca. Diskusi pembaca hidup di setiap artikel.
                </p>
                <p class="mt-6 font-mono text-[10px] uppercase tracking-[0.18em] text-paper/45">
                    {{ now()->locale('id')->translatedFormat('l, j F Y') }}
                </p>
            </div>

            <div class="lg:col-span-4">
                <p class="font-mono text-[10px] uppercase tracking-[0.18em] text-paper/45">Kategori</p>
                <div class="mt-4 grid grid-cols-2 gap-x-6 gap-y-2.5">
                    @foreach ($footerCategories as $footerCategory)
                        <a href="{{ route('categories.show', $footerCategory) }}" class="text-sm font-medium text-paper/75 transition hover:text-paper">
                            {{ $footerCategory->name }}
                        </a>
                    @endforeach
                </div>
            </div>

            <div class="lg:col-span-3">
                <p class="font-mono text-[10px] uppercase tracking-[0.18em] text-paper/45">Jelajahi</p>
                <div class="mt-4 space-y-2.5">
                    <a href="{{ route('home') }}" class="block text-sm font-medium text-paper/75 transition hover:text-paper">Semua berita</a>
                    <a href="{{ route('home') }}#tren" class="block text-sm font-medium text-paper/75 transition hover:text-paper">Sedang ramai</a>
                    @guest
                        <a href="{{ route('login') }}" class="block text-sm font-medium text-paper/75 transition hover:text-paper">Masuk</a>
                        @if (\Illuminate\Support\Facades\Route::has('register'))
                            <a href="{{ route('register') }}" class="block text-sm font-medium text-paper/75 transition hover:text-paper">Daftar akun</a>
                        @endif
                    @else
                        <a href="{{ route('profile.edit') }}" class="block text-sm font-medium text-paper/75 transition hover:text-paper">Pengaturan akun</a>
                    @endauth
                </div>
            </div>
        </div>

        <div class="mt-10 flex flex-col gap-2 border-t border-paper/10 pt-6 sm:flex-row sm:items-center sm:justify-between">
            <p class="font-mono text-[10px] uppercase tracking-[0.14em] text-paper/45">
                &copy; {{ date('Y') }} {{ config('app.name', 'Portal Berita') }}
            </p>
            <p class="font-mono text-[10px] uppercase tracking-[0.14em] text-paper/45">
                Dibaca tenang. Ditemukan cepat.
            </p>
        </div>
    </div>
</footer>
