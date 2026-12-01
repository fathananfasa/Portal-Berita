<x-guest-layout>
    <div class="mb-4 text-sm text-gray-600">
        Akun dengan email <span class="font-semibold text-gray-900">{{ $pending['email'] }}</span> sudah terdaftar.
        Masukkan kata sandi akun Anda untuk menautkan login Google.
    </div>

    <form method="POST" action="{{ route('google.verify.store') }}">
        @csrf

        <div>
            <x-input-label for="password" :value="__('Password')" />
            <x-text-input
                id="password"
                class="block mt-1 w-full"
                type="password"
                name="password"
                required
                autofocus
                autocomplete="current-password"
            />
            <x-input-error :messages="$errors->get('password')" class="mt-2" />
        </div>

        <div class="flex items-center justify-between mt-4">
            <a class="underline text-sm text-gray-600 hover:text-gray-900 rounded-md focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500" href="{{ route('login') }}">
                Kembali ke Login
            </a>

            <x-primary-button>
                Verifikasi &amp; Tautkan Akun
            </x-primary-button>
        </div>
    </form>
</x-guest-layout>
