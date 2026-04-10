<?php

namespace App\Http\Controllers;

use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class AdminAuthController extends Controller
{
    private const MAX_ATTEMPTS = 5;
    private const DECAY_SECONDS = 900;
    private const LOCKOUT_SESSION_KEY = 'admin_login_lockout_email';

    public function create(Request $request): View
    {
        $lockoutSeconds = null;
        $email = $request->session()->get(self::LOCKOUT_SESSION_KEY);

        if (is_string($email) && $email !== '') {
            $throttleKey = $this->throttleKeyFromEmailAndIp($email, $request->ip());

            if (RateLimiter::tooManyAttempts($throttleKey, self::MAX_ATTEMPTS)) {
                $lockoutSeconds = max(RateLimiter::availableIn($throttleKey), 1);
            } else {
                $request->session()->forget(self::LOCKOUT_SESSION_KEY);
            }
        }

        return view('admin.auth.login', [
            'lockoutSeconds' => $lockoutSeconds,
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $credentials = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required', 'string'],
        ]);

        $throttleKey = $this->throttleKey($request);

        if (RateLimiter::tooManyAttempts($throttleKey, self::MAX_ATTEMPTS)) {
            $request->session()->put(self::LOCKOUT_SESSION_KEY, Str::lower($credentials['email']));

            throw ValidationException::withMessages([
                'email' => $this->lockoutMessage($throttleKey),
            ]);
        }

        if (! Auth::attempt($credentials, $request->boolean('remember'))) {
            RateLimiter::hit($throttleKey, self::DECAY_SECONDS);

            if (RateLimiter::tooManyAttempts($throttleKey, self::MAX_ATTEMPTS)) {
                $request->session()->put(self::LOCKOUT_SESSION_KEY, Str::lower($credentials['email']));

                Log::warning('Admin login locked out after too many failed attempts.', [
                    'email' => Str::lower($credentials['email']),
                    'ip' => $request->ip(),
                    'available_in_seconds' => RateLimiter::availableIn($throttleKey),
                ]);

                return back()
                    ->withInput($request->only('email'))
                    ->withErrors([
                        'email' => $this->lockoutMessage($throttleKey),
                    ]);
            }

            return back()
                ->withInput($request->only('email'))
                ->withErrors([
                    'email' => 'Email atau password tidak sesuai.',
                ]);
        }

        RateLimiter::clear($throttleKey);
        $request->session()->forget(self::LOCKOUT_SESSION_KEY);
        $request->session()->regenerate();

        return redirect()->route('admin.dashboard');
    }

    public function destroy(Request $request): RedirectResponse
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('admin.login');
    }

    private function throttleKey(Request $request): string
    {
        return $this->throttleKeyFromEmailAndIp((string) $request->input('email'), $request->ip());
    }

    private function throttleKeyFromEmailAndIp(string $email, ?string $ip): string
    {
        return Str::lower($email).'|'.$ip;
    }

    private function lockoutMessage(string $throttleKey): string
    {
        $seconds = max(RateLimiter::availableIn($throttleKey), 1);
        $minutes = intdiv($seconds, 60);
        $remainingSeconds = $seconds % 60;

        return "Terlalu banyak percobaan login. Coba lagi dalam {$minutes} menit {$remainingSeconds} detik.";
    }
}
