<x-guest-layout>
    <div>
        <p class="label-mono">Pemulihan akun</p>
        <h1 class="mt-2 font-display text-2xl font-extrabold tracking-[-0.02em] text-ink">Lupa kata sandi?</h1>
        <p class="mt-2 text-sm leading-relaxed text-ink-muted">
            Masukkan email akun Anda. Kami akan mengirim tautan untuk membuat kata sandi baru.
        </p>
    </div>

    <x-auth-session-status class="mt-5" :status="session('status')" />

    <form method="POST" action="{{ route('password.email') }}" class="mt-6 space-y-4">
        @csrf

        <div>
            <x-input-label for="email" :value="__('Email')" />
            <x-text-input id="email" class="mt-1.5 block w-full" type="email" name="email" :value="old('email')" required autofocus placeholder="nama@email.com" />
            <x-input-error :messages="$errors->get('email')" class="mt-2" />
        </div>

        <button type="submit" class="btn-primary w-full py-2.5">Kirim tautan reset</button>
    </form>

    <p class="mt-6 border-t border-line pt-5 text-center text-sm text-ink-muted">
        Ingat kata sandi Anda?
        <a class="font-semibold text-ink underline decoration-line-strong underline-offset-4 transition hover:text-accent-dark" href="{{ route('login') }}">
            Kembali masuk
        </a>
    </p>
</x-guest-layout>
