@section('title', 'Pengaturan Akun — '.config('app.name', 'Portal Berita'))

<x-app-layout>
    <div class="wrap py-8 lg:py-12">
        <div class="max-w-3xl">
            <p class="label-mono">Pengaturan akun</p>
            <h1 class="mt-2 font-display text-3xl font-extrabold tracking-[-0.03em] text-ink sm:text-4xl">Atur profil dan keamanan</h1>
            <p class="mt-2 max-w-xl text-sm leading-relaxed text-ink-soft">
                Perbarui identitas yang tampil di kolom komentar, ganti kata sandi, atau kelola akunmu.
            </p>
        </div>

        <div class="mt-8 max-w-3xl space-y-6">
            <div class="border border-line bg-paper-raised p-5 sm:p-8">
                @include('profile.partials.update-profile-information-form')
            </div>

            <div class="border border-line bg-paper-raised p-5 sm:p-8">
                @include('profile.partials.update-password-form')
            </div>

            <div class="border border-signal-red/25 bg-white p-5 sm:p-8">
                @include('profile.partials.delete-user-form')
            </div>
        </div>
    </div>
</x-app-layout>
