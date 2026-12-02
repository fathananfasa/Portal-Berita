<x-guest-layout>
    <div>
        <p class="label-mono">Verifikasi akun</p>
        <h1 class="mt-2 font-display text-2xl font-extrabold tracking-[-0.02em] text-ink">Periksa email Anda</h1>
        <p class="mt-2 text-sm leading-relaxed text-ink-muted">
            Terima kasih sudah mendaftar. Klik tautan verifikasi yang kami kirim ke email Anda. Jika belum menerima, kirim ulang di bawah.
        </p>
    </div>

    @if (session('status') == 'verification-link-sent')
        <div class="mt-5 rounded border border-signal-green/25 bg-moss-soft px-4 py-3 text-sm font-medium text-moss-dark">
            Tautan verifikasi baru sudah dikirim ke alamat email Anda.
        </div>
    @endif

    <div class="mt-6 flex flex-col gap-3">
        <form method="POST" action="{{ route('verification.send') }}">
            @csrf
            <button type="submit" class="btn-primary w-full py-2.5">Kirim ulang email verifikasi</button>
        </form>

        <form method="POST" action="{{ route('logout') }}">
            @csrf
            <button type="submit" class="btn-ghost w-full py-2">Keluar</button>
        </form>
    </div>
</x-guest-layout>
