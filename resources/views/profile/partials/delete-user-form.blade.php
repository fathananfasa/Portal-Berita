<section class="space-y-5">
    <header>
        <p class="font-mono text-[10px] font-medium uppercase tracking-[0.16em] text-signal-red">Zona berbahaya</p>
        <h2 class="mt-1.5 font-display text-xl font-bold tracking-[-0.02em] text-ink">
            Hapus akun
        </h2>

        <p class="mt-1.5 max-w-lg text-sm leading-relaxed text-ink-soft">
            Setelah dihapus, profil, komentar, dan seluruh data akunmu hilang permanen dan tidak bisa dipulihkan.
        </p>
    </header>

    <x-danger-button
        x-data=""
        x-on:click.prevent="$dispatch('open-modal', 'confirm-user-deletion')"
    >Hapus akun saya</x-danger-button>

    <x-modal name="confirm-user-deletion" :show="$errors->userDeletion->isNotEmpty()" focusable>
        <form method="post" action="{{ route('profile.destroy') }}" class="p-6 sm:p-7">
            @csrf
            @method('delete')

            <p class="font-mono text-[10px] font-medium uppercase tracking-[0.16em] text-signal-red">Konfirmasi terakhir</p>
            <h2 class="mt-2 font-display text-xl font-bold tracking-[-0.02em] text-ink">
                Yakin ingin menghapus akun?
            </h2>

            @if (auth()->user()->google_id)
                <p class="mt-1 text-sm text-gray-600">
                    Setelah akun dihapus, semua data akan dihapus permanen. Ketik <strong>HAPUS</strong> untuk konfirmasi.
                </p>

                <div class="mt-6">
                    <x-input-label for="confirmation" value="Konfirmasi" class="sr-only" />

                    <x-text-input
                        id="confirmation"
                        name="confirmation"
                        type="text"
                        class="mt-1 block w-3/4"
                        placeholder="Ketik HAPUS"
                        autocomplete="off"
                    />

                    <x-input-error :messages="$errors->userDeletion->get('confirmation')" class="mt-2" />
                </div>
            @else
                <p class="mt-1 text-sm text-gray-600">
                    {{ __('Once your account is deleted, all of its resources and data will be permanently deleted. Please enter your password to confirm you would like to permanently delete your account.') }}
                </p>

                <div class="mt-6">
                    <x-input-label for="password" value="{{ __('Password') }}" class="sr-only" />

                    <x-text-input
                        id="password"
                        name="password"
                        type="password"
                        class="mt-1 block w-3/4"
                        placeholder="{{ __('Password') }}"
                    />

                    <x-input-error :messages="$errors->userDeletion->get('password')" class="mt-2" />
                </div>
            @endif

            <div class="mt-6 flex flex-wrap justify-end gap-3 border-t border-line pt-5">
                <x-secondary-button x-on:click="$dispatch('close')">
                    Batal
                </x-secondary-button>

                <x-danger-button>
                    Hapus akun permanen
                </x-danger-button>
            </div>
        </form>
    </x-modal>
</section>