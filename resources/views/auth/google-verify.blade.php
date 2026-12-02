<x-guest-layout>
    <div>
        <p class="label-mono">Tautkan akun</p>
        <h1 class="mt-2 font-display text-2xl font-extrabold tracking-[-0.02em] text-ink">Verifikasi akun Google</h1>
        <p class="mt-2 text-sm leading-relaxed text-ink-muted">
            Akun dengan email <span class="font-semibold text-ink">{{ $pending['email'] }}</span> sudah terdaftar.
            Masukkan kata sandi akun Anda untuk menautkan login Google.
        </p>
    </div>

    <form method="POST" action="{{ route('google.verify.store') }}" class="mt-6 space-y-4">
        @csrf

        <div>
            <x-input-label for="password" :value="__('Kata sandi')" />
            <x-text-input id="password" class="mt-1.5 block w-full" type="password" name="password" required autofocus autocomplete="current-password" placeholder="Kata sandi akun Anda" />
            <x-input-error :messages="$errors->get('password')" class="mt-2" />
        </div>

        <button type="submit" class="btn-primary w-full py-2.5">Verifikasi &amp; tautkan akun</button>
    </form>

    <p class="mt-6 border-t border-line pt-5 text-center text-sm text-ink-muted">
        Bukan akun Anda?
        <a class="font-semibold text-ink underline decoration-line-strong underline-offset-4 transition hover:text-accent-dark" href="{{ route('login') }}">
            Kembali ke login
        </a>
    </p>
</x-guest-layout>
