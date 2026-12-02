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

            <p class="mt-2 text-sm leading-relaxed text-ink-soft">
                Semua data akun akan dihapus permanen. Masukkan kata sandi untuk mengonfirmasi.
            </p>

            <div class="mt-5">
                <x-input-label for="password" value="Kata sandi" class="sr-only" />

                <x-text-input
                    id="password"
                    name="password"
                    type="password"
                    class="mt-1 block w-full"
                    placeholder="Masukkan kata sandi"
                />

                <x-input-error :messages="$errors->userDeletion->get('password')" class="mt-2" />
            </div>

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
