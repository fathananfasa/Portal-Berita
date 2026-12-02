<section>
    <header>
        <p class="label-mono">Identitas publik</p>
        <h2 class="mt-1.5 font-display text-xl font-bold tracking-[-0.02em] text-ink">
            Informasi profil
        </h2>

        <p class="mt-1.5 max-w-lg text-sm leading-relaxed text-ink-soft">
            Nama ini tampil di setiap komentar yang kamu tulis. Alamat email dipakai untuk masuk dan pemberitahuan penting.
        </p>
    </header>

    <form id="send-verification" method="post" action="{{ route('verification.send') }}">
        @csrf
    </form>

    <form method="post" action="{{ route('profile.update') }}" class="mt-6 space-y-5">
        @csrf
        @method('patch')

        <div>
            <x-input-label for="name" value="Nama tampilan" />
            <x-text-input id="name" name="name" type="text" class="mt-1.5 block w-full" :value="old('name', $user->name)" required autofocus autocomplete="name" />
            <x-input-error class="mt-2" :messages="$errors->get('name')" />
        </div>

        <div>
            <x-input-label for="email" value="Alamat email" />
            <x-text-input id="email" name="email" type="email" class="mt-1.5 block w-full" :value="old('email', $user->email)" required autocomplete="username" />
            <x-input-error class="mt-2" :messages="$errors->get('email')" />

            @if ($user instanceof \Illuminate\Contracts\Auth\MustVerifyEmail && ! $user->hasVerifiedEmail())
                <div class="mt-3 border border-signal-amber/30 bg-signal-amber/10 px-3.5 py-3">
                    <p class="text-sm text-ink-soft">
                        Email belum diverifikasi.
                        <button form="send-verification" class="link-ink font-semibold text-ink">
                            Kirim ulang tautan verifikasi.
                        </button>
                    </p>

                    @if (session('status') === 'verification-link-sent')
                        <p class="mt-1.5 text-sm font-medium text-moss-dark">
                            Tautan verifikasi baru sudah dikirim ke emailmu.
                        </p>
                    @endif
                </div>
            @endif
        </div>

        <div class="flex flex-wrap items-center gap-3 border-t border-line pt-5">
            <x-primary-button>Simpan perubahan</x-primary-button>

            @if (session('status') === 'profile-updated')
                <p
                    x-data="{ show: true }"
                    x-show="show"
                    x-transition
                    x-init="setTimeout(() => show = false, 2500)"
                    class="text-sm font-medium text-moss-dark"
                >Tersimpan.</p>
            @endif
        </div>
    </form>
</section>
