<x-guest-layout context="admin">
    <div>
        <p class="label-mono">Ruang Redaksi</p>
        <h1 class="mt-2 font-display text-2xl font-extrabold tracking-[-0.02em] text-ink">Masuk sebagai admin</h1>
        <p class="mt-2 text-sm leading-relaxed text-ink-muted">
            Gunakan email dan kata sandi administrator untuk mengelola artikel dan komentar.
        </p>
    </div>

    <x-auth-session-status class="mt-5" :status="session('status')" />

    <form method="POST" action="{{ route('admin.login.store') }}" class="mt-6 space-y-4">
        @csrf

        <div>
            <x-input-label for="email" :value="__('Email')" />
            <x-text-input id="email" class="mt-1.5 block w-full" type="email" name="email" :value="old('email')" required autofocus autocomplete="username" placeholder="admin@portal.test" />
            <x-input-error :messages="$errors->get('email')" class="mt-2" />
        </div>

        <div>
            <x-input-label for="password" :value="__('Kata sandi')" />
            <x-text-input id="password" class="mt-1.5 block w-full" type="password" name="password" required autocomplete="current-password" placeholder="Kata sandi administrator" />
            <x-input-error :messages="$errors->get('password')" class="mt-2" />
        </div>

        <label for="remember_me" class="inline-flex items-center gap-2.5">
            <input id="remember_me" type="checkbox" class="rounded border-line-strong text-accent shadow-sm focus:ring-accent" name="remember">
            <span class="text-sm text-ink-soft">Ingat saya di perangkat ini</span>
        </label>

        <button type="submit" class="btn-ink w-full py-2.5">
            Masuk ke panel admin
        </button>
    </form>

    <p class="mt-6 border-t border-line pt-5 text-center text-sm text-ink-muted">
        Bukan admin?
        <a class="font-semibold text-ink underline decoration-line-strong underline-offset-4 transition hover:text-accent-dark" href="{{ route('home') }}">
            Kembali ke situs
        </a>
    </p>
</x-guest-layout>
