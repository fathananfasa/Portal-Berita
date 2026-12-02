<x-guest-layout>
    <div>
        <p class="label-mono">Area aman</p>
        <h1 class="mt-2 font-display text-2xl font-extrabold tracking-[-0.02em] text-ink">Konfirmasi kata sandi</h1>
        <p class="mt-2 text-sm leading-relaxed text-ink-muted">
            Ini area terbatas. Konfirmasi kata sandi Anda sebelum melanjutkan.
        </p>
    </div>

    <form method="POST" action="{{ route('password.confirm') }}" class="mt-6 space-y-4">
        @csrf

        <div>
            <x-input-label for="password" :value="__('Kata sandi')" />
            <x-text-input id="password" class="mt-1.5 block w-full" type="password" name="password" required autocomplete="current-password" />
            <x-input-error :messages="$errors->get('password')" class="mt-2" />
        </div>

        <button type="submit" class="btn-primary w-full py-2.5">Konfirmasi</button>
    </form>
</x-guest-layout>
