<?php

namespace App\Http\Controllers\Auth;

use App\Actions\ResolveGoogleIdentity;
use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use Illuminate\View\View;
use Laravel\Socialite\Socialite;
use Throwable;

class GoogleController extends Controller
{
    public function redirect(): RedirectResponse
    {
        return Socialite::driver('google')->redirect();
    }

    public function callback(Request $request, ResolveGoogleIdentity $resolver): RedirectResponse
    {
        try {
    $googleUser = Socialite::driver('google')->user();
} catch (Throwable $e) {
    report($e); // tulis ke storage/logs/laravel.log
    logger()->error('Google OAuth gagal: '.get_class($e).' - '.$e->getMessage());

    return redirect()->route('login')->withErrors([
        'email' => 'Gagal melakukan autentikasi dengan Google. Silakan coba lagi.',
    ]);
}

        $providerId = (string) $googleUser->getId();
        $email = (string) $googleUser->getEmail();
        $name = (string) ($googleUser->getName() ?: $email);

        if ($providerId === '' || $email === '') {
            return redirect()->route('login')->withErrors([
                'email' => 'Akun Google tidak memberikan data email yang valid.',
            ]);
        }

        $identity = $resolver->resolve($providerId, $email, $name);

        if ($identity['userId'] !== null) {
            $existingUser = User::find($identity['userId']);

            if ($existingUser?->isAdmin()) {
                return redirect()->route('login')->withErrors([
                    'email' => 'Akun admin tidak dapat masuk menggunakan Google.',
                ]);
            }
        }

        if ($identity['status'] === 'linked') {
            $user = User::findOrFail($identity['userId']);
            Auth::login($user);
            $request->session()->regenerate();

            return redirect()->intended(route('home'));
        }

        if ($identity['status'] === 'new') {
            $user = User::create([
                'name' => $identity['name'],
                'email' => $identity['email'],
                'password' => Hash::make(Str::random(32)),
                'role' => 'reader',
                'google_id' => $identity['googleId'],
            ]);
            $user->forceFill(['email_verified_at' => now()])->save();

            Auth::login($user);
            $request->session()->regenerate();

            return redirect()->intended(route('home'));
        }

        $request->session()->put('google_pending', [
            'google_id' => $identity['googleId'],
            'email' => $identity['email'],
            'name' => $identity['name'],
        ]);

        return redirect()->route('google.verify');
    }

    public function verify(Request $request): View|RedirectResponse
    {
        $pending = $request->session()->get('google_pending');

        if (! is_array($pending) || empty($pending['email']) || empty($pending['google_id'])) {
            return redirect()->route('login');
        }

        return view('auth.google-verify', [
            'pending' => $pending,
        ]);
    }

    public function verifyStore(Request $request): RedirectResponse
    {
        $pending = $request->session()->get('google_pending');

        if (! is_array($pending) || empty($pending['email']) || empty($pending['google_id'])) {
            return redirect()->route('login')->withErrors([
                'email' => 'Sesi verifikasi Google tidak ditemukan atau telah berakhir.',
            ]);
        }

        $validated = $request->validate([
            'password' => ['required', 'string'],
        ]);

        $user = User::where('email', $pending['email'])->first();

        if ($user === null) {
            $request->session()->forget('google_pending');

            return redirect()->route('login')->withErrors([
                'email' => 'Akun tidak ditemukan.',
            ]);
        }

        if ($user->isAdmin()) {
            $request->session()->forget('google_pending');

            return redirect()->route('login')->withErrors([
                'email' => 'Akun admin tidak dapat masuk menggunakan Google.',
            ]);
        }

        if (! Hash::check($validated['password'], $user->password)) {
            return back()->withErrors([
                'password' => __('auth.password'),
            ]);
        }

        $user->forceFill([
            'google_id' => $pending['google_id'],
            'email_verified_at' => $user->email_verified_at ?? now(),
        ])->save();

        $request->session()->forget('google_pending');

        Auth::login($user);
        $request->session()->regenerate();

        return redirect()->intended(route('home'));
    }
}
